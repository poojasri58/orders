<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';

$id=$_GET['id'];

$sql="SELECT orders.*,order_status.status,order_status.delivery_date

FROM orders

LEFT JOIN order_status

ON orders.order_id=order_status.order_id

WHERE orders.order_id='$id'";

$result=mysqli_query($conn,$sql);

$row=mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>

<html>

<head>

<title>Update Status</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header bg-warning">

<h3>Update Order Status</h3>

</div>

<div class="card-body">

<form action="save_status.php" method="POST">

<input type="hidden"

name="order_id"

value="<?php echo $row['order_id']; ?>">

<div class="mb-3">

<label>Order ID</label>

<input

type="text"

class="form-control"

value="<?php echo $row['order_id']; ?>"

readonly>

</div>
<div class="mb-3">

<label>Status</label>

<select

name="status"

class="form-select">

<option value="On Progress"

<?php

if($row['status']=="On Progress")

echo "selected";

?>

>

On Progress

</option>

<option value="Delivered"

<?php

if($row['status']=="Delivered")

echo "selected";

?>

>

Delivered

</option>

</select>

</div>

<div class="mb-3">

<label>Delivery Date</label>

<input
type="date"
name="delivery_date"
class="form-control"
value="<?php echo $row['delivery_date']; ?>">
</div>

<button

type="submit"

name="save"

class="btn btn-success">

Save

</button>

<a href="index.php"

class="btn btn-secondary">

Back

</a>

</form>

</div>

</div>

</div>

</body>

</html>