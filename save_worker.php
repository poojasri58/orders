<?php
require_once __DIR__ . '/auth_guard.php';
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add_worker.php');
    exit;
}

$worker_id = trim($_POST['worker_id'] ?? '');
$worker_name = trim($_POST['worker_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$assigned_item = trim($_POST['assigned_item'] ?? '');
$weight_given = $_POST['weight_given'] ?? '';
$wastage = $_POST['wastage'] ?? '0';
$given_date = $_POST['given_date'] ?? '';
$return_date = trim($_POST['return_date'] ?? '');
$return_date = $return_date === '' ? null : $return_date;

if (
    $worker_id === '' || $worker_name === '' || $phone === '' ||
    $assigned_item === '' || $weight_given === '' || $given_date === '' ||
    !is_numeric($weight_given) || !is_numeric($wastage)
) {
    http_response_code(400);
    exit('Please provide valid values for all required worker fields.');
}

$stmt = mysqli_prepare(
    $conn,
    'INSERT INTO workers (worker_id, worker_name, phone, assigned_item, weight_given, wastage, given_date, return_date)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
);

if (!$stmt) {
    http_response_code(500);
    exit('Unable to prepare worker record: ' . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8'));
}

mysqli_stmt_bind_param(
    $stmt,
    'ssssddss',
    $worker_id,
    $worker_name,
    $phone,
    $assigned_item,
    $weight_given,
    $wastage,
    $given_date,
    $return_date
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header('Location: workers.php');
    exit;
}

$error = mysqli_stmt_error($stmt);
mysqli_stmt_close($stmt);
http_response_code(500);
exit('Unable to save worker: ' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8'));
?>
