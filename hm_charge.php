<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';


/* =========================================================
   FETCH HM CHARGES
========================================================= */

$sql = "

    SELECT

        hc.hm_charge_id,

        hc.order_id,

        hc.item_id,

        hc.item_name,

        hc.rate,

        hc.no_pcs,

        hc.cost,

        o.client_name,

        o.branch,

        o.item_code,

        o.quantity

    FROM hm_charges hc

    LEFT JOIN orders o
        ON hc.order_id = o.order_id

    ORDER BY
        hc.hm_charge_id DESC

";


$result = mysqli_query(
    $conn,
    $sql
);


if (!$result) {

    die(
        'HM Charge Query Error: '
        . mysqli_error($conn)
    );

}


/* =========================================================
   FETCH ITEMS
========================================================= */

$itemSql = "

    SELECT

        oi.item_id,

        oi.order_id,

        oi.item_name,

        oi.no_pcs,

        o.client_name,

        o.branch,

        o.item_code,

        o.quantity

    FROM order_items oi

    LEFT JOIN orders o
        ON oi.order_id = o.order_id

    ORDER BY
        oi.item_id DESC

";


$itemResult = mysqli_query(
    $conn,
    $itemSql
);


if (!$itemResult) {

    die(
        'Item Query Error: '
        . mysqli_error($conn)
    );

}


$items = [];


while (
    $item =
    mysqli_fetch_assoc($itemResult)
) {

    $items[] = $item;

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

BVR Brothers - HM Charge

</title>


<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">


<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<style>

/* =========================================================
   BVR BROTHERS THEME
========================================================= */

:root {

    --emerald: #063c32;

    --emerald-dark: #022b24;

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

        radial-gradient(
            circle at 10% 0%,
            rgba(217,164,65,.08),
            transparent 28%
        ),

        linear-gradient(
            135deg,
            #f8f5ed 0%,
            #f1ede2 100%
        );

    font-family:
        "Segoe UI",
        Arial,
        sans-serif;

    color:
        var(--text);

}


/* =========================================================
   MAIN
========================================================= */

.main-container {

    padding: 34px;

    min-height: 100vh;

}


.container-box {

    background:
        rgba(255,255,255,.96);

    padding:
        28px;

    border-radius:
        18px;

    border:
        1px solid
        rgba(217,164,65,.25);

    box-shadow:
        0 14px 40px
        rgba(2,43,36,.10);

}


/* =========================================================
   HEADER
========================================================= */

.page-header {

    display:
        flex;

    justify-content:
        space-between;

    align-items:
        center;

    margin-bottom:
        25px;

    padding-bottom:
        20px;

    border-bottom:
        1px solid
        var(--border);

}


.page-title {

    margin:
        0;

    color:
        var(--emerald);

    font-family:
        Georgia,
        "Times New Roman",
        serif;

    font-size:
        30px;

    font-weight:
        600;

}


.page-title i {

    color:
        var(--gold);

    margin-right:
        8px;

}


/* =========================================================
   ADD BUTTON
========================================================= */

.add-button {

    background:
        linear-gradient(
            135deg,
            var(--gold-light),
            var(--gold)
        );

    color:
        var(--emerald-dark);

    border:
        1px solid #c8932f;

    padding:
        11px 20px;

    border-radius:
        8px;

    cursor:
        pointer;

    font-size:
        14px;

    font-weight:
        700;

    box-shadow:
        0 5px 14px
        rgba(217,164,65,.22);

}


.add-button:hover {

    background:
        var(--emerald);

    color:
        #fff;

    border-color:
        var(--emerald);

}


/* =========================================================
   SEARCH
========================================================= */

.search-box {

    margin-bottom:
        22px;

    max-width:
        520px;

}


.search-box input {

    height:
        44px;

    border:
        1px solid
        var(--border);

    border-radius:
        9px;

}


/* =========================================================
   TABLE
========================================================= */

.table-container {

    overflow-x:
        auto;

    border:
        1px solid
        var(--border);

    border-radius:
        12px;

}


table {

    width:
        100%;

    min-width:
        1200px;

    margin-bottom:
        0 !important;

}


th {

    background:
        var(--emerald) !important;

    color:
        white !important;

    text-align:
        center;

    white-space:
        nowrap;

    font-size:
        12px;

    padding:
        13px 11px !important;

}


td {

    text-align:
        center;

    vertical-align:
        middle;

    white-space:
        nowrap;

    font-size:
        13px;

    padding:
        11px !important;

}


tbody tr:nth-child(even) {

    background:
        #fbfaf5;

}


tbody tr:hover {

    background:
        #f5efdf !important;

}


.total-cost {

    color:
        var(--emerald);

    font-weight:
        700;

}


/* =========================================================
   MODAL
========================================================= */

.modal-content {

    border:
        1px solid
        rgba(217,164,65,.35);

    border-radius:
        15px;

    overflow:
        hidden;

}


.modal-header {

    background:
        linear-gradient(
            135deg,
            var(--emerald-dark),
            var(--emerald)
        );

    color:
        white;

    border:
        none;

}


.modal-title {

    font-family:
        Georgia,
        "Times New Roman",
        serif;

}


.modal-title i {

    color:
        var(--gold-light);

    margin-right:
        7px;

}


.modal-header
.btn-close {

    filter:
        invert(1);

}


.modal-body {

    background:
        var(--ivory);

}
/* =========================================================
   ADD HM CHARGE MODAL SCROLLBAR
========================================================= */

#addHMChargeModal .modal-body {
    max-height: 65vh;
    overflow-y: auto;
    overflow-x: hidden;
}

