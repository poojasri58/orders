<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';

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
        Add Order
    </title>


    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <style>

        body {

            background-color: #f4f5f7;

            font-family: Arial, sans-serif;

        }


        .container {

            max-width: 750px;

        }


        .card {

            border: none;

            border-radius: 12px;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,0.10);

        }


        .card-header {

            background-color: #202b38 !important;

            color: white;

            border-radius:
                12px 12px 0 0 !important;

            padding: 18px 22px;

        }


        .card-header h3 {

            margin: 0;

            font-size: 22px;

        }


        .form-label {

            font-weight: 600;

            color: #202b38;

        }


        .form-control,
        .form-select {

            height: 42px;

            border-radius: 6px;

        }


        .form-control:focus,
        .form-select:focus {

            border-color: #d6a83e;

            box-shadow:
                0 0 0 0.15rem
                rgba(214,168,62,0.15);

        }


        .readonly-field {

            background-color: #e9ecef !important;

            cursor: not-allowed;

        }


        .btn-save {

            background-color: #198754;

            color: white;

            border: none;

        }


        .btn-save:hover {

            background-color: #157347;

            color: white;

        }


        .btn-back {

            background-color: #6c757d;

            color: white;

            border: none;

        }


        .btn-back:hover {

            background-color: #5c636a;

            color: white;

        }

    </style>

</head>


<body>


<div class="container mt-5 mb-5">


    <div class="card">


        <!-- =========================================
             HEADER
             ========================================= -->

        <div class="card-header">

            <h3>

                Add New Order

            </h3>

        </div>


        <div class="card-body p-4">


            <form
                action="save.php"
                method="POST"
            >


                <!-- =====================================
                     ORDER ID
                     ===================================== -->

                <div class="mb-3">

                    <label class="form-label">

                        Order ID

                    </label>


                    <input
                        type="text"
                        class="form-control readonly-field"
                        value="Auto Generated"
                        readonly
                    >

                </div>



                <!-- =====================================
                     CLIENT ID
                     ===================================== -->

                <div class="mb-3">

                    <label
                        class="form-label"
                        for="client_id"
                    >

                        Client ID

                    </label>


                    <select
                        class="form-select"
                        name="client_id"
                        id="client_id"
                        onchange="updateClient()"
                        required
                    >

                        <option value="">

                            Select Client

                        </option>


                        <?php


                        $result = mysqli_query(
                            $conn,

                            "
                            SELECT
                                client_id,
                                client_name

                            FROM customers

                            GROUP BY
                                client_id,
                                client_name

                            ORDER BY
                                client_id
                            "
                        );


                        while (
                            $row =
                            mysqli_fetch_assoc($result)
                        ) {

                        ?>


                            <option

                                value="<?php
                                    echo htmlspecialchars(
                                        $row['client_id']
                                    );
                                ?>"

                                data-name="<?php
                                    echo htmlspecialchars(
                                        $row['client_name']
                                    );
                                ?>"
                            >

                                <?php

                                echo htmlspecialchars(
                                    $row['client_id']
                                );

                                echo " : ";

                                echo htmlspecialchars(
                                    $row['client_name']
                                );

                                ?>

                            </option>


                        <?php

                        }

                        ?>


                    </select>

                </div>



                <!-- =====================================
                     CLIENT NAME
                     ===================================== -->

                <div class="mb-3">

                    <label
                        class="form-label"
                        for="client_name"
                    >

                        Client Name

                    </label>


                    <!--
                        Hidden field is sent to save.php.
                        Visible field is readonly.
                    -->

                    <input
                        type="text"
                        id="client_name"
                        class="form-control readonly-field"
                        placeholder="Auto fetched"
                        readonly
                    >


                    <input
                        type="hidden"
                        name="client_name"
                        id="client_name_hidden"
                    >

                </div>



                <!-- =====================================
                     BRANCH
                     ===================================== -->

                <div class="mb-3">

                    <label
                        class="form-label"
                        for="branch"
                    >

                        Branch

                    </label>


                    <select
                        class="form-select"
                        name="branch"
                        id="branch"
                        required
                    >

                        <option value="">

                            Select Branch

                        </option>

                    </select>

                </div>



                <!-- =====================================
                     ITEM CODE
                     ===================================== -->

                <div class="mb-3">

                    <label
                        class="form-label"
                        for="item_code"
                    >

                        Item Code

                    </label>


                    <select
                        class="form-select"
                        name="item_code"
                        id="item_code"
                        required
                    >

                        <option value="">

                            Select Item

                        </option>


                        <optgroup label="BG - Bangles">

                            <option value="BG001">

                                BG001 - Fancy

                            </option>

                            <option value="BG002">

                                BG002 - Ruby + Emerald

                            </option>

                        </optgroup>


                        <optgroup label="RG - Rings">

                            <option value="RG001">

                                RG001 - God Rings

                            </option>

                            <option value="RG002">

                                RG002 - Baby Rings

                            </option>

                            <option value="RG003">

                                RG003 - Gem Stone Rings

                            </option>

                        </optgroup>


                        <optgroup label="ER - Earrings">

                            <option value="ER001">

                                ER001 - Baby Studs

                            </option>

                        </optgroup>


                    </select>

                </div>



                <!-- =====================================
                     QUANTITY
                     ===================================== -->

                <div class="mb-3">

                    <label
                        class="form-label"
                        for="quantity"
                    >

                        Quantity

                    </label>


                    <input
                        type="number"
                        name="quantity"
                        id="quantity"
                        class="form-control"
                        min="1"
                        placeholder="Enter quantity"
                        required
                    >

                </div>



                <!-- =====================================
                     ORDER RECEIVED DATE
                     ===================================== -->

                <div class="mb-3">

                    <label
                        class="form-label"
                        for="order_received_date"
                    >

                        Order Received Date

                    </label>


                    <input
                        type="date"
                        class="form-control readonly-field"
                        name="order_received_date"
                        id="order_received_date"
                        value="<?php
                            echo date('Y-m-d');
                        ?>"
                        readonly
                    >

                </div>



                <!-- =====================================
                     EXPECTED DELIVERY DATE
                     ===================================== -->

                <div class="mb-4">

                    <label
                        class="form-label"
                        for="expected_delivery_date"
                    >

                        Expected Delivery Date

                    </label>


                    <input
                        type="date"
                        class="form-control"
                        name="expected_delivery_date"
                        id="expected_delivery_date"
                        required
                    >

                </div>



                <!-- =====================================
                     BUTTONS
                     ===================================== -->

                <button
                    type="submit"
                    name="submit"
                    class="btn btn-save"
                >

                    Save Order

                </button>


                <a
                    href="index.php"
                    class="btn btn-back"
                >

                    Back

                </a>


            </form>


        </div>


    </div>


