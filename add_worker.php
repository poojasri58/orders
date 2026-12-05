<?php
require_once __DIR__ . '/auth_guard.php';
include 'db.php';

/* Generate Worker ID */

$result=mysqli_query($conn,"SELECT MAX(worker_id) AS last_id FROM workers");
$row=mysqli_fetch_assoc($result);

if($row['last_id']=="")
{
    $worker_id="W001";
}
else
{
    $num=intval(substr($row['last_id'],1));
    $num++;
    $worker_id="W".str_pad($num,3,"0",STR_PAD_LEFT);
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Add Worker</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header bg-primary text-white">

<h3>Add Worker</h3>

</div>

<div class="card-body">

<form action="save_worker.php" method="POST">

<div class="mb-3">

<label>Worker ID</label>

<input
type="text"
name="worker_id"
class="form-control"
value="<?php echo $worker_id;?>"
readonly>

</div>

<div class="mb-3">

<label>Worker Name</label>

<input
type="text"
name="worker_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Phone Number</label>

<input
type="text"
name="phone"
class="form-control"
maxlength="10"
required>

</div>

<div class="mb-3">

<label>Assigned Item</label>

<input
type="text"
name="assigned_item"
class="form-control"
placeholder="Example: BG001"
required>

</div>

<div class="mb-3">

<label>Weight Given (grams)</label>

<input
type="number"
step="0.001"
name="weight_given"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Wastage (grams)</label>

<input
type="number"
step="0.001"
name="wastage"
class="form-control"
value="0">

</div>

<div class="mb-3">

<label>Given Date</label>

<input
type="date"
name="given_date"
class="form-control"
value="<?php echo date('Y-m-d');?>"
required>

</div>

<div class="mb-3">

<label>Return Date</label>

<input
type="date"
name="return_date"
class="form-control">

</div>

<button
type="submit"
class="btn btn-success">

Save Worker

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