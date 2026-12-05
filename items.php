<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';


/* =========================================================
   FETCH ITEMS
   ========================================================= */

$sql = "
    SELECT
        oi.item_id,
        oi.order_id,

        o.client_name,
        o.branch,
        o.item_code,
        o.quantity,

        oi.item_name,
        oi.no_pcs,
        oi.gross_weight,
        oi.re_weight,
        oi.crystal_weight,
        oi.pearl_weight,
        oi.enamel_weight,
        oi.cz_weight,
        oi.black_beads_weight,
        oi.touch,
        oi.stone_weight,
        oi.net_weight,
        oi.pure_weight

    FROM order_items oi

    LEFT JOIN orders o
        ON oi.order_id = o.order_id

    ORDER BY oi.item_id DESC
";


$result = mysqli_query($conn, $sql);


if (!$result) {

    die(
        "Item Query Error: "
        . mysqli_error($conn)
    );

}


/* =========================================================
   FETCH ORDER IDS
   ========================================================= */

$orderSql = "
    SELECT
        order_id
    FROM orders
    ORDER BY order_id DESC
";


$orderResult = mysqli_query(
    $conn,
    $orderSql
);


if (!$orderResult) {

    die(
        "Order Query Error: "
        . mysqli_error($conn)
    );

}

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">


<title>
BVR Brothers - Item Section
</title>


<!-- =====================================================
     BOOTSTRAP
     ===================================================== -->

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">


<!-- =====================================================
     BOOTSTRAP ICONS
     ===================================================== -->

<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<style>
/* =========================================================
   BVR BROTHERS — EMERALD & CHAMPAGNE GOLD THEME
   ========================================================= */

:root {
    --emerald: #063c32;
    --emerald-dark: #022b24;
    --emerald-soft: #0b4a3d;
    --gold: #d9a441;
    --gold-light: #e8c978;
    --ivory: #faf7ef;
    --cream: #f4efe2;
    --text: #24332f;
    --muted: #71807b;
    --border: #ded8ca;
    --white: #ffffff;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background:
        radial-gradient(circle at 10% 0%, rgba(217,164,65,.08), transparent 28%),
        linear-gradient(135deg, #f8f5ed 0%, #f1ede2 100%);
    font-family: "Segoe UI", Arial, sans-serif;
    color: var(--text);
}

.main-container {
    padding: 34px;
    min-height: 100vh;
}

.container-box {
    background: rgba(255,255,255,.96);
    padding: 28px;
    border-radius: 18px;
    border: 1px solid rgba(217,164,65,.25);
    box-shadow: 0 14px 40px rgba(2,43,36,.10);
}

/* =========================================================
   PAGE HEADER
   ========================================================= */

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    margin-bottom: 25px;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--border);
}

.page-title {
    margin: 0;
    color: var(--emerald);
    font-family: Georgia, "Times New Roman", serif;
    font-size: 30px;
    font-weight: 600;
    letter-spacing: .2px;
}

.page-title::first-letter {
    color: var(--gold);
}

.page-title i {
    color: var(--gold);
    margin-right: 8px;
}

.add-button {
    background: linear-gradient(135deg, var(--gold-light), var(--gold));
    color: var(--emerald-dark);
    border: 1px solid #c8932f;
    padding: 11px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 700;
    box-shadow: 0 5px 14px rgba(217,164,65,.22);
    transition: .25s ease;
}

.add-button:hover {
    background: var(--emerald);
    color: #fff;
    border-color: var(--emerald);
    transform: translateY(-1px);
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.dashboard-button {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 11px 16px;
    border: 1px solid var(--emerald);
    border-radius: 8px;
    background: var(--emerald);
    color: #fff;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
    transition: .25s ease;
}

.dashboard-button:hover {
    background: var(--emerald-dark);
    border-color: var(--emerald-dark);
    color: #fff;
}

/* =========================================================
   SEARCH
   ========================================================= */

.search-box {
    margin-bottom: 22px;
    max-width: 520px;
    position: relative;
}

.search-box::before {
    content: "\f52a";
    font-family: "bootstrap-icons";
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--gold);
    z-index: 2;
}

.search-box .form-control {
    height: 44px;
    padding-left: 40px;
    border: 1px solid var(--border);
    border-radius: 9px;
    background: #fffdf8;
    color: var(--text);
    box-shadow: 0 3px 12px rgba(2,43,36,.05);
}

.search-box .form-control:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(217,164,65,.13);
}

