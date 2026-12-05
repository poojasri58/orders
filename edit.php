<?php
require_once __DIR__ . '/auth_guard.php';
include 'db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM orders WHERE order_id='$id'";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Order</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header bg-warning">

<h3>Edit Order</h3>

</div>

<div class="card-body">

<form action="update.php" method="POST">

<input
type="hidden"
name="order_id"
value="<?php echo $row['order_id']; ?>">

<!-- Order ID -->

<div class="mb-3">

<label class="form-label">Order ID</label>

<input
type="text"
class="form-control"
value="<?php echo $row['order_id']; ?>"
readonly>

</div>

<!-- Client ID -->

<div class="mb-3">

<label class="form-label">Client ID</label>

<select
class="form-select"
name="client_id"
id="client_id"
onchange="updateClient()"
required>

<option value="">Select Client</option>

<option value="C001"
<?php if($row['client_id']=="C001") echo "selected"; ?>>
C001
</option>

<option value="C002"
<?php if($row['client_id']=="C002") echo "selected"; ?>>
C002
</option>

</select>

</div>

<!-- Client Name -->

<div class="mb-3">

<label class="form-label">Client Name</label>

<input
type="text"
class="form-control"
id="client_name"
name="client_name"
value="<?php echo $row['client_name']; ?>"
readonly>

</div>

<!-- Branch -->

<div class="mb-3">

<label class="form-label">Branch</label>

<select
class="form-select"
name="branch"
id="branch"
required>

</select>

</div>

<!-- Item Code -->

<div class="mb-3">

<label class="form-label">Item Code</label>

<select
class="form-select"
name="item_code"
required>

<option value="BG001"
<?php if($row['item_code']=="BG001") echo "selected"; ?>>
BG001 - Bangle
</option>

<option value="RG001"
<?php if($row['item_code']=="RG001") echo "selected"; ?>>
RG001 - Ring
</option>

<option value="CH001"
<?php if($row['item_code']=="CH001") echo "selected"; ?>>
CH001 - Chain
</option>

<option value="NK001"
<?php if($row['item_code']=="NK001") echo "selected"; ?>>
NK001 - Necklace
</option>

</select>

</div>

<!-- Quantity -->

<div class="mb-3">

<label class="form-label">Quantity</label>

<input
type="number"
name="quantity"
class="form-control"
value="<?php echo $row['quantity']; ?>"
required>

</div>

<!-- Order Received Date -->

<div class="mb-3">

<label class="form-label">Order Received Date</label>

<input
type="date"
name="order_received_date"
class="form-control"
value="<?php echo $row['order_received_date']; ?>"
readonly>

</div>

<!-- Expected Delivery Date -->

<div class="mb-3">

<label class="form-label">Expected Delivery Date</label>

<input
type="date"
name="expected_delivery_date"
class="form-control"
value="<?php echo $row['expected_delivery_date']; ?>"
required>

</div>
<button
type="submit"
name="update"
class="btn btn-primary">

Update Order

</button>

<a
href="index.php"
class="btn btn-secondary">

Back

</a>

</form>

</div>

</div>

</div>

<script>

function updateClient()
{

    var client=document.getElementById("client_id").value;

    var name=document.getElementById("client_name");

    var branch=document.getElementById("branch");

    branch.innerHTML="";

    if(client=="C001")
    {

        name.value="Bhima";

        branch.innerHTML=`
            <option value="Hyderabad">Hyderabad</option>
            <option value="Vijayawada">Vijayawada</option>
        `;

    }

    else if(client=="C002")
    {

        name.value="CMR";

        branch.innerHTML=`
            <option value="Hyderabad">Hyderabad</option>
            <option value="Vizag">Vizag</option>
        `;

    }

<?php if($row['branch']!=""){ ?>

    branch.value="<?php echo $row['branch']; ?>";

<?php } ?>

}

updateClient();

</script>

</body>

</html>