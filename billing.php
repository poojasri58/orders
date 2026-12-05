<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    header("Location: Login.php");
    exit;
}

include 'db.php';

$stoneTable = 'stone_charges';

/* =====================================================
   FETCH SAVED BILLING
===================================================== */

$sql = "
    SELECT
        b.order_id,
        b.rate_fix,
        b.rate_without_tax,
        b.gwt,
        b.stone_wt,
        b.net_weight,
        b.pure,
        b.gold_value,
        b.mc,
        b.total_stone_charge,
        b.total_hm_charge,
        b.taxable_value,
        b.gst,
        b.net_amount,
        o.client_name,
        o.branch,
        o.item_code
    FROM billing b
    LEFT JOIN orders o ON b.order_id = o.order_id
    ORDER BY b.order_id DESC
";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Billing Query Error: " . mysqli_error($conn));
}


/* =====================================================
   FETCH ORDERS
===================================================== */

$orderSql = "
    SELECT
        order_id,
        client_name,
        branch,
        item_code,
        quantity
    FROM orders
    ORDER BY order_id DESC
";

$orderResult = mysqli_query($conn, $orderSql);

if (!$orderResult) {
    die("Order Query Error: " . mysqli_error($conn));
}

$orders = [];

while ($order = mysqli_fetch_assoc($orderResult)) {
    $orders[] = $order;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>BVR Brothers - Billing</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<link rel="stylesheet"
      href="jewelry-theme.css">

<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<style>

/* =====================================================
   MAIN
===================================================== */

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


/* =====================================================
   HEADER
===================================================== */

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    padding-bottom: 20px;
    border-bottom: 1px solid #ded8ca;
}

.page-title {
    margin: 0;
    color: #063c32;
    font-family: Georgia, "Times New Roman", serif;
    font-size: 30px;
    font-weight: 600;
}

.page-title i {
    color: #d9a441;
    margin-right: 8px;
}


/* =====================================================
   ADD BUTTON
===================================================== */

.add-button {
    background: linear-gradient(
        135deg,
        #e8c978,
        #d9a441
    );

    color: #022b24;

    border: 1px solid #c8932f;

    padding: 11px 20px;

    border-radius: 8px;

    font-size: 14px;

    font-weight: 700;

    box-shadow:
        0 5px 14px rgba(217,164,65,.22);
}

.add-button:hover {
    background: #063c32;
    color: #fff;
    border-color: #063c32;
}


/* =====================================================
   SEARCH
===================================================== */

.search-box {
    margin-bottom: 22px;
    max-width: 520px;
    position: relative;
}

.search-box .form-control {
    height: 44px;
    padding-left: 40px;
    border: 1px solid #ded8ca;
    border-radius: 9px;
}

.search-box i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #d9a441;
    z-index: 2;
}


/* =====================================================
   TABLE
===================================================== */

.table-container {
    overflow-x: auto;
    border: 1px solid #ded8ca;
    border-radius: 12px;
}

table {
    width: 100%;
    min-width: 1900px;
    margin: 0 !important;
}

th {
    background: #063c32 !important;
    color: #fffaf0 !important;
    text-align: center;
    white-space: nowrap;
    font-size: 12px;
    padding: 13px 10px !important;
}

td {
    text-align: center;
    vertical-align: middle;
    white-space: nowrap;
    font-size: 12px;
    padding: 10px !important;
}

tbody tr:nth-child(even) {
    background: #fcfaf5;
}

tbody tr:hover {
    background: #f7efd9 !important;
}

.amount {
    font-weight: 800;
    color: #063c32;
}


/* =====================================================
   MODAL
===================================================== */

.modal-content {
    border: 1px solid rgba(217,164,65,.35);
    border-radius: 15px;
    overflow: hidden;
}

.modal-header {
    background: linear-gradient(
        135deg,
        #022b24,
        #063c32
    );

    color: #fffdf7;
    border: none;
}

.modal-title {
    font-family: Georgia, "Times New Roman", serif;
}

.modal-title i {
    color: #e8c978;
    margin-right: 7px;
}

.modal-header .btn-close {
    filter: invert(1);
}


/* =====================================================
   MODAL SCROLLBAR
===================================================== */

.modal-body {
    background: #f8f4ea;
}

#generateBillingModal .modal-body {

    max-height: 70vh;

    overflow-y: auto;

    overflow-x: hidden;
}

#generateBillingModal .modal-body::-webkit-scrollbar {
    width: 8px;
}

