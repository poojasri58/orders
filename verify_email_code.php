<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

require_once "db.php";

$error = "";
$success = "";
$userId = (int)($_POST["user_id"] ?? $_GET["user_id"] ?? 0);
$step = $_POST["step"] ?? "verify";
$code = trim($_POST["code"] ?? "");
$showPasswordForm = false;

function getActiveAdmin(mysqli $conn, int $userId): bool
{
    $stmt = $conn->prepare(
        "SELECT user_id FROM users
         WHERE user_id = ? AND UPPER(role) = 'ADMIN' AND account_status = 'Active'
         LIMIT 1"
    );
    if (!$stmt) {
        error_log("Password reset admin lookup could not be prepared: " . $conn->error);
        return false;
    }
    $stmt->bind_param("i", $userId);
    $ok = $stmt->execute() && (bool)$stmt->get_result()->fetch_assoc();
    if (!$ok && $stmt->error !== "") {
        error_log("Password reset admin lookup failed: " . $stmt->error);
    }
    $stmt->close();
    return $ok;
}

function getValidResetCode(mysqli $conn, int $userId, string $code): bool
{
    $stmt = $conn->prepare(
        "SELECT code_hash FROM password_reset_email_codes
         WHERE user_id = ? AND expires_at > NOW() AND attempts <= 5 LIMIT 1"
    );
    if (!$stmt) {
        error_log("Password reset code lookup could not be prepared: " . $conn->error);
        return false;
    }
    $stmt->bind_param("i", $userId);
    $ok = $stmt->execute();
    $row = $ok ? $stmt->get_result()->fetch_assoc() : null;
    if (!$ok) {
        error_log("Password reset code lookup failed: " . $stmt->error);
    }
    $stmt->close();
    return $row && hash_equals($row["code_hash"], hash("sha256", $code));
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && $userId > 0) {
    if (!getActiveAdmin($conn, $userId)) {
        $error = "This reset request is invalid. Request a new code.";
    } elseif ($step === "reset") {
        $password = $_POST["password"] ?? "";
        $confirm = $_POST["confirm_password"] ?? "";
        if (!preg_match('/^[0-9]{6}$/', $code) || !getValidResetCode($conn, $userId, $code)) {
            $error = "The code expired or is incorrect. Request a new code.";
        } elseif (strlen($password) < 8) {
            $error = "Use a password with at least 8 characters.";
            $showPasswordForm = true;
        } elseif ($password !== $confirm) {
            $error = "The passwords do not match.";
            $showPasswordForm = true;
        } else {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $transactionStarted = false;
            try {
                if (!$conn->begin_transaction()) {
                    throw new RuntimeException("Could not start password reset transaction.");
                }
                $transactionStarted = true;
                $update = $conn->prepare(
                    "UPDATE users SET password = ?
                     WHERE user_id = ? AND UPPER(role) = 'ADMIN' AND account_status = 'Active'"
                );
                if (!$update) {
                    throw new RuntimeException($conn->error);
                }
                $update->bind_param("si", $newHash, $userId);
                if (!$update->execute() || $update->affected_rows !== 1) {
                    $message = $update->error ?: "Password update did not affect an account.";
                    $update->close();
                    throw new RuntimeException($message);
                }
                $update->close();

                $delete = $conn->prepare(
                    "DELETE FROM password_reset_email_codes
                     WHERE user_id = ? AND code_hash = ? AND expires_at > NOW() AND attempts <= 5"
                );
                if (!$delete) {
                    throw new RuntimeException($conn->error);
                }
                $codeHash = hash("sha256", $code);
                $delete->bind_param("is", $userId, $codeHash);
                if (!$delete->execute() || $delete->affected_rows !== 1) {
                    $message = $delete->error ?: "The reset code expired before it could be used.";
                    $delete->close();
                    throw new RuntimeException($message);
                }
                $delete->close();
                if (!$conn->commit()) {
                    throw new RuntimeException("Could not commit password reset transaction.");
                }
                $transactionStarted = false;
                $success = "Password changed successfully. You can now log in.";
            } catch (Throwable $e) {
                if ($transactionStarted) {
                    $conn->rollback();
                }
                error_log("Admin password reset failed: " . $e->getMessage());
                $error = "Unable to reset the password. Please try again.";
                $showPasswordForm = true;
            }
        }
    } else {
        if (!preg_match('/^[0-9]{6}$/', $code)) {
            $error = "Enter the six-digit code from your email.";
        } else {
            $attempt = $conn->prepare(
                "UPDATE password_reset_email_codes
                 SET attempts = attempts + 1
                 WHERE user_id = ? AND expires_at > NOW() AND attempts < 5"
            );
            if (!$attempt) {
                error_log("Password reset attempt could not be prepared: " . $conn->error);
                $error = "Unable to verify the code right now. Please try again.";
            } else {
                $attempt->bind_param("i", $userId);
                $executed = $attempt->execute();
                $recorded = $executed && $attempt->affected_rows === 1;
                if (!$executed) {
                    error_log("Password reset attempt failed: " . $attempt->error);
                }
                $attempt->close();
                if (!$recorded) {
                    $error = "The code expired or the attempt limit was reached. Request a new code.";
                } elseif (getValidResetCode($conn, $userId, $code)) {
                    $showPasswordForm = true;
                } else {
                    $error = "Incorrect or expired code. Check it and try again.";
                }
            }
        }
    }
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
    $error = "This reset request is invalid. Request a new code.";
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Verify Password Reset Code</title>
<style>
*{box-sizing:border-box;font-family:Segoe UI,Arial,sans-serif}
body{margin:0;min-height:100vh;display:grid;place-items:center;background:#08231d;padding:20px}
.card{width:min(440px,100%);background:#fff;padding:32px;border-radius:16px;box-shadow:0 16px 45px #0003}
h1{color:#143b2e;font-size:25px}p{color:#52645c;line-height:1.5}
label{display:block;margin:18px 0 8px;font-weight:600}
input{width:100%;padding:13px;border:1px solid #ccd7d0;border-radius:8px;font-size:16px}
button{width:100%;border:0;border-radius:8px;background:#b68b35;color:#fff;padding:13px;font-weight:700;font-size:15px;cursor:pointer;margin-top:18px}
.msg,.err{padding:12px;border-radius:8px;font-size:14px}.msg{background:#eaf5ed;color:#205b34}.err{background:#fff0ed;color:#963b2d}
a{display:block;text-align:center;margin-top:20px;color:#246044;text-decoration:none}
</style>
</head>
<body>
<main class="card">
<h1><?= $showPasswordForm ? "Set a New Password" : "Enter Verification Code" ?></h1>
<?php if ($success !== ""): ?>
    <div class="msg"><?= htmlspecialchars($success, ENT_QUOTES, "UTF-8") ?></div>
    <a href="Login.php">Go to Login</a>
<?php elseif ($userId <= 0): ?>
    <div class="err">This reset request is missing or expired. Request a new code.</div>
    <a href="forgot_password.php">Request a new code</a>
<?php elseif (!getActiveAdmin($conn, $userId)): ?>
    <div class="err">This reset request is invalid. Request a new code.</div>
    <a href="forgot_password.php">Request a new code</a>
<?php else: ?>
    <?php if ($error !== ""): ?><div class="err"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div><?php endif; ?>
    <?php if ($showPasswordForm): ?>
        <p>Create a new password for your Admin account.</p>
        <form method="post" action="verify_email_code.php">
            <input type="hidden" name="step" value="reset">
            <input type="hidden" name="user_id" value="<?= $userId ?>">
            <input type="hidden" name="code" value="<?= htmlspecialchars($code, ENT_QUOTES, "UTF-8") ?>">
            <label for="password">New password</label>
            <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>
            <label for="confirm_password">Confirm new password</label>
            <input id="confirm_password" name="confirm_password" type="password" minlength="8" autocomplete="new-password" required>
            <button type="submit">Change Password</button>
        </form>
    <?php else: ?>
        <p>Enter the six-digit code sent to your Admin email address.</p>
        <form method="post" action="verify_email_code.php">
            <input type="hidden" name="user_id" value="<?= $userId ?>">
            <label for="code">Verification code</label>
            <input id="code" name="code" type="text" inputmode="numeric" pattern="[0-9]{6}" minlength="6" maxlength="6" autocomplete="one-time-code" required>
            <button type="submit">Verify Code</button>
        </form>
    <?php endif; ?>
<?php endif; ?>
</main>
</body>
</html>
