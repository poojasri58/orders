<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';


if (
    !isset($_GET['id'])
) {

    header("Location: items.php");

    exit();

}


$item_id =
    intval(
        $_GET['id']
    );



/* =====================================================
   GET ITEM
   ===================================================== */


$sql = "

    SELECT *

    FROM order_items

    WHERE item_id = '$item_id'

    LIMIT 1

";


$result =
    mysqli_query(
        $conn,
        $sql
    );


if (!$result) {

    die(
        "Item Query Error: "
        . mysqli_error($conn)
    );

}


if (
    mysqli_num_rows(
        $result
    ) == 0
) {

    die("Item not found.");

}


$row =
    mysqli_fetch_assoc(
        $result
    );



/* =====================================================
   GET ORDERS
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


$orderResult =
    mysqli_query(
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

Edit Item

</title>


<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">


<style>

body {

    background-color: #f4f6f9;

}


.container-box {

    background-color: white;

    max-width: 1100px;

    margin: 30px auto;

    padding: 30px;

    border-radius: 10px;

    box-shadow:
        0 2px 10px
        rgba(0,0,0,0.1);

}


.readonly {

    background-color: #e9ecef;

}


.form-label {

    font-weight: 600;

}

</style>


</head>


<body>


<div class="container-box">


<h3 class="mb-4">

Edit Item

</h3>


<form
action="update_item.php"
method="POST">


<input
type="hidden"
name="item_id"
value="<?= htmlspecialchars(
    $row['item_id']
); ?>">



<div class="row">



<!-- ORDER ID -->


<div class="col-md-3 mb-3">


<label class="form-label">

Order ID

</label>


<select
name="order_id"
id="order_id"
class="form-select"
required>


<?php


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
); ?>"

data-client="<?= htmlspecialchars(
    $order['client_name']
); ?>"

data-branch="<?= htmlspecialchars(
    $order['branch']
); ?>"

data-itemcode="<?= htmlspecialchars(
    $order['item_code']
); ?>"

data-quantity="<?= htmlspecialchars(
    $order['quantity']
); ?>"

<?=

$order['order_id']
==
$row['order_id']

?

'selected'

:

''

?>


>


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


<div class="col-md-3 mb-3">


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


<div class="col-md-3 mb-3">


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


<div class="col-md-3 mb-3">


<label class="form-label">

Item Code

</label>


<input
type="text"
id="item_code"
class="form-control readonly"
readonly>


</div>



<!-- QUANTITY -->


<div class="col-md-3 mb-3">


<label class="form-label">

Quantity

</label>


<input
type="text"
id="quantity"
class="form-control readonly"
readonly>


</div>



<!-- ITEM NAME -->


<div class="col-md-3 mb-3">


<label class="form-label">

Item Name

</label>


<input
type="text"
name="item_name"
class="form-control"
required

value="<?= htmlspecialchars(
    $row['item_name']
); ?>">


</div>



<!-- NO PCS -->


<div class="col-md-3 mb-3">


<label class="form-label">

No. of Pieces

</label>


<input
type="number"
name="no_pcs"
class="form-control"
min="1"
required

value="<?= htmlspecialchars(
    $row['no_pcs']
); ?>">


</div>



<!-- GROSS WEIGHT -->


<div class="col-md-3 mb-3">


<label class="form-label">

Gross Weight

</label>


<input
type="number"
step="0.001"
min="0"

name="gross_weight"

id="gross_weight"

class="form-control calc"

required

value="<?= htmlspecialchars(
    $row['gross_weight']
); ?>">


</div>



<!-- R+E -->


<div class="col-md-2 mb-3">


<label class="form-label">

R+E

</label>


<input
type="number"
step="0.001"
min="0"

name="re_weight"

id="re_weight"

class="form-control calc"

value="<?= htmlspecialchars(
    $row['re_weight']
); ?>">


</div>



<!-- CRYSTAL -->


<div class="col-md-2 mb-3">


<label class="form-label">

Crystal

</label>


<input
type="number"
step="0.001"
min="0"

name="crystal_weight"

id="crystal_weight"

class="form-control calc"

value="<?= htmlspecialchars(
    $row['crystal_weight']
); ?>">


</div>



<!-- PEARL -->


<div class="col-md-2 mb-3">


<label class="form-label">

Pearl

</label>


<input
type="number"
step="0.001"
min="0"

name="pearl_weight"

id="pearl_weight"

class="form-control calc"

value="<?= htmlspecialchars(
    $row['pearl_weight']
); ?>">


</div>



<!-- ENAMEL -->


<div class="col-md-2 mb-3">


<label class="form-label">

Enamel

</label>


<input
type="number"
step="0.001"
min="0"

name="enamel_weight"

id="enamel_weight"

class="form-control calc"

value="<?= htmlspecialchars(
    $row['enamel_weight']
); ?>">


</div>



<!-- CZ -->


<div class="col-md-2 mb-3">


<label class="form-label">

CZ

</label>


<input
type="number"
step="0.001"
min="0"

name="cz_weight"

id="cz_weight"

class="form-control calc"

value="<?= htmlspecialchars(
    $row['cz_weight']
); ?>">


</div>



<!-- BLACK BEADS -->


<div class="col-md-2 mb-3">


<label class="form-label">

Black Beads

</label>


<input
type="number"
step="0.001"
min="0"

name="black_beads_weight"

id="black_beads_weight"

class="form-control calc"

value="<?= htmlspecialchars(
    $row['black_beads_weight']
); ?>">


</div>



<!-- TOUCH -->


<div class="col-md-2 mb-3">


<label class="form-label">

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

required

value="<?= htmlspecialchars(
    $row['touch']
); ?>">


</div>



<div class="col-12">

<hr>

</div>



<!-- STONE -->


<div class="col-md-4 mb-3">


<label class="form-label">

Stone Weight

</label>


<input
type="text"
id="stone_weight"

class="form-control readonly"

readonly

value="<?= htmlspecialchars(
    $row['stone_weight']
); ?>">


</div>



<!-- NET -->


<div class="col-md-4 mb-3">


<label class="form-label">

Net Weight

</label>


<input
type="text"
id="net_weight"

class="form-control readonly"

readonly

value="<?= htmlspecialchars(
    $row['net_weight']
); ?>">


</div>



<!-- PURE -->


<div class="col-md-4 mb-3">


<label class="form-label">

Pure Weight

</label>


<input
type="text"
id="pure_weight"

class="form-control readonly"

readonly

value="<?= htmlspecialchars(
    $row['pure_weight']
); ?>">


</div>


</div>



<button
type="submit"
class="btn btn-success">


Update Item


</button>


<a
href="items.php"
class="btn btn-secondary">


Cancel


</a>


</form>


</div>



<script>

/* =====================================================
   ORDER DETAILS
   ===================================================== */


