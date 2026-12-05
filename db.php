<?php
$conn = mysqli_connect("localhost:3308", "root", "", "orders_db");
if (!$conn)
{
    die("Connection failed: " . mysqli_connect_error());
}
?>
