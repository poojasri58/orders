<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';

$client_name=$_POST['client_name'];
$branch_name=$_POST['branch_name'];
$address=$_POST['address'];
$pincode=$_POST['pincode'];
$gst=$_POST['gst'];
$registration_number=$_POST['registration_number'];

/* CHECK WHETHER CLIENT ALREADY EXISTS */

$check=mysqli_query($conn,
"SELECT client_id
FROM customers
WHERE client_name='$client_name'
LIMIT 1");

if(mysqli_num_rows($check)>0)
{
    $row=mysqli_fetch_assoc($check);

    $client_id=$row['client_id'];
}
$branchCheck=mysqli_query($conn,

"SELECT *

FROM customers

WHERE client_id='$client_id'

AND branch_name='$branch_name'");

if(mysqli_num_rows($branchCheck)>0)
{

echo "<script>

alert('Branch already exists for this client.');

window.location='add_customer.php';

</script>";

exit();

}
else
{

    $result=mysqli_query($conn,
    "SELECT MAX(client_id) lastid
    FROM customers");

    $row=mysqli_fetch_assoc($result);

    if($row['lastid']=="")
    {
        $client_id="C001";
    }
    else
    {
        $num=intval(substr($row['lastid'],1));

        $num++;

        $client_id="C".str_pad($num,3,"0",STR_PAD_LEFT);
    }

}

$sql="INSERT INTO customers
(
client_id,
client_name,
branch_name,
address,
pincode,
gst,
registration_number
)

VALUES
(
'$client_id',
'$client_name',
'$branch_name',
'$address',
'$pincode',
'$gst',
'$registration_number'
)";

if(mysqli_query($conn,$sql))
{
    header("Location: customers.php");
}
else
{
    echo mysqli_error($conn);
}

?>