function loadOrderDetails()
{


    let select =
        document.getElementById(
            "order_id"
        );


    let option =
        select.options[
            select.selectedIndex
        ];


    document
    .getElementById(
        "client_name"
    )
    .value =
        option.getAttribute(
            "data-client"
        ) || "";


    document
    .getElementById(
        "branch"
    )
    .value =
        option.getAttribute(
            "data-branch"
        ) || "";


    document
    .getElementById(
        "item_code"
    )
    .value =
        option.getAttribute(
            "data-itemcode"
        ) || "";


    document
    .getElementById(
        "quantity"
    )
    .value =
        option.getAttribute(
            "data-quantity"
        ) || "";

}


/* Load when Order changes */

document
.getElementById(
    "order_id"
)
.addEventListener(
    "change",
    loadOrderDetails
);


/* Load when page opens */

loadOrderDetails();



/* =====================================================
   CALCULATIONS
   ===================================================== */


function calculateWeights()
{


    let gross =
        parseFloat(
            document
            .getElementById(
                "gross_weight"
            )
            .value
        ) || 0;


    let re =
        parseFloat(
            document
            .getElementById(
                "re_weight"
            )
            .value
        ) || 0;


    let crystal =
        parseFloat(
            document
            .getElementById(
                "crystal_weight"
            )
            .value
        ) || 0;


    let pearl =
        parseFloat(
            document
            .getElementById(
                "pearl_weight"
            )
            .value
        ) || 0;


    let enamel =
        parseFloat(
            document
            .getElementById(
                "enamel_weight"
            )
            .value
        ) || 0;


    let cz =
        parseFloat(
            document
            .getElementById(
                "cz_weight"
            )
            .value
        ) || 0;


    let black =
        parseFloat(
            document
            .getElementById(
                "black_beads_weight"
            )
            .value
        ) || 0;


    let touch =
        parseFloat(
            document
            .getElementById(
                "touch"
            )
            .value
        ) || 0;



    let stone =

        re +

        crystal +

        pearl +

        enamel +

        cz +

        black;



    let net =

        gross -

        stone;


    if (
        net < 0
    ) {

        net = 0;

    }


    let pure =

        (
            net *
            touch
        ) / 100;



    document
    .getElementById(
        "stone_weight"
    )
    .value =
        stone.toFixed(3);


    document
    .getElementById(
        "net_weight"
    )
    .value =
        net.toFixed(3);


    document
    .getElementById(
        "pure_weight"
    )
    .value =
        pure.toFixed(5);

}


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


calculateWeights();

</script>


</body>

</html>