#generateBillingModal .modal-body::-webkit-scrollbar-track {
    background: #eee6d3;
    border-radius: 10px;
}

#generateBillingModal .modal-body::-webkit-scrollbar-thumb {
    background: #d9a441;
    border-radius: 10px;
}

#generateBillingModal .modal-body::-webkit-scrollbar-thumb:hover {
    background: #063c32;
}


/* =====================================================
   SECTION TITLE
===================================================== */

.section-title {

    color: #063c32;

    font-family: Georgia,
                 "Times New Roman",
                 serif;

    font-size: 16px;

    font-weight: 600;

    margin: 4px 0 14px;

    padding-bottom: 8px;

    border-bottom: 1px solid #d9a441;
}

.section-title::before {

    content: "✦";

    color: #d9a441;

    margin-right: 7px;
}


/* =====================================================
   BOXES
===================================================== */

.info-box,
.calculation-box {

    background: #fffdf8;

    padding: 17px;

    border-radius: 10px;

    border: 1px solid #ded8ca;
}


/* =====================================================
   FORM
===================================================== */

.form-label {

    font-size: 12px;

    font-weight: 700;

    color: #063c32;
}

.form-control,
.form-select {

    border-radius: 7px;
}

.readonly {

    background: #eeeade !important;
}


/* =====================================================
   CALCULATION BOX
===================================================== */

.calculation-box .form-control {

    background: #f1ecde;

    text-align: center;

    font-weight: 700;

    color: #063c32;
}


/* =====================================================
   SAVE BUTTON
===================================================== */

.btn-save {

    background: #063c32;

    color: #fff;

    border: 1px solid #063c32;
}

.btn-save:hover {

    background: #d9a441;

    border-color: #d9a441;

    color: #022b24;
}


/* =====================================================
   FORMULA
===================================================== */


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

<i class="bi bi-receipt"></i>

Billing

</h1>


<div>

<a href="dashboard.php"
   class="btn btn-secondary me-2">

<i class="bi bi-grid"></i>

Dashboard

</a>


<button type="button"
        class="btn btn-success me-2"
        onclick="downloadBillingCSV()">
    <i class="bi bi-file-earmark-spreadsheet"></i>
    Download CSV
</button>

<button class="add-button"
        data-bs-toggle="modal"
        data-bs-target="#generateBillingModal">

<i class="bi bi-plus-circle"></i>

Generate Billing

</button>

</div>

</div>


<!-- =====================================================
     SEARCH
===================================================== -->

<div class="search-box">

<i class="bi bi-search"></i>

<input type="text"
       id="searchInput"
       class="form-control"
       placeholder="Search order, client, branch or item code...">

</div>


<!-- =====================================================
     BILLING TABLE
===================================================== -->

<div class="table-container">

<table id="billingTable"
       class="table table-bordered table-hover">

<thead>

<tr>

<th>S.No</th>

<th>Order ID</th>

<th>Client Name</th>

<th>Branch</th>

<th>Item Code</th>

<th>Rate Fix</th>

<th>Rate Without Tax</th>

<th>GWT</th>

<th>Stone Wt</th>

<th>Net Wt</th>

<th>Pure</th>

<th>Gold Value</th>

<th>MC</th>

<th>Total Stone Charge</th>

<th>Total HM Charge</th>

<th>Taxable Value</th>

<th>GST</th>

<th>Net Amount</th>

<th>Action</th>

</tr>

</thead>


<tbody>

<?php

$count = 1;