/* =========================================================
   TABLE
   ========================================================= */

.table-container {
    overflow-x: auto;
    border: 1px solid var(--border);
    border-radius: 12px;
    background: var(--white);
}

table {
    width: 100%;
    min-width: 1900px;
    border-collapse: separate;
    border-spacing: 0;
    margin-bottom: 0 !important;
}

th {
    background: var(--emerald) !important;
    color: #fffaf0 !important;
    text-align: center;
    white-space: nowrap;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: .3px;
    padding: 13px 11px !important;
    border-color: #1a5a4d !important;
}

th:first-child {
    border-top-left-radius: 10px;
}

th:last-child {
    border-top-right-radius: 10px;
}

td {
    text-align: center;
    white-space: nowrap;
    vertical-align: middle;
    font-size: 13px;
    color: #34433e;
    padding: 11px !important;
    border-color: #e6e0d4 !important;
}

tbody tr {
    transition: .18s ease;
}

tbody tr:nth-child(even) {
    background-color: #fcfaf5;
}

tbody tr:hover {
    background-color: #f7efd9 !important;
}

.readonly {
    background-color: #eeeade !important;
    color: #68736f !important;
    cursor: not-allowed;
}

/* =========================================================
   MODAL
   ========================================================= */

#addItemModal .modal-dialog {
    width: 95%;
    max-width: 1050px;
    margin: 15px auto;
}

#addItemModal .modal-content {
    border: 1px solid rgba(217,164,65,.35);
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 25px 70px rgba(2,43,36,.25);
}

#addItemModal .modal-header {
    background: linear-gradient(135deg, var(--emerald-dark), var(--emerald));
    color: #fffdf7;
    padding: 17px 20px;
    border: none;
    position: relative;
}

#addItemModal .modal-header::after {
    content: "";
    position: absolute;
    left: 20px;
    right: 20px;
    bottom: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--gold), transparent);
}

#addItemModal .modal-title {
    font-family: Georgia, "Times New Roman", serif;
    font-size: 20px;
    font-weight: 600;
    letter-spacing: .2px;
}

#addItemModal .modal-title i {
    color: var(--gold-light);
    margin-right: 7px;
}

#addItemModal .modal-header .btn-close {
    filter: invert(1);
}

#addItemModal .modal-body {
    height: auto !important;
    max-height: calc(100vh - 180px) !important;
    min-height: 300px;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    padding: 22px;
    background: var(--ivory);
}

#addItemModal .modal-body::-webkit-scrollbar {
    width: 9px;
}

#addItemModal .modal-body::-webkit-scrollbar-track {
    background: #ebe6d9;
}

#addItemModal .modal-body::-webkit-scrollbar-thumb {
    background: #b99a55;
    border-radius: 10px;
}

#addItemModal .modal-body::-webkit-scrollbar-thumb:hover {
    background: var(--emerald);
}

#addItemModal .section-title {
    color: var(--emerald);
    font-family: Georgia, "Times New Roman", serif;
    font-size: 16px;
    font-weight: 600;
    margin-top: 5px;
    margin-bottom: 14px;
    padding-bottom: 8px;
    border-bottom: 1px solid var(--gold);
}

#addItemModal .section-title::before {
    content: "✦";
    color: var(--gold);
    margin-right: 7px;
}

#addItemModal .order-info,
#addItemModal .calculation-box {
    background: #fffdf8;
    padding: 17px;
    border-radius: 10px;
    border: 1px solid var(--border);
    box-shadow: 0 4px 14px rgba(2,43,36,.04);
}

#addItemModal .order-info {
    margin-bottom: 22px;
}

#addItemModal .item-information {
    margin-bottom: 22px;
}

#addItemModal .stone-information {
    margin-bottom: 20px;
}

#addItemModal .form-label {
    font-size: 12px;
    font-weight: 700;
    color: var(--emerald);
    margin-bottom: 6px;
}

#addItemModal .form-control,
#addItemModal .form-select {
    height: 39px;
    border: 1px solid #d8d2c4;
    border-radius: 7px;
    font-size: 13px;
    padding: 7px 10px;
    background-color: #fff;
    color: var(--text);
}

#addItemModal .form-control:focus,
#addItemModal .form-select:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(217,164,65,.14);
}

#addItemModal .readonly {
    background-color: #eeeade !important;
    color: #5e6965;
}

#addItemModal .calculation-box {
    margin-bottom: 20px;
}

