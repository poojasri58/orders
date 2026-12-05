<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';


$id=$_GET['id'];


$sql="DELETE FROM customers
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