while ($row = mysqli_fetch_assoc($result)) {

?>

<tr>

<td>
<?= $count++; ?>
</td>


<td>
<?= htmlspecialchars($row['order_id']); ?>
</td>


<td>
<?= htmlspecialchars($row['client_name'] ?? ''); ?>
</td>


<td>
<?= htmlspecialchars($row['branch'] ?? ''); ?>
</td>


<td>
<?= htmlspecialchars($row['item_code'] ?? ''); ?>
</td>


<td>
₹ <?= number_format((float)$row['rate_fix'], 2); ?>
</td>


<td>
₹ <?= number_format((float)$row['rate_without_tax'], 2); ?>
</td>


<td>
<?= number_format((float)$row['gwt'], 3); ?>
</td>


<td>
<?= number_format((float)$row['stone_wt'], 3); ?>
</td>


<td>
<?= number_format((float)$row['net_weight'], 3); ?>
</td>


<td>
<?= number_format((float)$row['pure'], 5); ?>
</td>


<td>
₹ <?= number_format((float)$row['gold_value'], 2); ?>
</td>


<td>
₹ <?= number_format((float)$row['mc'], 2); ?>
</td>


<td>
₹ <?= number_format((float)$row['total_stone_charge'], 2); ?>
</td>


<td>
₹ <?= number_format((float)$row['total_hm_charge'], 2); ?>
</td>


<td>
₹ <?= number_format((float)$row['taxable_value'], 2); ?>
</td>


<td>
₹ <?= number_format((float)$row['gst'], 2); ?>
</td>


<td class="amount">
₹ <?= number_format((float)$row['net_amount'], 2); ?>
</td>


<td>

<a href="delete_billing.php?id=<?= (int)$row['order_id']; ?>"
   class="btn btn-danger btn-sm"
   title="Delete"
   onclick="return confirm('Are you sure you want to delete this billing?');">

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
     GENERATE BILLING MODAL
===================================================== -->

<div class="modal fade"
     id="generateBillingModal"
     tabindex="-1"
     aria-hidden="true">


<div class="modal-dialog modal-xl modal-dialog-scrollable">

<div class="modal-content">


<form action="save_billing.php"
      method="POST"
      id="billingForm">


<!-- =====================================================
     MODAL HEADER
===================================================== -->

<div class="modal-header">

<h5 class="modal-title">

<i class="bi bi-receipt"></i>

Generate Billing

</h5>


<button type="button"
        class="btn-close"
        data-bs-dismiss="modal">

</button>

</div>


<!-- =====================================================
     MODAL BODY
===================================================== -->

<div class="modal-body p-4">


<!-- ORDER INFORMATION -->

<h6 class="section-title">

Order Information

</h6>


<div class="info-box mb-4">

<div class="row g-3">


<div class="col-md-4">

<label class="form-label">

Order ID

</label>


<select name="order_id"
        id="order_id"
        class="form-select"
        required>

<option value="">

Select Order

</option>


<?php foreach ($orders as $order) { ?>

<option value="<?= (int)$order['order_id']; ?>">

Order #<?= htmlspecialchars($order['order_id']); ?>

-

<?= htmlspecialchars($order['client_name']); ?>

</option>

<?php } ?>

</select>

</div>


<div class="col-md-4">

<label class="form-label">

Client Name

</label>


<input type="text"
       id="client_name"
       class="form-control readonly"
       readonly>

</div>


<div class="col-md-4">

<label class="form-label">

Branch

</label>


<input type="text"
       id="branch"
       class="form-control readonly"
       readonly>

</div>


<div class="col-md-4">

<label class="form-label">

Item Code

</label>


<input type="text"
       id="item_code"
       class="form-control readonly"
       readonly>

</div>


<div class="col-md-4">

<label class="form-label">

Quantity

</label>


<input type="text"
       id="quantity"
       class="form-control readonly"
       readonly>

</div>


</div>

</div>


<!-- BILLING INPUT -->

<h6 class="section-title">

Billing Input

</h6>


<div class="info-box mb-4">


<div class="row g-3">


<div class="col-md-4">

<label class="form-label">

Rate Fix

</label>


<input type="number"
       name="rate_fix"
       id="rate_fix"
       class="form-control"
       step="0.01"
       min="0"
       required>

</div>


<div class="col-md-4">

<label class="form-label">

Rate Without Tax

</label>


<input type="text"
       id="rate_without_tax"
       class="form-control readonly"
       readonly>

</div>


</div>

</div>


<!-- AUTOMATIC CALCULATION -->

<h6 class="section-title">

Automatic Calculation

</h6>


<div class="calculation-box">


<div class="row g-3">


<div class="col-md-3">

<label class="form-label">

GWT

</label>


<input type="text"
       name="gwt"
       id="gwt"
       class="form-control"
       readonly>

</div>


<div class="col-md-3">

<label class="form-label">

Stone Wt

</label>


<input type="text"
       name="stone_wt"
       id="stone_wt"
       class="form-control"
       readonly>

</div>


<div class="col-md-3">

<label class="form-label">

Net Wt

</label>


<input type="text"
       name="net_weight"
       id="net_weight"
       class="form-control"
       readonly>

</div>


<div class="col-md-3">

<label class="form-label">

Pure

</label>


<input type="text"
       name="pure"
       id="pure"
       class="form-control"
       readonly>

</div>


<div class="col-md-3">

<label class="form-label">

Gold Value

</label>


<input type="text"
       name="gold_value"
       id="gold_value"
       class="form-control"
       readonly>

</div>


<div class="col-md-3">

<label class="form-label">

MC

</label>


<input type="text"
       name="mc"
       id="mc"
       class="form-control"
       readonly>

</div>


<div class="col-md-3">

<label class="form-label">

Total Stone Charge

</label>


<input type="text"
       name="total_stone_charge"
       id="total_stone_charge"
       class="form-control"
       readonly>

</div>


<div class="col-md-3">

<label class="form-label">

Total HM Charge

</label>


<input type="text"
       name="total_hm_charge"
       id="total_hm_charge"
       class="form-control"
       readonly>

</div>


<div class="col-md-4">

<label class="form-label">

Taxable Value

</label>


<input type="text"
       name="taxable_value"
       id="taxable_value"
       class="form-control"
       readonly>

</div>


<div class="col-md-4">

<label class="form-label">

GST

</label>


<input type="text"
       name="gst"
       id="gst"
       class="form-control"
       readonly>

</div>


<div class="col-md-4">

<label class="form-label">

Net Amount

</label>


<input type="text"
       name="net_amount"
       id="net_amount"
       class="form-control"
       readonly>

</div>


</div>

</div>



</div>


<!-- FOOTER -->

<div class="modal-footer">


<button type="submit"
        class="btn btn-save">

<i class="bi bi-check-circle"></i>

Save Billing

</button>


<button type="button"
        class="btn btn-secondary"
        data-bs-dismiss="modal">

Cancel

</button>


</div>


</form>

</div>

</div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


<script>

/* =====================================================
   ORDERS
===================================================== */

const orders = <?= json_encode($orders); ?>;


/* =====================================================
   BILLING DATA
===================================================== */

let billingData = {

    gwt: 0,

    stone_wt: 0,

    net_weight: 0,

    pure: 0,

    total_stone_charge: 0,

    total_hm_charge: 0

};


/* =====================================================
   SET VALUE
===================================================== */

function setValue(id, value)
{
    document.getElementById(id).value = value;
}


/* =====================================================
   CALCULATE BILLING
===================================================== */

function calculateBilling()
{

    const rateFix =
        parseFloat(
            document.getElementById(
                "rate_fix"
            ).value
        ) || 0;


    const rateWithoutTax =
        rateFix / 103;


    const gwt =
        billingData.gwt;


    const stoneWt =
        billingData.stone_wt;


    const netWeight =
        billingData.net_weight;


    const pure =
        billingData.pure;


    const goldValue =
        (netWeight * 0.92)
        *
        rateWithoutTax;


    const mc =
        (
            pure
            -
            (netWeight * 0.92)
        )
        *
        rateWithoutTax;


    const stoneCharge =
        billingData.total_stone_charge;


    const hmCharge =
        billingData.total_hm_charge;


    const taxableValue =

        goldValue
        +
        mc
        +
        stoneCharge
        +
        hmCharge;


    const gst =
        taxableValue * 0.03;


    const netAmount =
        taxableValue + gst;


    setValue(
        "rate_without_tax",
        rateWithoutTax.toFixed(2)
    );


    setValue(
        "gold_value",
        goldValue.toFixed(2)
    );


    setValue(
        "mc",
        mc.toFixed(2)
    );


    setValue(
        "taxable_value",
        taxableValue.toFixed(2)
    );


    setValue(
        "gst",
        gst.toFixed(2)
    );


    setValue(
        "net_amount",
        netAmount.toFixed(2)
    );
}


/* =====================================================
   LOAD BILLING DATA
===================================================== */

function loadBillingData(orderId)
{

    if (!orderId) {

        billingData = {

            gwt: 0,

            stone_wt: 0,

            net_weight: 0,

            pure: 0,

            total_stone_charge: 0,

            total_hm_charge: 0

        };


        setValue("client_name", "");
        setValue("branch", "");
        setValue("item_code", "");
        setValue("quantity", "");

        setValue("gwt", "");
        setValue("stone_wt", "");
        setValue("net_weight", "");
        setValue("pure", "");

        setValue("total_stone_charge", "");
        setValue("total_hm_charge", "");

        calculateBilling();

        return;
    }


    const order = orders.find(

        item =>
            String(item.order_id)
            ===
            String(orderId)

    );


    if (order) {

        setValue(
            "client_name",
            order.client_name || ""
        );


        setValue(
            "branch",
            order.branch || ""
        );


        setValue(
            "item_code",
            order.item_code || ""
        );


        setValue(
            "quantity",
            order.quantity || ""
        );
    }


    fetch(
        "get_billing_data.php?order_id="
        +
        encodeURIComponent(orderId)
    )

    .then(
        response =>
            response.json()
    )

    .then(
        data => {

            if (!data.success) {

                alert(
                    data.message
                    ||
                    "Unable to load billing data."
                );

                return;
            }


            billingData = data;


            setValue(
                "gwt",
                Number(data.gwt)
                .toFixed(3)
            );


            setValue(
                "stone_wt",
                Number(data.stone_wt)
                .toFixed(3)
            );


            setValue(
                "net_weight",
                Number(data.net_weight)
                .toFixed(3)
            );


            setValue(
                "pure",
                Number(data.pure)
                .toFixed(5)
            );


            setValue(
                "total_stone_charge",
                Number(
                    data.total_stone_charge
                ).toFixed(2)
            );


            setValue(
                "total_hm_charge",
                Number(
                    data.total_hm_charge
                ).toFixed(2)
            );


            calculateBilling();

        }
    )

    .catch(
        error => {

            console.error(error);

            alert(
                "Error loading billing data."
            );

        }
    );
}


/* =====================================================
   ORDER CHANGE
===================================================== */

document
.getElementById("order_id")
.addEventListener(
    "change",
    function()
    {
        loadBillingData(
            this.value
        );
    }
);


/* =====================================================
   RATE CHANGE
===================================================== */

document
.getElementById("rate_fix")
.addEventListener(
    "input",
    calculateBilling
);


/* =====================================================
   SEARCH
===================================================== */

document
.getElementById("searchInput")
.addEventListener(
    "input",
    function()
    {

        const value =
            this.value.toLowerCase();


        document
        .querySelectorAll(
            "#billingTable tbody tr"
        )
        .forEach(
            function(row)
            {

                row.style.display =

                    row.innerText
                    .toLowerCase()
                    .includes(value)

                    ?

                    ""

                    :

                    "none";

            }
        );

    }
);


/* =====================================================
   RESET MODAL
===================================================== */

document
.getElementById(
    "generateBillingModal"
)
.addEventListener(
    "hidden.bs.modal",
    function()
    {

        document
        .getElementById(
            "billingForm"
        )
        .reset();


        billingData = {

            gwt: 0,

            stone_wt: 0,

            net_weight: 0,

            pure: 0,

            total_stone_charge: 0,

            total_hm_charge: 0

        };


        [

            "client_name",

            "branch",

            "item_code",

            "quantity",

            "rate_without_tax",

            "gwt",

            "stone_wt",

            "net_weight",

            "pure",

            "gold_value",

            "mc",

            "total_stone_charge",

            "total_hm_charge",

            "taxable_value",

            "gst",

            "net_amount"

        ]

        .forEach(

            function(id)
            {

                setValue(
                    id,
                    ""
                );

            }

        );

    }
);

function downloadBillingCSV() {
    const table = document.getElementById("billingTable");

    if (!table) {
        alert("Billing table not found!");
        return;
    }

    const rows = [];

    // Get column headings, excluding S.No and Action
    const headers = Array.from(table.querySelectorAll("thead th"))
        .slice(1, -1)
        .map(th => th.innerText.trim());

    rows.push(headers);

    // Export only visible billing records
    const tableRows = table.querySelectorAll("tbody tr");

    tableRows.forEach(row => {
        if (row.style.display === "none") {
            return;
        }

        const cells = Array.from(row.querySelectorAll("td"))
            .slice(1, -1)
            .map(td => td.innerText.trim());

        rows.push(cells);
    });

    if (rows.length === 1) {
        alert("No billing records to download!");
        return;
    }

    // Convert data into CSV format
    const csv = rows.map(row =>
        row.map(value =>
            '"' + String(value).replace(/"/g, '""') + '"'
        ).join(",")
    ).join("\r\n");

    // BOM helps Excel display text correctly
    const blob = new Blob(
        ["\uFEFF" + csv],
        { type: "text/csv;charset=utf-8;" }
    );

    const url = URL.createObjectURL(blob);
    const link = document.createElement("a");

    link.href = url;
    link.download = "Billing_Report.csv";

    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    URL.revokeObjectURL(url);
}


</script>

<script>
window.addEventListener("pageshow", function (event) {
    if (event.persisted) {
        window.location.reload();
    }
});
</script>

</body>

</html>