#addItemModal .calculation-box .form-control {
    background-color: #f1ecde;
    text-align: center;
    font-weight: 700;
    color: var(--emerald);
    border-color: #d9c99e;
}

#addItemModal .modal-footer {
    background: #fffdf8;
    border-top: 1px solid var(--border);
    padding: 13px 20px;
    display: flex;
    justify-content: flex-end;
    gap: 9px;
}

#addItemModal .btn-success {
    background: var(--emerald);
    border: 1px solid var(--emerald);
    color: white;
    padding: 9px 18px;
    font-size: 13px;
    font-weight: 700;
    border-radius: 7px;
}

#addItemModal .btn-success:hover {
    background: var(--gold);
    border-color: var(--gold);
    color: var(--emerald-dark);
}

#addItemModal .btn-secondary {
    background: #eeeae0;
    color: var(--text);
    border: 1px solid #d8d2c4;
    padding: 9px 18px;
    font-size: 13px;
    font-weight: 600;
    border-radius: 7px;
}

#addItemModal .btn-secondary:hover {
    background: var(--emerald);
    border-color: var(--emerald);
    color: white;
}

/* =========================================================
   RESPONSIVE
   ========================================================= */

@media (max-width: 768px) {
    .main-container {
        padding: 15px;
    }

    .container-box {
        padding: 18px;
        border-radius: 12px;
    }

    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }

    .page-title {
        font-size: 25px;
    }

    .header-actions {
        width: 100%;
        flex-wrap: wrap;
    }

    .add-button {
        flex: 1;
    }

    .dashboard-button {
        justify-content: center;
    }

    #addItemModal .modal-dialog {
        width: 96%;
        margin: 10px auto;
    }

    #addItemModal .modal-body {
        padding: 15px;
        max-height: calc(100vh - 160px) !important;
    }
}

</style>

</head>


<body>


<div class="main-container">


<div class="container-box">


<!-- =====================================================
     PAGE HEADER
     ===================================================== -->

<div class="page-header">


<h1 class="page-title">

<i class="bi bi-gem"></i>

Item Section

</h1>


<div class="header-actions">

<a
href="<?php echo htmlspecialchars($dashboardUrl, ENT_QUOTES, 'UTF-8'); ?>"
class="dashboard-button">

<i class="bi bi-grid"></i>

Dashboard

</a>

<button
type="button"
class="add-button"
data-bs-toggle="modal"
data-bs-target="#addItemModal">

<i class="bi bi-plus-circle"></i>

Add Item

</button>

</div>


</div>



<!-- =====================================================
     SEARCH
     ===================================================== -->

<div class="search-box">


<input
type="text"
id="searchInput"
class="form-control"
placeholder="Search Order ID, Client, Branch, Item Code or Item Name">


</div>



<!-- =====================================================
     ITEM TABLE
     ===================================================== -->

<div class="table-container">


<table
id="itemTable"
class="table table-bordered table-hover">


<thead>


<tr>

<th>S.No</th>

<th>Order ID</th>

<th>Client Name</th>

<th>Branch</th>

<th>Item Code</th>

<th>Quantity</th>

<th>Item Name</th>

<th>No. Pcs</th>

<th>Gross Weight</th>

<th>R+E</th>

<th>Crystal</th>

<th>Pearl</th>

<th>Enamel</th>

<th>CZ</th>

<th>Black Beads</th>

<th>Touch</th>

<th>Stone Weight</th>

<th>Net Weight</th>

<th>Pure Weight</th>

<th>Action</th>

</tr>


</thead>


<tbody>


<?php


$count = 1;


while (
    $row =
    mysqli_fetch_assoc($result)
) {


?>


<tr>


<td>

<?= $count++; ?>

</td>


<td>

<?= htmlspecialchars(
    $row['order_id']
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['client_name'] ?? ''
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['branch'] ?? ''
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['item_code'] ?? ''
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['quantity'] ?? ''
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['item_name'] ?? ''
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['no_pcs'] ?? ''
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['gross_weight'] ?? ''
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['re_weight'] ?? ''
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['crystal_weight'] ?? ''
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['pearl_weight'] ?? ''
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['enamel_weight'] ?? ''
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['cz_weight'] ?? ''
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['black_beads_weight'] ?? ''
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['touch'] ?? ''
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['stone_weight'] ?? ''
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['net_weight'] ?? ''
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['pure_weight'] ?? ''
); ?>

</td>


<td>


<a
href="edit_item.php?id=<?= $row['item_id']; ?>"
class="btn btn-success btn-sm">

<i class="bi bi-pencil"></i>

</a>


<a
href="delete_item.php?id=<?= $row['item_id']; ?>"
class="btn btn-danger btn-sm"

onclick="return confirm('Are you sure you want to delete this item?');">

<i class="bi bi-trash"></i>

</a>


</td>


</tr>


<?php

}

