<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';

if(isset($_GET['id']))
{
    $order_id = $_GET['id'];

    $sql = "DELETE FROM orders WHERE order_id='$order_id'";

    if(mysqli_query($conn, $sql))
    {
        header("Location: index.php");
        exit();
    }
    else
    {
        echo "Error : " . mysqli_error($conn);
    }
}
else
{
    header("Location: index.php");
    exit();
}

?>