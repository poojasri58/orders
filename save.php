<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';

if(isset($_POST['submit']))
{

    $client_id = $_POST['client_id'];

    $client_name = $_POST['client_name'];

    $branch = $_POST['branch'];

    $item_code = $_POST['item_code'];

    $quantity = $_POST['quantity'];

    $order_received_date = $_POST['order_received_date'];

    $expected_delivery_date = $_POST['expected_delivery_date'];

    $sql = "INSERT INTO orders
    (
        client_id,
        client_name,
        branch,
        item_code,
        quantity,
        order_received_date,
        expected_delivery_date
    )

    VALUES
    (
        '$client_id',
        '$client_name',
        '$branch',
        '$item_code',
        '$quantity',
        '$order_received_date',
        '$expected_delivery_date'
    )";

    if(mysqli_query($conn, $sql))
    {

        $order_id = mysqli_insert_id($conn);

        mysqli_query($conn,

        "INSERT INTO order_status(order_id,status)

        VALUES('$order_id','On Progress')");

        header("Location: index.php");

        exit();

    }

    else
    {

        echo "Error : " . mysqli_error($conn);

    }

}

?>