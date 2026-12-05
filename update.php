<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';

if(isset($_POST['update']))
{
    $order_id = $_POST['order_id'];
    $client_id = $_POST['client_id'];
    $client_name = $_POST['client_name'];
    $branch = $_POST['branch'];
    $item_code = $_POST['item_code'];
    $quantity = $_POST['quantity'];
    $order_received_date = $_POST['order_received_date'];
    $expected_delivery_date = $_POST['expected_delivery_date'];

    $sql = "UPDATE orders SET

            client_id='$client_id',
            client_name='$client_name',
            branch='$branch',
            item_code='$item_code',
            quantity='$quantity',
            order_received_date='$order_received_date',
            expected_delivery_date='$expected_delivery_date'

            WHERE order_id='$order_id'";

    if(mysqli_query($conn,$sql))
    {
        header("Location:index.php");
        exit();
    }
    else
    {
        echo "Error : ".mysqli_error($conn);
    }
}

?>