<?php require_once __DIR__ . '/auth_guard.php'; ?>

<!DOCTYPE html>
<html>

<head>

<title>Add Customer</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body>


<div class="container mt-5">


<div class="card p-4">


<h2>Add Customer</h2>


<form method="POST" action="save_customer.php">


<label>Client Name</label>

<input type="text"
name="client_name"
class="form-control mb-3"
required>



<label>Branch Name</label>

<input type="text"
name="branch_name"
class="form-control mb-3"
required>




<label>Address</label>

<textarea name="address"
class="form-control mb-3"></textarea>




<label>Pincode</label>

<input
type="text"
name="pincode"
class="form-control mb-3"
maxlength="6"
pattern="[0-9]{6}"
title="Pincode must be exactly 6 digits"
required>



<label>GST Number</label>

<input type="text"
name="gst"
class="form-control mb-3">




<label>Registration Number</label>

<input type="text"
name="registration_number"
class="form-control mb-3">



<button class="btn btn-success">

Save

</button>


<a href="customers.php" class="btn btn-secondary">

Back

</a>


</form>


</div>


</div>


</body>

</html>