</div>



<script>


/* =====================================================
   CLIENT SELECTION
   ===================================================== */

function updateClient()
{

    const clientSelect =
        document.getElementById(
            "client_id"
        );


    const clientName =
        document.getElementById(
            "client_name"
        );


    const clientNameHidden =
        document.getElementById(
            "client_name_hidden"
        );


    const branchSelect =
        document.getElementById(
            "branch"
        );


    /* ================================================
       GET SELECTED CLIENT
       ================================================ */

    const selectedOption =
        clientSelect.options[
            clientSelect.selectedIndex
        ];


    if (
        !selectedOption ||
        selectedOption.value === ""
    ) {


        clientName.value = "";

        clientNameHidden.value = "";

        branchSelect.innerHTML =

            '<option value="">Select Branch</option>';

        return;

    }


    /* ================================================
       GET CLIENT NAME
       ================================================ */

    const name =
        selectedOption.getAttribute(
            "data-name"
        );


    clientName.value =
        name || "";


    /*
       This hidden value will be submitted
       to save.php.
    */

    clientNameHidden.value =
        name || "";



    /* ================================================
       LOAD BRANCHES
       ================================================ */

    branchSelect.innerHTML =

        '<option value="">Loading branches...</option>';


    const clientId =
        clientSelect.value;


    fetch(
        "get_branches.php?id="
        +
        encodeURIComponent(clientId)
    )


    .then(
        function(response)
        {

            if (!response.ok) {

                throw new Error(
                    "HTTP Error "
                    +
                    response.status
                );

            }


            return response.text();

        }
    )


    .then(
        function(data)
        {

            /*
             * get_branches.php is expected
             * to return <option> elements.
             */

            branchSelect.innerHTML =
                data;


        }
    )


    .catch(
        function(error)
        {

            console.error(
                "Branch loading error:",
                error
            );


            branchSelect.innerHTML =

                '<option value="">Unable to load branches</option>';

        }
    );

}


/* =====================================================
   FORM VALIDATION
   ===================================================== */

document
.querySelector("form")
.addEventListener(
    "submit",
    function(event)
    {

        const clientId =
            document.getElementById(
                "client_id"
            ).value;


        const clientName =
            document.getElementById(
                "client_name_hidden"
            ).value;


        const branch =
            document.getElementById(
                "branch"
            ).value;


        if (
            clientId === "" ||
            clientName === "" ||
            branch === ""
        ) {

            event.preventDefault();


            alert(
                "Please select Client ID and Branch before saving the order."
            );


            return false;

        }

    }
);

</script>


</body>

</html>