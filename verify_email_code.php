<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

require_once "db.php";

$error = "";
$userId = (int)($_SESSION["email_reset_user_id"] ?? 0);
if ($userId <= 0) {
    header("Location: forgot_password.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $code = trim($_POST["code"] ?? "");
    if (!preg_match('/^[0-9]{6}$/', $code)) {
        $error = "Enter the six-digit code from your email.";
    } else {
        $attempt = $conn->prepare(
            "UPDATE password_reset_email_codes c
             JOIN users u ON u.user_id = c.user_id
             SET c.attempts = c.attempts + 1
             WHERE c.user_id = ? AND c.expires_at > NOW() AND c.attempts < 5
               AND UPPER(u.role) = 'ADMIN' AND u.account_status = 'Active'"
        );
        if (!$attempt) {
            error_log("Admin email reset attempt could not be prepared: " . $conn->error);
            $error = "Unable to verify the code right now. Please try again.";
        } else {
            $attempt->bind_param("i", $userId);
            if (!$attempt->execute()) {
                error_log("Admin email reset attempt failed: " . $attempt->error);
                $error = "Unable to verify the code right now. Please try again.";
            }
            $recorded = $attempt->affected_rows === 1;
            $attempt->close();

            if ($error === "" && !$recorded) {
                $error = "The code expired or the attempt limit was reached. Request a new code.";
            } elseif ($error === "") {
                $lookup = $conn->prepare(
                    "SELECT code_hash FROM password_reset_email_codes
                     WHERE user_id = ? AND expires_at > NOW() AND attempts <= 5 LIMIT 1"
                );
                if (!$lookup) {
                    error_log("Admin email reset code lookup could not be prepared: " . $conn->error);
                    $error = "Unable to verify the code right now. Please try again.";
                } else {
                    $lookup->bind_param("i", $userId);
                    if (!$lookup->execute()) {
                        error_log("Admin email reset code lookup failed: " . $lookup->error);
                        $error = "Unable to verify the code right now. Please try again.";
                        $stored = null;
                    } else {
                        $stored = $lookup->get_result()->fetch_assoc();
                    }
                    $lookup->close();

                    if ($error === "" && (!$stored || !hash_equals($stored["code_hash"], hash("sha256", $code)))) {
                        $error = "Incorrect or expired code. Check it and try again.";
                    } elseif ($error === "") {
                        $consume = $conn->prepare(
                            "DELETE FROM password_reset_email_codes
                             WHERE user_id = ? AND expires_at > NOW() AND attempts <= 5"
                        );
                        if (!$consume) {
                            error_log("Admin email reset code could not be consumed: " . $conn->error);
                            $error = "Unable to verify the code right now. Please try again.";
                        } else {
                            $consume->bind_param("i", $userId);
                            if (!$consume->execute()) {
                                error_log("Admin email reset code could not be consumed: " . $consume->error);
                            }
                            $consumed = $consume->affected_rows === 1;
                            $consume->close();

                            if ($consumed) {
                                session_regenerate_id(true);
                                $_SESSION["email_verified_reset_user_id"] = $userId;
                                $_SESSION["email_reset_verified_at"] = time();
                                unset($_SESSION["email_reset_user_id"]);
                                header("Location: reset_password.php");
                                exit;
                            }
                            $error = "The code expired. Request a new code.";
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
<title>Verify Email Code</title>
<style>
*{box-sizing:border-box;font-family:Segoe UI,Arial,sans-serif}
body{margin:0;min-height:100vh;display:grid;place-items:center;background:#08231d;padding:20px}
.card{width:min(440px,100%);background:#fff;padding:32px;border-radius:16px;box-shadow:0 16px 45px #0003}
h1{color:#143b2e;font-size:25px}p{color:#52645c;line-height:1.5}
label{display:block;margin:22px 0 8px;font-weight:600}
input{width:100%;padding:13px;border:1px solid #ccd7d0;border-radius:8px;font-size:20px;letter-spacing:5px}
button{width:100%;border:0;border-radius:8px;background:#b68b35;color:#fff;padding:13px;font-weight:700;font-size:15px;cursor:pointer;margin-top:16px}
.err{padding:12px;background:#fff0ed;color:#963b2d;border-radius:8px;font-size:14px}
a{display:block;text-align:center;margin-top:20px;color:#246044;text-decoration:none}
</style>
</head>
<body>
<main class="card">
<h1>Check your email</h1>
<p>Enter the six-digit password reset code we sent. It expires in 10 minutes.</p>
<?php if ($error !== ""): ?><div class="err"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div><?php endif; ?>
<form method="post" action="verify_email_code.php">
<label for="code">Verification code</label>
<input id="code" name="code" type="text" inputmode="numeric" pattern="[0-9]{6}"
       minlength="6" maxlength="6" autocomplete="one-time-code" required autofocus>
<button type="submit">Verify Code</button>
</form>
<a href="forgot_password.php">Request a new code</a>
</main>
</body>
</html>
