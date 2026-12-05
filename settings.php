<?php

session_start();

require_once __DIR__ . "/auth_guard.php";
include "db.php";

/* =========================================================
   ADMIN ACCESS ONLY
========================================================= */

if (
    !isset($_SESSION["logged_in"]) ||
    $_SESSION["logged_in"] !== true
) {
    header("Location: Login.php");
    exit;
}

if (strtoupper($_SESSION["role"] ?? "") !== "ADMIN") {
    header("Location: dashboard.php");
    exit;
}


/* =========================================================
   FLASH MESSAGE
========================================================= */

$message = $_SESSION["settings_message"] ?? "";
$message_type = $_SESSION["settings_message_type"] ?? "success";

unset($_SESSION["settings_message"]);
unset($_SESSION["settings_message_type"]);


/* =========================================================
   CURRENT ADMIN
========================================================= */

$admin_id = $_SESSION["user_id"];

$stmt = $conn->prepare("
    SELECT user_id, username, role, account_status
    FROM users
    WHERE user_id = ?
");

$stmt->bind_param("i", $admin_id);
$stmt->execute();

$admin_result = $stmt->get_result();
$admin = $admin_result->fetch_assoc();

$stmt->close();


/* =========================================================
   STAFF LOGIN ACCOUNTS
   IMPORTANT:
   These are users-table login accounts.
   They are NOT the workers table records.
========================================================= */

$workers = [];

$result = $conn->query("
    SELECT user_id, username, role, account_status, last_login, created_at
    FROM users
    WHERE UPPER(role) = 'STAFF'
    ORDER BY user_id DESC
");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $workers[] = $row;
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>Settings - BVR Brothers Jewellery</title>

<link rel="stylesheet" href="jewelry-theme.css">

<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
>

<style>

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
}

body {
    background-color: #f4f5f7;
    color: #333;
}

.settings-container {
    min-height: 100vh;
    padding: 30px;
}

.settings-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.settings-header h1 {
    font-size: 28px;
    color: #202b38;
}

.back-button {
    text-decoration: none;
    background-color: #202b38;
    color: white;
    padding: 10px 18px;
    border-radius: 7px;
}

.back-button:hover {
    background-color: #d6a83e;
    color: #202b38;
}

.message {
    padding: 14px 18px;
    border-radius: 7px;
    margin-bottom: 20px;
    font-weight: bold;
}

.message.success {
    background-color: #dff0d8;
    color: #3c763d;
}

.message.error {
    background-color: #f2dede;
    color: #a94442;
}

.settings-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
}

.settings-card {
    background-color: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    border-top: 5px solid #d6a83e;
}

.settings-card.full-width {
    grid-column: 1 / -1;
}

.settings-card h2 {
    color: #202b38;
    margin-bottom: 8px;
}

.settings-card p {
    color: #777;
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 16px;
}

.form-group label {
    display: block;
    margin-bottom: 7px;
    font-weight: bold;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 11px 13px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 15px;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #d6a83e;
}

.btn {
    border: none;
    padding: 11px 18px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
}

.btn-gold {
    background-color: #d6a83e;
    color: #202b38;
}

.btn-gold:hover {
    background-color: #c18b16;
    color: white;
}

.btn-danger {
    background-color: #d9534f;
    color: white;
}

.btn-danger:hover {
    background-color: #b52b27;
}

.table-container {
    overflow-x: auto;
}

.worker-table {
    width: 100%;
    border-collapse: collapse;
}

.worker-table th {
    background-color: #202b38;
    color: white;
}

.worker-table th,
.worker-table td {
    padding: 13px;
    border: 1px solid #ddd;
    text-align: center;
}

.worker-table tr:nth-child(even) {
    background-color: #f7f7f7;
}

.status-active {
    color: #198754;
    font-weight: bold;
}

.status-inactive {
    color: #d9534f;
    font-weight: bold;
}

.action-buttons {
    display: flex;
    justify-content: center;
    gap: 8px;
    flex-wrap: wrap;
}

.delete-note {
    margin-top: 15px;
    font-size: 13px;
    color: #777;
}

