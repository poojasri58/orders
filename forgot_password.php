<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

require_once "db.php";
require_once "email_api.php";

$error = "";
$notice = "";
$email = trim($_POST["email"] ?? "");
$verificationUserId = 0;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email address.";
    } else {
        $notice = "If an active Admin account matches that email, a verification code will be sent.";
        $stmt = $conn->prepare(
            "SELECT user_id FROM users
             WHERE username = ? AND UPPER(role) = 'ADMIN' AND account_status = 'Active'
             LIMIT 1"
        );

        if (!$stmt) {
            error_log("Admin email reset lookup could not be prepared: " . $conn->error);
        } else {
            $stmt->bind_param("s", $email);
            if (!$stmt->execute()) {
                error_log("Admin email reset lookup failed: " . $stmt->error);
                $admin = null;
            } else {
                $admin = $stmt->get_result()->fetch_assoc();
            }
            $stmt->close();

            if (!empty($admin["user_id"])) {
                $userId = (int)$admin["user_id"];
                $cooldown = $conn->prepare(
                    "SELECT user_id FROM password_reset_email_codes
                     WHERE user_id = ? AND created_at > DATE_SUB(NOW(), INTERVAL 60 SECOND)
                     LIMIT 1"
                );
                if (!$cooldown) {
                    error_log("Admin email reset cooldown could not be prepared: " . $conn->error);
                } else {
                    $cooldown->bind_param("i", $userId);
                    if (!$cooldown->execute()) {
                        error_log("Admin email reset cooldown check failed: " . $cooldown->error);
                        $recent = null;
                    } else {
                        $recent = $cooldown->get_result()->fetch_assoc();
                    }
                    $cooldown->close();

                    if ($recent) {
                        // Reuse the active code during the resend cooldown and let the
                        // user continue without relying on a PHP session.
                        $verificationUserId = $userId;
                        $notice = "A code was sent recently. Enter that code below.";
                    } else {
                        $code = (string)random_int(100000, 999999);
                        $codeHash = hash("sha256", $code);
                        $save = $conn->prepare(
                            "INSERT INTO password_reset_email_codes
                                (user_id, code_hash, expires_at, attempts, created_at)
                             VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE), 0, NOW())
                             ON DUPLICATE KEY UPDATE
                                code_hash = VALUES(code_hash),
                                expires_at = DATE_ADD(NOW(), INTERVAL 10 MINUTE),
                                attempts = 0,
                                created_at = NOW()"
                        );

                        if (!$save) {
                            error_log("Admin email reset code could not be prepared: " . $conn->error);
                        } else {
                            $save->bind_param("is", $userId, $codeHash);
                            if (!$save->execute()) {
                                error_log("Admin email reset code could not be saved: " . $save->error);
                            } else {
                                $sent = sendTransactionalEmail(
                                    $email,
                                    "Your password reset code",
                                    "Your password reset code is " . $code
                                        . ". It expires in 10 minutes. If you did not request this code, ignore this email."
                                );
                                if ($sent) {
                                    $verificationUserId = $userId;
                                    $notice = "A verification code was sent. Enter it below.";
                                } else {
                                    $error = "The code could not be emailed. Check the SMTP settings on the hosting account.";
                                    $remove = $conn->prepare(
                                        "DELETE FROM password_reset_email_codes WHERE user_id = ?"
                                    );
                                    if ($remove) {
                                        $remove->bind_param("i", $userId);
                                        $remove->execute();
                                        $remove->close();
                                    }
                                }
                            }
                            $save->close();
                        }
                    }
                }
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $verificationUserId > 0 ? "Enter Verification Code" : "Admin Forgot Password" ?></title>
<style>
*{box-sizing:border-box;font-family:Segoe UI,Arial,sans-serif}
body{margin:0;min-height:100vh;display:grid;place-items:center;background:#08231d;padding:20px}
.card{width:min(440px,100%);background:#fff;padding:32px;border-radius:16px;box-shadow:0 16px 45px #0003}
h1{color:#143b2e;font-size:25px}p{color:#52645c;line-height:1.5}
label{display:block;margin:22px 0 8px;font-weight:600}
input{width:100%;padding:13px;border:1px solid #ccd7d0;border-radius:8px;font-size:16px}
button{width:100%;border:0;border-radius:8px;background:#b68b35;color:#fff;padding:13px;font-weight:700;font-size:15px;cursor:pointer;margin-top:16px}
.msg,.err{padding:12px;border-radius:8px;font-size:14px}.msg{background:#eaf5ed;color:#205b34}.err{background:#fff0ed;color:#963b2d}
a{display:block;text-align:center;margin-top:20px;color:#246044;text-decoration:none}
</style>
</head>
<body>
<main class="card">
<?php if ($verificationUserId > 0): ?>
<h1>Enter Verification Code</h1>
<p>Enter the six-digit code sent to your Admin email address.</p>
<?php if ($notice !== ""): ?><div class="msg"><?= htmlspecialchars($notice, ENT_QUOTES, "UTF-8") ?></div><?php endif; ?>
<form method="post" action="verify_email_code.php">
<input type="hidden" name="user_id" value="<?= $verificationUserId ?>">
<label for="code">Verification code</label>
<input id="code" name="code" type="text" inputmode="numeric" pattern="[0-9]{6}" minlength="6" maxlength="6" autocomplete="one-time-code" required>
<button type="submit">Verify Code</button>
</form>
<?php else: ?>
<h1>Forgot Password?</h1>
<p>Enter the email address for your Admin account. We will send a one-time verification code by email.</p>
<?php if ($error !== ""): ?><div class="err"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div><?php endif; ?>
<?php if ($notice !== ""): ?><div class="msg"><?= htmlspecialchars($notice, ENT_QUOTES, "UTF-8") ?></div><?php endif; ?>
<form method="post" action="forgot_password.php">
<label for="email">Admin email address</label>
<input id="email" name="email" type="email" maxlength="254" required autocomplete="email"
       value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>">
<button type="submit">Email Verification Code</button>
</form>
<?php endif; ?>
<a href="Login.php">Back to Login</a>
</main>
</body>
</html>
