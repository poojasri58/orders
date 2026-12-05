<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';


/* =====================================================
   FETCH SAVED PROFIT & LOSS
===================================================== */

$sql = "
    SELECT
        p.order_id,
        p.item_name,
        p.gold_weight,
        p.worker_wastage,
        p.hm,
        p.remaining_gold,
        p.estimated_profit1,
        p.estimated_profit2,
        p.additional_loss,
        p.loss_occured,
        p.current_profit,
        p.gold_rate,
        p.profit_before_tax,
        p.tax,
        p.profit_after_tax,
        p.profit_in_gold,
        o.client_name,
        o.branch,
        o.item_code
    FROM profit_loss p
    LEFT JOIN orders o
        ON p.order_id = o.order_id
    ORDER BY p.order_id DESC
";


$result = mysqli_query($conn, $sql);


if (!$result) {

    die(
        "Profit & Loss Query Error: "
        . mysqli_error($conn)
    );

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


$orders = [];


while (
    $order = mysqli_fetch_assoc(
        $orderResult
    )
) {

    $orders[] = $order;

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>
BVR Brothers - Profit & Loss
</title>


<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
>


<link
    rel="stylesheet"
    href="jewelry-theme.css"
>


<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
>


<style>

/* =====================================================
   MAIN
===================================================== */

.main-container
{
    padding: 34px;
    min-height: 100vh;
}


.container-box
{
    background: rgba(255,255,255,.96);

    padding: 28px;

    border-radius: 18px;

    border:
        1px solid
        rgba(217,164,65,.25);

    box-shadow:
        0 14px 40px
        rgba(2,43,36,.10);
}


/* =====================================================
   HEADER
===================================================== */

.page-header
{
    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 25px;

    padding-bottom: 20px;

    border-bottom:
        1px solid #ded8ca;
}


.page-title
{
    margin: 0;

    color: #063c32;

    font-family:
        Georgia,
        "Times New Roman",
        serif;

    font-size: 30px;

    font-weight: 600;
}


.page-title i
{
    color: #d9a441;

    margin-right: 8px;
}


/* =====================================================
   ADD BUTTON
===================================================== */

.add-button
{
    background:
        linear-gradient(
            135deg,
            #e8c978,
            #d9a441
        );

    color: #022b24;

    border:
        1px solid #c8932f;

    padding: 11px 20px;

    border-radius: 8px;

    font-size: 14px;

    font-weight: 700;
}


.add-button:hover
{
    background: #063c32;

    color: white;

    border-color: #063c32;
}


/* =====================================================
   SEARCH
===================================================== */

.search-box
{
    margin-bottom: 22px;

    max-width: 520px;

    position: relative;
}


.search-box .form-control
{
    height: 44px;

    padding-left: 40px;

    border:
        1px solid #ded8ca;

    border-radius: 9px;
}


.search-box i
{
    position: absolute;

    left: 14px;

    top: 50%;

    transform:
        translateY(-50%);

    color: #d9a441;

    z-index: 2;
}


/* =====================================================
   TABLE
===================================================== */

.table-container
{
    overflow-x: auto;

    border:
        1px solid #ded8ca;

    border-radius: 12px;
}


table
{
    width: 100%;

    min-width: 2200px;

    margin: 0 !important;
}


th
{
    background: #063c32 !important;

    color: #fffaf0 !important;

    text-align: center;

    white-space: nowrap;

    font-size: 12px;

    padding:
        13px 10px !important;
}


td
{
    text-align: center;

    vertical-align: middle;

    white-space: nowrap;

    font-size: 12px;

    padding:
        10px !important;
}


tbody tr:nth-child(even)
{
    background: #fcfaf5;
}


tbody tr:hover
{
    background:
        #f7efd9 !important;
}


.profit
{
    color: #063c32;

    font-weight: 800;
}


.loss
{
    color: #b02a37;

    font-weight: 800;
}


/* =====================================================
   MODAL
===================================================== */

.modal-content
{
    border:
        1px solid
        rgba(217,164,65,.35);

    border-radius: 15px;

    overflow: hidden;
}


.modal-header
{
    background:
        linear-gradient(
            135deg,
            #022b24,
            #063c32
        );

    color: #fffdf7;

    border: none;
}


.modal-title
{
    font-family:
        Georgia,
        "Times New Roman",
        serif;
}


.modal-title i
{
    color: #e8c978;

    margin-right: 7px;
}


.modal-header .btn-close
{
    filter: invert(1);
}


.modal-body
{
    background: #f8f4ea;
}


/* =====================================================
   MODAL SCROLLBAR
===================================================== */

#addProfitLossModal .modal-body
{
    max-height: 70vh;

    overflow-y: auto;

    overflow-x: hidden;
}


#addProfitLossModal
.modal-body::-webkit-scrollbar
{
    width: 8px;
}


#addProfitLossModal
.modal-body::-webkit-scrollbar-track
{
    background: #eee6d3;

    border-radius: 10px;
}


#addProfitLossModal
.modal-body::-webkit-scrollbar-thumb
{
    background: #d9a441;

    border-radius: 10px;
}


#addProfitLossModal
.modal-body::-webkit-scrollbar-thumb:hover
{
    background: #063c32;
}


/* =====================================================
   SECTION TITLE
===================================================== */

.section-title
{
    color: #063c32;

    font-family:
        Georgia,
        "Times New Roman",
        serif;

    font-size: 16px;

    font-weight: 600;

    margin:
        4px 0 14px;

    padding-bottom: 8px;

    border-bottom:
        1px solid #d9a441;
}


.section-title::before
{
    content: "✦";

    color: #d9a441;

    margin-right: 7px;
}


/* =====================================================
   BOXES
===================================================== */

.info-box,
.calculation-box
{
    background: #fffdf8;

    padding: 17px;

    border-radius: 10px;

    border:
        1px solid #ded8ca;
}


/* =====================================================
   FORM
===================================================== */

.form-label
{
    font-size: 12px;

    font-weight: 700;

    color: #063c32;
}


.form-control,
.form-select
{
    border-radius: 7px;
}


.readonly
{
    background:
        #eeeade !important;
}


/* =====================================================
   CALCULATION
===================================================== */

.calculation-box
.form-control
{
    background: #f1ecde;

    text-align: center;

    font-weight: 700;

    color: #063c32;
}


/* =====================================================
   CHECKBOX
===================================================== */

.return-check
{
    display: flex;

    align-items: center;

    gap: 8px;

    padding-top: 30px;
}


.return-check input
{
    width: 18px;

    height: 18px;
}


/* =====================================================
   SAVE
===================================================== */

.btn-save
{
    background: #063c32;

    color: white;

    border:
        1px solid #063c32;
}


.btn-save:hover
{
    background: #d9a441;

    border-color: #d9a441;

    color: #022b24;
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

<i class="bi bi-graph-up-arrow"></i>

Profit & Loss

</h1>


<div>

<a
    href="dashboard.php"
    class="btn btn-secondary me-2"
>

<i class="bi bi-grid"></i>

Dashboard

</a>


<button
    class="add-button"
    data-bs-toggle="modal"
    data-bs-target="#addProfitLossModal"
>

<i class="bi bi-plus-circle"></i>

Add Profit & Loss

</button>

</div>

</div>


<!-- =====================================================
     SEARCH
===================================================== -->

<div class="search-box">

<i class="bi bi-search"></i>

<input
    type="text"
    id="searchInput"
    class="form-control"
    placeholder="Search order, client, branch or item..."
>

</div>


<!-- =====================================================
     TABLE
===================================================== -->

<div class="table-container">

<table
    id="profitLossTable"
    class="table table-bordered table-hover"
>

<thead>

<tr>

<th>S.No</th>

<th>Order ID</th>

<th>Client Name</th>

<th>Branch</th>

<th>Item Code</th>

<th>Item</th>

<th>Gold Wt</th>

<th>Worker Wastage</th>

<th>HM</th>

<th>Remaining Gold</th>

<th>Estimated Profit 1</th>

<th>Estimated Profit 2</th>

<th>Additional Loss</th>

<th>Loss Occured</th>

<th>Current Profit</th>

<th>Gold Rate</th>

<th>Profit Before Tax</th>

<th>Tax</th>

<th>Profit After Tax</th>

<th>Profit in Gold</th>

<th>Action</th>

</tr>

</thead>


<tbody>

<?php

$count = 1;

while (
    $row = mysqli_fetch_assoc($result)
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
    $row['item_name']
); ?>
</td>


<td>
<?= number_format(
    (float)$row['gold_weight'],
    5
); ?>
</td>


<td>
<?= number_format(
    (float)$row['worker_wastage'],
    5
); ?>
</td>


<td>
<?= number_format(
    (float)$row['hm'],
    5
); ?>
</td>


<td>
<?= number_format(
    (float)$row['remaining_gold'],
    5
); ?>
</td>


<td>
<?= number_format(
    (float)$row['estimated_profit1'],
    5
); ?>
</td>


<td>
<?= number_format(
    (float)$row['estimated_profit2'],
    5
); ?>
</td>


<td>
<?= number_format(
    (float)$row['additional_loss'],
    5
); ?>
</td>


<td class="loss">
<?= number_format(
    (float)$row['loss_occured'],
    5
); ?>
</td>


<td class="profit">
<?= number_format(
    (float)$row['current_profit'],
    5
); ?>
</td>


<td>
₹ <?= number_format(
    (float)$row['gold_rate'],
    2
); ?>
</td>


<td>
₹ <?= number_format(
    (float)$row['profit_before_tax'],
    2
); ?>
</td>


<td>
₹ <?= number_format(
    (float)$row['tax'],
    2
); ?>
</td>


<td class="profit">
₹ <?= number_format(
    (float)$row['profit_after_tax'],
    2
); ?>
</td>


<td class="profit">
<?= number_format(
    (float)$row['profit_in_gold'],
    5
); ?>
</td>


<td>

<a
    href="delete_profit_loss.php?id=<?= (int)$row['order_id']; ?>"
    class="btn btn-danger btn-sm"
    onclick="return confirm('Are you sure you want to delete this Profit & Loss record?');"
>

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
     ADD PROFIT & LOSS MODAL
===================================================== -->

<div
    class="modal fade"
    id="addProfitLossModal"
    tabindex="-1"
    aria-hidden="true"
>


<div
    class="modal-dialog modal-xl modal-dialog-scrollable"
>


<div class="modal-content">


<form
    action="save_profit_loss.php"
    method="POST"
    id="profitLossForm"
>


<!-- HEADER -->

<div class="modal-header">

<h5 class="modal-title">

<i class="bi bi-graph-up-arrow"></i>

Add Profit & Loss

</h5>


<button
    type="button"
    class="btn-close"
    data-bs-dismiss="modal"
></button>

</div>


<!-- BODY -->

<div class="modal-body p-4">


<!-- =====================================================
     ORDER INFORMATION
===================================================== -->

<h6 class="section-title">

Order Information

</h6>


<div class="info-box mb-4">

<div class="row g-3">


<div class="col-md-4">

<label class="form-label">

Order ID

</label>


<select
    name="order_id"
    id="order_id"
    class="form-select"
    required
>

<option value="">

Select Order

</option>


<?php foreach ($orders as $order) { ?>

<option
    value="<?= (int)$order['order_id']; ?>"
>

Order #<?= htmlspecialchars(
    $order['order_id']
); ?>

 -
<?= htmlspecialchars(
    $order['client_name']
); ?>

</option>

<?php } ?>

</select>

</div>


<div class="col-md-4">

<label class="form-label">

Client Name

</label>


<input
    type="text"
    id="client_name"
    class="form-control readonly"
    readonly
>

</div>


<div class="col-md-4">

<label class="form-label">

Branch

</label>


<input
    type="text"
    id="branch"
    class="form-control readonly"
    readonly
>

</div>


<div class="col-md-4">

<label class="form-label">

Item Code

</label>


<input
    type="text"
    id="item_code"
    class="form-control readonly"
    readonly
>

</div>


<div class="col-md-4">

<label class="form-label">

Item

</label>


<input
    type="text"
    name="item_name"
    id="item_name"
    class="form-control readonly"
    readonly
>

</div>


</div>

</div>


<!-- =====================================================
     PROFIT & LOSS INPUT
===================================================== -->

<h6 class="section-title">

Profit & Loss Input

</h6>


<div class="info-box mb-4">

<div class="row g-3">


<div class="col-md-4">

<label class="form-label">

Gold Weight

</label>


<input
    type="number"
    name="gold_weight"
    id="gold_weight"
    class="form-control"
    step="0.00001"
    min="0"
    required
>

</div>


<div class="col-md-4">

<label class="form-label">

HM

</label>


<input
    type="number"
    name="hm"
    id="hm"
    class="form-control"
    step="0.00001"
    min="0"
    required
>

</div>


<div class="col-md-4">

<label class="form-label">

Gold Rate

</label>


<input
    type="number"
    name="gold_rate"
    id="gold_rate"
    class="form-control"
    step="0.01"
    min="0"
    required
>

</div>


<div class="col-md-6">

<div class="return-check">

<input
    type="checkbox"
    name="returned_after_3_months"
    id="returned_after_3_months"
    value="1"
>

<label
    class="form-label mb-0"
    for="returned_after_3_months"
>

Gold returned after 3 months

</label>

</div>

</div>


</div>

</div>


<!-- =====================================================
     AUTOMATIC CALCULATION
===================================================== -->

<h6 class="section-title">

Automatic Calculation

</h6>


<div class="calculation-box">


<div class="row g-3">


<div class="col-md-3">

<label class="form-label">

Worker Wastage

</label>


<input
    type="text"
    name="worker_wastage"
    id="worker_wastage"
    class="form-control"
    readonly
>

</div>


<div class="col-md-3">

<label class="form-label">

Remaining Gold

</label>


<input
    type="text"
    name="remaining_gold"
    id="remaining_gold"
    class="form-control"
    readonly
>

</div>


<div class="col-md-3">

<label class="form-label">

Estimated Profit 1

</label>


<input
    type="text"
    name="estimated_profit1"
    id="estimated_profit1"
    class="form-control"
    readonly
>

</div>


<div class="col-md-3">

<label class="form-label">

Estimated Profit 2

</label>


<input
    type="text"
    name="estimated_profit2"
    id="estimated_profit2"
    class="form-control"
    readonly
>

</div>


<div class="col-md-3">

<label class="form-label">

Additional Loss

</label>


<input
    type="text"
    name="additional_loss"
    id="additional_loss"
    class="form-control"
    readonly
>

</div>


<div class="col-md-3">

<label class="form-label">

Loss Occured

</label>


<input
    type="text"
    name="loss_occured"
    id="loss_occured"
    class="form-control"
    readonly
>

</div>


<div class="col-md-3">

<label class="form-label">

Current Profit

</label>


<input
    type="text"
    name="current_profit"
    id="current_profit"
    class="form-control"
    readonly
>

</div>


<div class="col-md-3">

<label class="form-label">

Profit Before Tax

</label>


<input
    type="text"
    name="profit_before_tax"
    id="profit_before_tax"
    class="form-control"
    readonly
>

</div>


<div class="col-md-3">

<label class="form-label">

Tax

</label>


<input
    type="text"
    name="tax"
    id="tax"
    class="form-control"
    readonly
>

</div>


<div class="col-md-3">

<label class="form-label">

Profit After Tax

</label>


<input
    type="text"
    name="profit_after_tax"
    id="profit_after_tax"
    class="form-control"
    readonly
>

</div>


<div class="col-md-3">

<label class="form-label">

Profit in Gold

</label>


<input
    type="text"
    name="profit_in_gold"
    id="profit_in_gold"
    class="form-control"
    readonly
>

</div>


</div>

</div>


</div>


<!-- FOOTER -->

<div class="modal-footer">

<button
    type="submit"
    class="btn btn-save"
>

<i class="bi bi-check-circle"></i>

Save Profit & Loss

</button>


<button
    type="button"
    class="btn btn-secondary"
    data-bs-dismiss="modal"
>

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

/* =====================================================
   ORDERS
===================================================== */

const orders =
<?= json_encode($orders); ?>;


/* =====================================================
   SET VALUE
===================================================== */

function setValue(
    id,
    value
)
{
    document.getElementById(id).value =
        value;
}


/* =====================================================
   LOAD ORDER
===================================================== */

document
.getElementById("order_id")
.addEventListener(
    "change",
    function()
    {

        const orderId =
            this.value;


        const order =
            orders.find(
                item =>
                    String(item.order_id)
                    ===
                    String(orderId)
            );


        if (order)
        {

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


            /*
             * Item name is loaded
             * from the order.
             */

            fetch(
                "get_profit_loss_data.php?order_id="
                +
                encodeURIComponent(
                    orderId
                )
            )

            .then(
                response =>
                    response.json()
            )

            .then(
                data =>
                {

                    if (
                        data.success
                    )
                    {

                        setValue(
                            "item_name",
                            data.item_name || ""
                        );

                    }

                }
            );

        }

    }
);


/* =====================================================
   CALCULATION
===================================================== */

function calculateProfitLoss()
{

    const goldWeight =
        parseFloat(
            document
            .getElementById(
                "gold_weight"
            )
            .value
        ) || 0;


    const hm =
        parseFloat(
            document
            .getElementById(
                "hm"
            )
            .value
        ) || 0;


    const goldRate =
        parseFloat(
            document
            .getElementById(
                "gold_rate"
            )
            .value
        ) || 0;


    const returnedAfter3Months =
        document
        .getElementById(
            "returned_after_3_months"
        )
        .checked;


/* =====================================================
   WORKER WASTAGE
===================================================== */

    const workerWastage =
        goldWeight * 0.025;


/* =====================================================
   REMAINING GOLD
===================================================== */

    const remainingGold =
        goldWeight - hm;


/* =====================================================
   ESTIMATED PROFIT 1
===================================================== */

    const estimatedProfit1 =
        remainingGold * 0.04;


/* =====================================================
   ESTIMATED PROFIT 2
===================================================== */

    const estimatedProfit2 =
        estimatedProfit1
        -
        workerWastage;


/* =====================================================
   ADDITIONAL LOSS
===================================================== */

    let additionalLoss = 0;


    if (
        returnedAfter3Months
    )
    {

        additionalLoss =
            remainingGold * 0.10;

    }


/* =====================================================
   LOSS OCCURED
===================================================== */

    let lossOccured = 0;


    /*
     * Loss is applied only when
     * wastage is <= 10%.
     */

    if (
        returnedAfter3Months
        &&
        workerWastage
        <=
        goldWeight * 0.10
    )
    {

        lossOccured =
            additionalLoss * 0.04;

    }


/* =====================================================
   CURRENT PROFIT
===================================================== */

    const currentProfit =
        estimatedProfit2
        -
        lossOccured;


/* =====================================================
   PROFIT BEFORE TAX
===================================================== */

    const profitBeforeTax =
        goldRate
        *
        currentProfit;


/* =====================================================
   TAX
===================================================== */

    const tax =
        profitBeforeTax
        *
        0.0018;


/* =====================================================
   PROFIT AFTER TAX
===================================================== */

    const profitAfterTax =
        profitBeforeTax
        -
        tax;


/* =====================================================
   PROFIT IN GOLD
===================================================== */

    let profitInGold = 0;


    if (
        profitBeforeTax !== 0
    )
    {

        profitInGold =

            (
                profitAfterTax
                /
                profitBeforeTax
            )
            *
            currentProfit;

    }


/* =====================================================
   DISPLAY
===================================================== */

    setValue(
        "worker_wastage",
        workerWastage.toFixed(5)
    );


    setValue(
        "remaining_gold",
        remainingGold.toFixed(5)
    );


    setValue(
        "estimated_profit1",
        estimatedProfit1.toFixed(5)
    );


    setValue(
        "estimated_profit2",
        estimatedProfit2.toFixed(5)
    );


    setValue(
        "additional_loss",
        additionalLoss.toFixed(5)
    );


    setValue(
        "loss_occured",
        lossOccured.toFixed(5)
    );


    setValue(
        "current_profit",
        currentProfit.toFixed(5)
    );


    setValue(
        "profit_before_tax",
        profitBeforeTax.toFixed(2)
    );


    setValue(
        "tax",
        tax.toFixed(2)
    );


    setValue(
        "profit_after_tax",
        profitAfterTax.toFixed(2)
    );


    setValue(
        "profit_in_gold",
        profitInGold.toFixed(5)
    );

}


/* =====================================================
   INPUT EVENTS
===================================================== */

document
.getElementById(
    "gold_weight"
)
.addEventListener(
    "input",
    calculateProfitLoss
);


document
.getElementById(
    "hm"
)
.addEventListener(
    "input",
    calculateProfitLoss
);


document
.getElementById(
    "gold_rate"
)
.addEventListener(
    "input",
    calculateProfitLoss
);


document
.getElementById(
    "returned_after_3_months"
)
.addEventListener(
    "change",
    calculateProfitLoss
);


/* =====================================================
   SEARCH
===================================================== */

document
.getElementById(
    "searchInput"
)
.addEventListener(
    "input",
    function()
    {

        const value =
            this.value.toLowerCase();


        document
        .querySelectorAll(
            "#profitLossTable tbody tr"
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
    "addProfitLossModal"
)
.addEventListener(
    "hidden.bs.modal",
    function()
    {

        document
        .getElementById(
            "profitLossForm"
        )
        .reset();


        [

            "client_name",

            "branch",

            "item_code",

            "item_name",

            "worker_wastage",

            "remaining_gold",

            "estimated_profit1",

            "estimated_profit2",

            "additional_loss",

            "loss_occured",

            "current_profit",

            "profit_before_tax",

            "tax",

            "profit_after_tax",

            "profit_in_gold"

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

</script>


</body>

</html>