/* Chrome / Edge / Safari */
#addHMChargeModal .modal-body::-webkit-scrollbar {
    width: 8px;
}

#addHMChargeModal .modal-body::-webkit-scrollbar-track {
    background: var(--cream);
    border-radius: 10px;
}

#addHMChargeModal .modal-body::-webkit-scrollbar-thumb {
    background: var(--gold);
    border-radius: 10px;
}

#addHMChargeModal .modal-body::-webkit-scrollbar-thumb:hover {
    background: var(--emerald);
}

/* Firefox */
#addHMChargeModal .modal-body {
    scrollbar-width: thin;
    scrollbar-color: var(--gold) var(--cream);
}


/* =========================================================
   SECTIONS
========================================================= */

.section-title {

    color:
        var(--emerald);

    font-family:
        Georgia,
        "Times New Roman",
        serif;

    font-size:
        16px;

    font-weight:
        600;

    margin:
        5px 0 14px;

    padding-bottom:
        8px;

    border-bottom:
        1px solid
        var(--gold);

}


.section-title::before {

    content:
        "✦";

    color:
        var(--gold);

    margin-right:
        7px;

}


.info-box,
.calculation-box {

    background:
        #fffdf8;

    padding:
        17px;

    border-radius:
        10px;

    border:
        1px solid
        var(--border);

}


.form-label {

    font-size:
        12px;

    font-weight:
        700;

    color:
        var(--emerald);

}


.readonly {

    background:
        #eeeade !important;

}


.calculation-box
.form-control {

    background:
        #f1ecde !important;

    text-align:
        center;

    font-weight:
        700;

    color:
        var(--emerald);

}


</style>

</head>


<body>


<div class="main-container">


<div class="container-box">


<!-- =====================================================
     HEADER
===================================================== -->

<div class="page-header">


<h1 class="page-title">

<i class="bi bi-cash-stack"></i>

HM Charge

</h1>


<div>


<a
href="<?php echo htmlspecialchars($dashboardUrl, ENT_QUOTES, 'UTF-8'); ?>"
class="btn btn-secondary me-2">

<i class="bi bi-grid"></i>

Dashboard

</a>


<button
type="button"
class="add-button"
data-bs-toggle="modal"
data-bs-target="#addHMChargeModal">

<i class="bi bi-plus-circle"></i>

Add HM Charge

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
     TABLE
===================================================== -->

<div class="table-container">


<table
id="hmChargeTable"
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

<th>Rate</th>

<th>No. of Pieces</th>

<th>Cost</th>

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
    $row['item_name']
); ?>

</td>


<td>

₹<?= number_format(
    (float)$row['rate'],
    2
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['no_pcs']
); ?>

