<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';

if(isset($_GET['id']))
{
    $client_id=$_GET['id'];

    $result=mysqli_query($conn,

    "SELECT DISTINCT branch_name
    FROM customers
    WHERE client_id='$client_id'
    ORDER BY branch_name");

    echo "<option value=''>Select Branch</option>";

    while($row=mysqli_fetch_assoc($result))
    {
        echo "<option value='".$row['branch_name']."'>".$row['branch_name']."</option>";
    }
}

?>