@media (max-width: 900px) {

    .settings-grid {
        grid-template-columns: 1fr;
    }

    .settings-card.full-width {
        grid-column: auto;
    }

}

@media (max-width: 600px) {

    .settings-container {
        padding: 18px;
    }

    .settings-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }

}

</style>

</head>

<body>

<div class="settings-container">

    <!-- =====================================================
         HEADER
    ====================================================== -->

    <div class="settings-header">

        <h1>
            <i class="bi bi-gear"></i>
            Settings
        </h1>

        <a href="dashboard.php" class="back-button">

            <i class="bi bi-arrow-left"></i>

            Back to Dashboard

        </a>

    </div>


    <!-- =====================================================
         MESSAGE
    ====================================================== -->

    <?php if (!empty($message)): ?>

        <div class="message <?php echo htmlspecialchars($message_type); ?>">

            <?php echo htmlspecialchars($message); ?>

        </div>

    <?php endif; ?>


    <div class="settings-grid">


        <!-- =================================================
             CHANGE ADMIN USERNAME
        ================================================== -->

        <div class="settings-card">

            <h2>

                <i class="bi bi-person"></i>

                Change Admin Username

            </h2>

            <p>

                Change the Gmail username used for your Admin login.

            </p>

            <form method="POST" action="settings_action.php">

                <input
                    type="hidden"
                    name="action"
                    value="change_admin_username"
                >

                <div class="form-group">

                    <label>Current Username</label>

                    <input
                        type="email"
                        value="<?php echo htmlspecialchars($admin["username"] ?? ""); ?>"
                        disabled
                    >

                </div>

                <div class="form-group">

                    <label>New Username</label>

                    <input
                        type="email"
                        name="new_username"
                        placeholder="Enter new Gmail"
                        required
                    >

                </div>

                <button type="submit" class="btn btn-gold">

                    <i class="bi bi-check-circle"></i>

                    Change Username

                </button>

            </form>

        </div>


        <!-- =================================================
             CHANGE ADMIN PASSWORD
        ================================================== -->

        <div class="settings-card">

            <h2>

                <i class="bi bi-lock"></i>

                Change Admin Password

            </h2>

            <p>

                Change the password for your Admin account.

            </p>

            <form method="POST" action="settings_action.php">

                <input
                    type="hidden"
                    name="action"
                    value="change_admin_password"
                >

                <div class="form-group">

                    <label>Current Password</label>

                    <input
                        type="password"
                        name="current_password"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>New Password</label>

                    <input
                        type="password"
                        name="new_password"
                        minlength="6"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Confirm New Password</label>

                    <input
                        type="password"
                        name="confirm_password"
                        minlength="6"
                        required
                    >

                </div>

                <button type="submit" class="btn btn-gold">

                    <i class="bi bi-key"></i>

                    Change Password

                </button>

            </form>

        </div>


        <!-- =================================================
             ADD STAFF ACCOUNT
        ================================================== -->

        <div class="settings-card">

            <h2>

                <i class="bi bi-person-plus"></i>

                Add Staff Account

            </h2>

            <p>

                Create a new Staff login account.

            </p>

            <form method="POST" action="settings_action.php">

                <input
                    type="hidden"
                    name="action"
                    value="add_worker"
                >

                <div class="form-group">

                    <label>Staff Gmail</label>

                    <input
                        type="email"
                        name="worker_username"
                        placeholder="staff@gmail.com"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Password</label>

                    <input
                        type="password"
                        name="worker_password"
                        minlength="6"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Confirm Password</label>

                    <input
                        type="password"
                        name="worker_confirm_password"
                        minlength="6"
                        required
                    >

                </div>

                <button type="submit" class="btn btn-gold">

                    <i class="bi bi-person-plus"></i>

                    Add Staff Account

                </button>

            </form>

        </div>


        <!-- =================================================
             CHANGE STAFF PASSWORD
        ================================================== -->

        <div class="settings-card">

            <h2>

                <i class="bi bi-key"></i>

                Change Staff Password

            </h2>

            <p>

                Change the password of an existing Staff login account.

            </p>

            <form method="POST" action="settings_action.php">

                <input
                    type="hidden"
                    name="action"
                    value="change_worker_password"
                >

                <div class="form-group">

                    <label>Select Staff</label>

                    <select name="worker_id" required>

                        <option value="">

                            -- Select Staff --

                        </option>

                        <?php foreach ($workers as $worker): ?>

                            <option
                                value="<?php echo (int)$worker["user_id"]; ?>"
                            >

                                <?php echo htmlspecialchars($worker["username"]); ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="form-group">

                    <label>New Password</label>

                    <input
                        type="password"
                        name="new_worker_password"
                        minlength="6"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Confirm New Password</label>

                    <input
                        type="password"
                        name="confirm_worker_password"
                        minlength="6"
                        required
                    >

                </div>

                <button type="submit" class="btn btn-gold">

                    <i class="bi bi-key-fill"></i>

                    Change Staff Password

                </button>

            </form>

        </div>


        <!-- =================================================
             STAFF ACCOUNTS
        ================================================== -->

        <div class="settings-card full-width">

            <h2>

                <i class="bi bi-people"></i>

                Staff Login Accounts

            </h2>

            <p>

                These are Staff accounts used to log into the system.
                They are separate from the records in the Workers page.

            </p>

            <div class="table-container">

                <table class="worker-table">

                    <thead>

                        <tr>

                            <th>S.No</th>

                            <th>Username</th>

                            <th>Status</th>

                            <th>Last Login</th>

                            <th>Created At</th>

                            <th>Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php if (count($workers) > 0): ?>

                        <?php $sno = 1; ?>

                        <?php foreach ($workers as $worker): ?>

                            <tr>

                                <td>

                                    <?php echo $sno++; ?>

                                </td>

                                <td>

                                    <?php echo htmlspecialchars($worker["username"]); ?>

                                </td>

                                <td>

                                    <?php if (strtoupper($worker["account_status"]) === "ACTIVE"): ?>

                                        <span class="status-active">

                                            Active

                                        </span>

                                    <?php else: ?>

                                        <span class="status-inactive">

                                            Inactive

                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <?php

                                    echo !empty($worker["last_login"])
                                        ? htmlspecialchars($worker["last_login"])
                                        : "Never";

                                    ?>

                                </td>

                                <td>

                                    <?php echo htmlspecialchars($worker["created_at"]); ?>

                                </td>

                                <td>

                                    <div class="action-buttons">

                                        <!-- CHANGE PASSWORD -->

                                        <form
                                            method="POST"
                                            action="settings_action.php"
                                        >

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="change_worker_password"
                                            >

                                            <input
                                                type="hidden"
                                                name="worker_id"
                                                value="<?php echo (int)$worker["user_id"]; ?>"
                                            >

                                            <input
                                                type="password"
                                                name="new_worker_password"
                                                placeholder="New password"
                                                minlength="6"
                                                required
                                            >

                                            <input
                                                type="password"
                                                name="confirm_worker_password"
                                                placeholder="Confirm"
                                                minlength="6"
                                                required
                                            >

                                            <button
                                                type="submit"
                                                class="btn btn-gold"
                                            >

                                                Change Password

                                            </button>

                                        </form>


                                        <!-- DELETE STAFF -->

                                        <form
                                            method="POST"
                                            action="settings_action.php"
                                            onsubmit="return confirm(
                                                'Are you sure you want to delete this Staff login account? This will NOT delete anything from the Workers table.'
                                            );"
                                        >

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="delete_worker"
                                            >

                                            <input
                                                type="hidden"
                                                name="worker_id"
                                                value="<?php echo (int)$worker["user_id"]; ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="btn btn-danger"
                                            >

                                                <i class="bi bi-trash"></i>

                                                Delete

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="6">

                                No Staff login accounts found.

                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <div class="delete-note">

                <i class="bi bi-info-circle"></i>

                Deleting a Staff here removes only their login account
                from the <strong>users</strong> table. It does not delete
                records from the <strong>workers</strong> table.

            </div>

        </div>


    </div>

</div>

</body>

</html>