</td>


<td class="total-cost">

₹<?= number_format(
    (float)$row['cost'],
    2
); ?>

</td>


<td>


<a
href="edit_hm_charge.php?id=<?= $row['hm_charge_id']; ?>"
class="btn btn-success btn-sm"
title="Edit">

<i class="bi bi-pencil"></i>

</a>


<a
href="delete_hm_charge.php?id=<?= $row['hm_charge_id']; ?>"
class="btn btn-danger btn-sm"
title="Delete"

onclick="
return confirm(
'Are you sure you want to delete this HM charge?'
);
">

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
     ADD HM CHARGE MODAL
===================================================== -->

<div
class="modal fade"
id="addHMChargeModal"
tabindex="-1"
aria-hidden="true">


<div
class="modal-dialog modal-xl modal-dialog-scrollable">


<div class="modal-content">


<form
action="save_hm_charge.php"
method="POST">


<!-- HEADER -->

<div class="modal-header">


<h5 class="modal-title">

<i class="bi bi-cash-stack"></i>

Add HM Charge

</h5>


<button
type="button"
class="btn-close"
data-bs-dismiss="modal">

</button>


</div>


<!-- BODY -->

<div class="modal-body p-4">


<!-- =================================================
     ORDER INFORMATION
================================================= -->

<h6 class="section-title">

Order Information

</h6>


<div class="info-box mb-4">


<div class="row g-3">


<!-- ITEM -->

<div class="col-md-4">


<label class="form-label">

Item

</label>


<select
name="item_id"
id="item_id"
class="form-select"
required>


<option value="">

Select Item

</option>


<?php

foreach ($items as $item) {

?>


<option
value="<?= $item['item_id']; ?>">

Order #

<?= htmlspecialchars(
    $item['order_id']
); ?>

-

<?= htmlspecialchars(
    $item['item_name']
); ?>


</option>


<?php

}

?>


</select>


</div>


<!-- ORDER ID -->

<div class="col-md-4">


<label class="form-label">

Order ID

</label>


<input
type="text"
id="order_id"
class="form-control readonly"
readonly>


</div>


<!-- ITEM NAME -->

<div class="col-md-4">


<label class="form-label">

Item Name

</label>


<input
type="text"
id="item_name"
class="form-control readonly"
readonly>


</div>


<!-- CLIENT -->

<div class="col-md-4">


<label class="form-label">

Client Name

</label>


<input
type="text"
id="client_name"
class="form-control readonly"
readonly>


</div>


<!-- BRANCH -->

<div class="col-md-4">


<label class="form-label">

Branch

</label>


<input
type="text"
id="branch"
class="form-control readonly"
readonly>


</div>


<!-- ITEM CODE -->

<div class="col-md-4">


<label class="form-label">

Item Code

</label>


<input
type="text"
id="item_code"
class="form-control readonly"
readonly>


</div>


<!-- NO PCS -->

<div class="col-md-4">


<label class="form-label">

No. of Pieces

</label>


<input
type="number"
id="no_pcs"
class="form-control readonly"
readonly>


</div>


</div>


</div>


<!-- =================================================
     HM CHARGE
================================================= -->

<h6 class="section-title">

HM Charge Details

</h6>


<div class="info-box mb-4">


<div class="row g-3">


<div class="col-md-6">


<label class="form-label">

Rate

</label>


<input
type="number"
step="0.01"
min="0"
name="rate"
id="rate"
class="form-control"
placeholder="Enter rate"
required>


</div>


<div class="col-md-6">


<label class="form-label">

No. of Pieces

</label>


<input
type="number"
min="0"
name="no_pcs"
id="no_pcs_input"
class="form-control readonly"
readonly>


</div>


</div>


</div>


<!-- =================================================
     CALCULATION
================================================= -->

<h6 class="section-title">

Automatic Calculation

</h6>


<div class="calculation-box">


<div class="row g-3">


<div class="col-md-4">


<label class="form-label">

Rate

</label>


<input
type="text"
id="rate_display"
class="form-control readonly"
readonly
value="0.00">


</div>


<div class="col-md-4">


<label class="form-label">

No. of Pieces

</label>


