<?php
require_once __DIR__ . '/auth_guard.php';
include 'db.php';

$id=$_GET['id'];

$result=mysqli_query($conn,
"SELECT * FROM workers WHERE worker_id='$id'");

$row=mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Worker</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header bg-warning">

<h3>Edit Worker</h3>

</div>

<div class="card-body">

<form action="update_worker.php" method="POST">

<div class="mb-3">

<label>Worker ID</label>

<input
type="text"
name="worker_id"
class="form-control"
value="<?php echo $row['worker_id'];?>"
readonly>

</div>

<div class="mb-3">

<label>Worker Name</label>

<input
type="text"
name="worker_name"
class="form-control"
value="<?php echo $row['worker_name'];?>"
required>

</div>

<div class="mb-3">

<label>Phone Number</label>

<input
type="text"
name="phone"
class="form-control"
value="<?php echo $row['phone'];?>"
required>

</div>

<div class="mb-3">

<label>Assigned Item</label>

<input
type="text"
name="assigned_item"
class="form-control"
value="<?php echo $row['assigned_item'];?>"
required>

</div>

<div class="mb-3">

<label>Weight Given</label>

<input
type="number"
step="0.001"
name="weight_given"
class="form-control"
value="<?php echo $row['weight_given'];?>"
required>

</div>

<div class="mb-3">

<label>Wastage</label>

<input
type="number"
step="0.001"
name="wastage"
class="form-control"
value="<?php echo $row['wastage'];?>">

</div>

<div class="mb-3">

<label>Given Date</label>

<input
type="date"
name="given_date"
class="form-control"
value="<?php echo $row['given_date'];?>"
required>

</div>

<div class="mb-3">

<label>Return Date</label>

<input
type="date"
name="return_date"
class="form-control"
value="<?php echo $row['return_date'];?>">

</div>

<button
type="submit"
class="btn btn-success">

Update

</button>

<a
href="workers.php"
class="btn btn-secondary">

Back

</a>

</form>

</div>

</div>

</div>

</body>

</html>