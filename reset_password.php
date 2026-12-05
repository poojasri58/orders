<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

require_once "db.php";

$error = "";
$success = "";
$userId = (int)($_SESSION["email_verified_reset_user_id"] ?? 0);
$verifiedAt = (int)($_SESSION["email_reset_verified_at"] ?? 0);
$verified = $userId > 0 && $verifiedAt > 0 && time() - $verifiedAt <= 600;

if (!$verified) {
    unset($_SESSION["email_verified_reset_user_id"], $_SESSION["email_reset_verified_at"]);
    $admin = null;
} else {
    $stmt = $conn->prepare(
        "SELECT user_id FROM users
         WHERE user_id = ? AND UPPER(role) = 'ADMIN' AND account_status = 'Active'
         LIMIT 1"
    );
    if (!$stmt) {
        error_log("Verified admin password reset lookup could not be prepared: " . $conn->error);
        $admin = null;
    } else {
        $stmt->bind_param("i", $userId);
        if (!$stmt->execute()) {
            error_log("Verified admin password reset lookup failed: " . $stmt->error);
            $admin = null;
        } else {
            $admin = $stmt->get_result()->fetch_assoc();
        }
        $stmt->close();
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";

    if (!$verified || !$admin) {
        $error = "Email verification has expired. Request a new code.";
    } elseif (strlen($password) < 8) {
        $error = "Use a password with at least 8 characters.";
    } elseif ($password !== $confirm) {
        $error = "The passwords do not match.";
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
            if (!$update->execute()) {
                throw new RuntimeException($update->error);
            }
            if ($update->affected_rows !== 1) {
                $update->close();
                throw new RuntimeException("Password update failed.");
            }
            $update->close();

            $delete = $conn->prepare("DELETE FROM password_reset_email_codes WHERE user_id = ?");
            if (!$delete) {
                throw new RuntimeException($conn->error);
            }
            $delete->bind_param("i", $userId);
            if (!$delete->execute()) {
                throw new RuntimeException($delete->error);
            }
            $delete->close();

            if (!$conn->commit()) {
                throw new RuntimeException("Could not commit password reset transaction.");
            }
            $transactionStarted = false;
            unset($_SESSION["email_verified_reset_user_id"], $_SESSION["email_reset_verified_at"]);
            $success = "Password changed successfully. You can now log in.";
        } catch (Throwable $e) {
            if ($transactionStarted) {
                $conn->rollback();
            }
            error_log("Admin password reset failed: " . $e->getMessage());
            $error = "Unable to reset the password. Please try again.";
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Reset Admin Password</title>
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
<h1>Set a New Password</h1>
<?php if ($success !== ""): ?>
    <div class="msg"><?= htmlspecialchars($success, ENT_QUOTES, "UTF-8") ?></div>
    <a href="Login.php">Go to Login</a>
<?php elseif (!$verified || !$admin): ?>
    <div class="err">Email verification has expired. Request a new code.</div>
    <a href="forgot_password.php">Request a new code</a>
<?php else: ?>
    <?php if ($error !== ""): ?><div class="err"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div><?php endif; ?>
    <p>Create a new password for your Admin account.</p>
    <form method="post" action="reset_password.php">
        <label for="password">New password</label>
        <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>
        <label for="confirm_password">Confirm new password</label>
        <input id="confirm_password" name="confirm_password" type="password" minlength="8" autocomplete="new-password" required>
        <button type="submit">Change Password</button>
    </form>
<?php endif; ?>
</main>
</body>
</html>