<input
type="text"
id="pieces_display"
class="form-control readonly"
readonly
value="0">


</div>


<div class="col-md-4">


<label class="form-label">

Total HM Cost

</label>


<input
type="text"
id="cost"
class="form-control readonly"
readonly
value="0.00">


</div>


</div>


<div class="mt-3">

<small>

Cost = Rate × No. of Pieces

</small>

</div>


</div>


</div>


<!-- FOOTER -->

<div class="modal-footer">


<button
type="submit"
class="btn btn-success">

<i class="bi bi-check-circle"></i>

Save HM Charge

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



<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


<script>

/* =========================================================
   ITEMS
========================================================= */

const items =

<?= json_encode(
    $items,
    JSON_HEX_TAG |
    JSON_HEX_APOS |
    JSON_HEX_QUOT |
    JSON_HEX_AMP
); ?>;


/* =========================================================
   ITEM SELECTION
========================================================= */

document
.getElementById("item_id")
.addEventListener(
    "change",
    function () {


        const item =
            items.find(
                function (item) {

                    return String(
                        item.item_id
                    ) === String(
                        this.value
                    );

                }.bind(this)
            );


        if (!item) {

            clearFields();

            return;

        }


        document
        .getElementById(
            "order_id"
        )
        .value =
            item.order_id;


        document
        .getElementById(
            "item_name"
        )
        .value =
            item.item_name;


        document
        .getElementById(
            "client_name"
        )
        .value =
            item.client_name || "";


        document
        .getElementById(
            "branch"
        )
        .value =
            item.branch || "";


        document
        .getElementById(
            "item_code"
        )
        .value =
            item.item_code || "";


        document
        .getElementById(
            "no_pcs"
        )
        .value =
            item.no_pcs || 0;


        document
        .getElementById(
            "no_pcs_input"
        )
        .value =
            item.no_pcs || 0;


        document
        .getElementById(
            "pieces_display"
        )
        .value =
            item.no_pcs || 0;


        calculateHMCharge();

    }
);


/* =========================================================
   CALCULATE
========================================================= */

function calculateHMCharge()
{


    const rate =
        parseFloat(
            document
            .getElementById(
                "rate"
            )
            .value
        ) || 0;


    const noPcs =
        parseInt(
            document
            .getElementById(
                "no_pcs_input"
            )
            .value
        ) || 0;


    const cost =
        rate * noPcs;


    document
    .getElementById(
        "rate_display"
    )
    .value =
        rate.toFixed(2);


    document
    .getElementById(
        "pieces_display"
    )
    .value =
        noPcs;


    document
    .getElementById(
        "cost"
    )
    .value =
        cost.toFixed(2);

}


/* =========================================================
   RATE CHANGE
========================================================= */

document
.getElementById("rate")
.addEventListener(
    "input",
    calculateHMCharge
);


/* =========================================================
   CLEAR
========================================================= */

function clearFields()
{


    [
        "order_id",
        "item_name",
        "client_name",
        "branch",
        "item_code"
    ]
    .forEach(
        function (id) {

            document
            .getElementById(id)
            .value = "";

        }
    );


    document
    .getElementById(
        "no_pcs"
    )
    .value = 0;


    document
    .getElementById(
        "no_pcs_input"
    )
    .value = 0;


    document
    .getElementById(
        "rate"
    )
    .value = "";


    calculateHMCharge();

}


/* =========================================================
   SEARCH
========================================================= */

document
.getElementById("searchInput")
.addEventListener(
    "keyup",
    function () {


        const search =
            this.value.toLowerCase();


        document
        .querySelectorAll(
            "#hmChargeTable tbody tr"
        )
        .forEach(
            function (row) {


                row.style.display =

                    row.innerText
                    .toLowerCase()
                    .includes(search)

                    ? ""

                    : "none";

            }
        );

    }
);


/* =========================================================
   RESET MODAL
========================================================= */

document
.getElementById(
    "addHMChargeModal"
)
.addEventListener(
    "hidden.bs.modal",
    function () {


        document
        .getElementById(
            "item_id"
        )
        .value = "";


        clearFields();

    }
);

</script>


</body>

</html>