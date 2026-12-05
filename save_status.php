<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';

if(isset($_POST['save']))
{

$order_id=$_POST['order_id'];

$status=$_POST['status'];

$delivery_date=$_POST['delivery_date'];

$sql="UPDATE order_status

SET

status='$status',

delivery_date='$delivery_date'

WHERE order_id='$order_id'";

if(mysqli_query($conn,$sql))
{

header("Location:index.php");

exit();

}

else

{

echo mysqli_error($conn);

}

}

?>