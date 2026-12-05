<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';


$id=$_POST['client_id'];

$client_name=$_POST['client_name'];
$branch_name=$_POST['branch_name'];
$address=$_POST['address'];
$pincode=$_POST['pincode'];
$gst=$_POST['gst'];
$registration_number=$_POST['registration_number'];



$sql="UPDATE customers SET

client_name='$client_name',
branch_name='$branch_name',
address='$address',
pincode='$pincode',
gst='$gst',
registration_number='$registration_number'

WHERE client_id='$id'";



if(mysqli_query($conn,$sql))
{
    header("Location: customers.php");
}

else
{
    echo mysqli_error($conn);
}


?>