?>


</tbody>


</table>


</div>


</div>


</div>



<!-- =====================================================
     ADD ITEM MODAL
     ===================================================== -->

<div
class="modal fade"
id="addItemModal"
tabindex="-1"
aria-hidden="true">


<div
class="modal-dialog modal-xl modal-dialog-scrollable">


<div class="modal-content">


<form
action="save_item.php"
method="POST">


<!-- =================================================
     MODAL HEADER
     ================================================= -->

<div class="modal-header">


<h5 class="modal-title">

<i class="bi bi-gem"></i>

Add Item

</h5>


<button
type="button"
class="btn-close"
data-bs-dismiss="modal"
aria-label="Close">

</button>


</div>



<!-- =================================================
     MODAL BODY
     ================================================= -->

<div class="modal-body">



<!-- =================================================
     ORDER INFORMATION
     ================================================= -->

<h6 class="section-title">

Order Information

</h6>


<div class="order-info">


<div class="row g-3">


<!-- ORDER ID -->

<div class="col-md-3">


<label
class="form-label">

Order ID

</label>


<select
name="order_id"
id="order_id"
class="form-select"
required>


<option value="">

Select Order ID

</option>


<?php


mysqli_data_seek(
    $orderResult,
    0
);


while (
    $order =
    mysqli_fetch_assoc(
        $orderResult
    )
) {


?>


<option
value="<?= htmlspecialchars(
    $order['order_id']
); ?>">

Order #<?= htmlspecialchars(
    $order['order_id']
); ?>


</option>


<?php

}

?>


</select>


</div>



<!-- CLIENT NAME -->

<div class="col-md-3">


<label
class="form-label">

Client Name

</label>


<input
type="text"
id="client_name"
class="form-control readonly"
readonly
placeholder="Auto fetched">


</div>



<!-- BRANCH -->

<div class="col-md-3">


<label
class="form-label">

Branch

</label>


<input
type="text"
id="branch"
class="form-control readonly"
readonly
placeholder="Auto fetched">


</div>



<!-- ITEM CODE -->

<div class="col-md-3">


<label
class="form-label">

Item Code

</label>


<input
type="text"
id="item_code"
class="form-control readonly"
readonly
placeholder="Auto fetched">


</div>



<!-- QUANTITY -->

<div class="col-md-3">


<label
class="form-label">

Quantity

</label>


<input
type="text"
id="quantity"
class="form-control readonly"
readonly
placeholder="Auto fetched">


</div>


</div>


</div>



<!-- =================================================
     ITEM INFORMATION
     ================================================= -->

<div class="item-information">


<h6 class="section-title">

Item Information

</h6>


<div class="row g-3">


<!-- ITEM NAME -->

<div class="col-md-4">


<label
class="form-label">

Item Name

</label>


<input
type="text"
name="item_name"
class="form-control"
placeholder="Enter item name"
required>


</div>



<!-- NO. OF PIECES -->

<div class="col-md-4">


<label
class="form-label">

No. of Pieces

</label>


<input
type="number"
name="no_pcs"
class="form-control"
min="1"
placeholder="Enter number of pieces"
required>


</div>



<!-- GROSS WEIGHT -->

<div class="col-md-4">


<label
class="form-label">

Gross Weight

</label>


<input
type="number"
step="0.001"
min="0"
name="gross_weight"
id="gross_weight"
class="form-control calc"
placeholder="Enter gross weight"
required>


</div>


</div>

</div>



<!-- =================================================
     STONE / MATERIAL DETAILS
     ================================================= -->

<div class="stone-information">


<h6 class="section-title">

Stone / Material Details

</h6>


<div class="row g-3">


<!-- R+E -->

<div class="col-md-2">


<label
class="form-label">

R+E

</label>


<input
type="number"
step="0.001"
min="0"
name="re_weight"
id="re_weight"
class="form-control calc"
value="0">


</div>



<!-- CRYSTAL -->

<div class="col-md-2">


<label
class="form-label">

Crystal

</label>


<input
type="number"
step="0.001"
min="0"
name="crystal_weight"
id="crystal_weight"
class="form-control calc"
value="0">


</div>



<!-- PEARL -->

<div class="col-md-2">


<label
class="form-label">

Pearl

</label>


<input
type="number"
step="0.001"
min="0"
name="pearl_weight"
id="pearl_weight"
class="form-control calc"
value="0">


</div>



<!-- ENAMEL -->

<div class="col-md-2">


<label
class="form-label">

Enamel

</label>


<input
type="number"
step="0.001"
min="0"
name="enamel_weight"
id="enamel_weight"
class="form-control calc"
value="0">


</div>



<!-- CZ -->

<div class="col-md-2">


<label
class="form-label">

CZ

</label>


<input
type="number"
step="0.001"
min="0"
name="cz_weight"
id="cz_weight"
class="form-control calc"
value="0">


</div>



<!-- BLACK BEADS -->

<div class="col-md-2">


<label
class="form-label">

Black Beads

</label>


<input
type="number"
step="0.001"
min="0"
name="black_beads_weight"
id="black_beads_weight"
class="form-control calc"
value="0">


</div>



<!-- TOUCH -->

<div class="col-md-3 mt-3">


<label
class="form-label">

Touch

</label>


<input
type="number"
step="0.01"
min="0"
max="100"
name="touch"
id="touch"
class="form-control calc"
placeholder="Enter touch"
required>


</div>


</div>

</div>



<!-- =================================================
     AUTOMATIC CALCULATIONS
     ================================================= -->

<h6 class="section-title">

Automatic Calculations

</h6>


<div class="calculation-box">


<div class="row g-3">


<!-- STONE WEIGHT -->

<div class="col-md-4">


<label
class="form-label">

Stone Weight

</label>


<input
type="text"
id="stone_weight"
class="form-control readonly"
readonly
value="0.000">


</div>



<!-- NET WEIGHT -->

<div class="col-md-4">


<label
class="form-label">

Net Weight

</label>


<input
type="text"
id="net_weight"
class="form-control readonly"
readonly
value="0.000">


</div>



<!-- PURE WEIGHT -->

<div class="col-md-4">


<label
class="form-label">

Pure Weight

</label>


<input
type="text"
id="pure_weight"
class="form-control readonly"
readonly
value="0.00000">


</div>


</div>


</div>


</div>



<!-- =================================================
     MODAL FOOTER
     ================================================= -->

<div class="modal-footer">


<button
type="submit"
class="btn btn-success">


<i class="bi bi-check-circle"></i>

Save Item


</button>


<button
type="button"
class="btn btn-secondary"
data-bs-dismiss="modal">


Cancel


</button>


</div>


</form>


</div>


</div>


</div>



<!-- =====================================================
     BOOTSTRAP JS
     ===================================================== -->

<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>



<script>


/* =========================================================
   ORDER ID → FETCH ORDER DETAILS
   ========================================================= */

document
.getElementById("order_id")
.addEventListener(
    "change",
    function () {


        let orderId = this.value;


        /* =================================================
           CLEAR FIELDS
           ================================================= */

        if (orderId === "") {


            document
            .getElementById(
                "client_name"
            )
            .value = "";


            document
            .getElementById(
                "branch"
            )
            .value = "";


            document
            .getElementById(
                "item_code"
            )
            .value = "";


            document
            .getElementById(
                "quantity"
            )
            .value = "";


            return;

        }



        /* =================================================
           LOADING
           ================================================= */

        document
        .getElementById(
            "client_name"
        )
        .value = "Loading...";


        document
        .getElementById(
            "branch"
        )
        .value = "Loading...";


        document
        .getElementById(
            "item_code"
        )
        .value = "Loading...";


        document
        .getElementById(
            "quantity"
        )
        .value = "Loading...";



        /* =================================================
           FETCH ORDER DETAILS
           ================================================= */

        fetch(
            "get_order_details.php?order_id="
            +
            encodeURIComponent(orderId)
        )


        .then(
            function(response) {


                if (!response.ok) {

                    throw new Error(
                        "HTTP Error: "
                        +
                        response.status
                    );

                }


                return response.json();

            }
        )


        .then(
            function(data) {


                console.log(
                    "Order Details:",
                    data
                );


                if (data.success) {


                    /* CLIENT NAME */

                    document
                    .getElementById(
                        "client_name"
                    )
                    .value =
                        data.client_name
                        || "";



                    /* BRANCH */

                    document
                    .getElementById(
                        "branch"
                    )
                    .value =
                        data.branch
                        || "";



                    /* ITEM CODE */

                    document
                    .getElementById(
                        "item_code"
                    )
                    .value =
                        data.item_code
                        || "";



                    /* QUANTITY */

                    document
                    .getElementById(
                        "quantity"
                    )
                    .value =
                        data.quantity
                        || "";

                }

                else {


                    document
                    .getElementById(
                        "client_name"
                    )
                    .value = "";


                    document
                    .getElementById(
                        "branch"
                    )
                    .value = "";


                    document
                    .getElementById(
                        "item_code"
                    )
                    .value = "";


                    document
                    .getElementById(
                        "quantity"
                    )
                    .value = "";


                    alert(
                        data.message
                        ||
                        "Order details not found."
                    );

                }

            }
        )


        .catch(
            function(error) {


                console.error(
                    "Order fetch error:",
                    error
                );


                document
                .getElementById(
                    "client_name"
                )
                .value = "";


                document
                .getElementById(
                    "branch"
                )
                .value = "";


                document
                .getElementById(
                    "item_code"
                )
                .value = "";


                document
                .getElementById(
                    "quantity"
                )
                .value = "";


                alert(
                    "Unable to fetch order details. Check get_order_details.php."
                );

            }
        );


    }
);



/* =========================================================
   WEIGHT CALCULATIONS
   ========================================================= */

function calculateWeights()
{


    let gross =
        parseFloat(
            document
            .getElementById(
                "gross_weight"
            )
            .value
        )
        || 0;


    let re =
        parseFloat(
            document
            .getElementById(
                "re_weight"
            )
            .value
        )
        || 0;


    let crystal =
        parseFloat(
            document
            .getElementById(
                "crystal_weight"
            )
            .value
        )
        || 0;


    let pearl =
        parseFloat(
            document
            .getElementById(
                "pearl_weight"
            )
            .value
        )
        || 0;


    let enamel =
        parseFloat(
            document
            .getElementById(
                "enamel_weight"
            )
            .value
        )
        || 0;


    let cz =
        parseFloat(
            document
            .getElementById(
                "cz_weight"
            )
            .value
        )
        || 0;


    let blackBeads =
        parseFloat(
            document
            .getElementById(
                "black_beads_weight"
            )
            .value
        )
        || 0;


    let touch =
        parseFloat(
            document
            .getElementById(
                "touch"
            )
            .value
        )
        || 0;



    /* =================================================
       STONE WEIGHT
       ================================================= */

    let stoneWeight =

        re +
        crystal +
        pearl +
        enamel +
        cz +
        blackBeads;



    /* =================================================
       NET WEIGHT
       ================================================= */

    let netWeight =

        gross -
        stoneWeight;


    if (netWeight < 0) {

        netWeight = 0;

    }



    /* =================================================
       PURE WEIGHT
       ================================================= */

    let pureWeight =

        (
            netWeight *
            touch
        ) / 100;



    /* =================================================
       DISPLAY
       ================================================= */

    document
    .getElementById(
        "stone_weight"
    )
    .value =
        stoneWeight.toFixed(3);


    document
    .getElementById(
        "net_weight"
    )
    .value =
        netWeight.toFixed(3);


    document
    .getElementById(
        "pure_weight"
    )
    .value =
        pureWeight.toFixed(5);

}



/* =========================================================
   CALCULATE WHEN INPUT CHANGES
   ========================================================= */

document
.querySelectorAll(
    ".calc"
)
.forEach(
    function(input) {


        input.addEventListener(
            "input",
            calculateWeights
        );


    }
);


/* INITIAL CALCULATION */

calculateWeights();



/* =========================================================
   SEARCH
   ========================================================= */

document
.getElementById(
    "searchInput"
)
.addEventListener(
    "keyup",
    function() {


        let search =
            this.value
            .toUpperCase();


        let rows =
            document
            .getElementById(
                "itemTable"
            )
            .getElementsByTagName(
                "tr"
            );


        for (
            let i = 1;
            i < rows.length;
            i++
        ) {


            let cells =
                rows[i]
                .getElementsByTagName(
                    "td"
                );


            let found = false;


            for (
                let j = 0;
                j < cells.length - 1;
                j++
            ) {


                let text =
                    cells[j]
                    .textContent
                    ||
                    cells[j]
                    .innerText;


                if (
                    text
                    .toUpperCase()
                    .includes(
                        search
                    )
                ) {


                    found = true;

                    break;

                }

            }


            rows[i].style.display =
                found
                ? ""
                : "none";

        }

    }
);


</script>


</body>

</html>
