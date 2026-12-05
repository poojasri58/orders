<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';


$sql = "SELECT
        orders.*,
        order_status.status,
        order_status.delivery_date

        FROM orders

        LEFT JOIN order_status

        ON orders.order_id = order_status.order_id

        WHERE order_status.status = 'Delivered'

        ORDER BY orders.order_id DESC";


$result = mysqli_query(
    $conn,
    $sql
);

?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">


    <title>

        Previous Orders

    </title>


    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    rel="stylesheet">


    <style>


        body
        {
            background-color: #f4f5f7;

            font-family:
            Arial,
            sans-serif;
        }


        .page-container
        {
            width: 95%;

            max-width: 1400px;

            margin: 35px auto;

            background-color: white;

            padding: 30px;

            border-radius: 12px;

            box-shadow:
            0 4px 15px
            rgba(0,0,0,0.10);
        }


        .page-header
        {
            display: flex;

            justify-content:
            space-between;

            align-items:
            center;

            margin-bottom:
            25px;
        }


        .page-header h2
        {
            color:
            #202b38;

            font-weight:
            bold;
        }


        .button-group
        {
            display: flex;

            gap: 12px;

            flex-wrap:
            wrap;
        }


        .dashboard-button
        {
            background-color:
            #202b38;

            color:
            white;

            border:
            none;
        }


        .dashboard-button:hover
        {
            background-color:
            #344657;

            color:
            white;
        }


        .current-orders-button
        {
            background-color:
            #d6a83e;

            color:
            #202b38;

            border:
            none;

            font-weight:
            bold;
        }


        .current-orders-button:hover
        {
            background-color:
            #bd8e22;

            color:
            white;
        }


        .table-container
        {
            overflow-x:
            auto;
        }


        table
        {
            min-width:
            1050px;
        }


        th
        {
            background-color:
            #202b38 !important;

            color:
            white !important;

            text-align:
            center;

            vertical-align:
            middle;

            white-space:
            nowrap;
        }


        td
        {
            text-align:
            center;

            vertical-align:
            middle;

            white-space:
            nowrap;
        }


        .delivered-status
        {
            background-color:
            #198754;

            color:
            white;

            padding:
            6px 13px;

            border-radius:
            15px;

            font-size:
            13px;

            font-weight:
            bold;
        }


        .empty-message
        {
            padding:
            30px;

            color:
            #666;

            font-size:
            17px;
        }


    </style>

</head>


<body>


<div class="page-container">


    <div class="page-header">


        <h2>

            Previous Orders

        </h2>


        <div class="button-group">


            <a
            href="<?php echo htmlspecialchars($dashboardUrl, ENT_QUOTES, 'UTF-8'); ?>"
            class="btn dashboard-button">

                Dashboard

            </a>


            <a
            href="index.php"
            class="
            btn
            current-orders-button">

                Current Orders

            </a>


        </div>


    </div>



    <div class="table-container">


        <table
        class="
        table
        table-bordered
        table-hover">


            <thead>


                <tr>


                    <th>

                        S.No

                    </th>


                    <th>

                        Order ID

                    </th>


                    <th>

                        Client ID

                    </th>


                    <th>

                        Client Name

                    </th>


                    <th>

                        Branch

                    </th>


                    <th>

                        Item Code

                    </th>


                    <th>

                        Expected Delivery Date

                    </th>


                    <th>

                        Delivered Date

                    </th>


                    <th>

                        Status

                    </th>


                </tr>


            </thead>



            <tbody>


            <?php


            if
            (
                $result
                &&
                mysqli_num_rows(
                $result
                ) > 0
            )
            {


                $number = 1;


                while
                (
                    $row =
                    mysqli_fetch_assoc(
                    $result
                    )
                )
                {


            ?>


            <tr>


                <td>

                    <?php
                    echo $number;
                    ?>

                </td>


                <td>

                    <?php
                    echo $row[
                    'order_id'
                    ];
                    ?>

                </td>


                <td>

                    <?php
                    echo $row[
                    'client_id'
                    ];
                    ?>

                </td>


                <td>

                    <?php
                    echo $row[
                    'client_name'
                    ];
                    ?>

                </td>


                <td>

                    <?php
                    echo $row[
                    'branch'
                    ];
                    ?>

                </td>


                <td>

                    <?php
                    echo $row[
                    'item_code'
                    ];
                    ?>

                </td>


                <td>

                    <?php

                    if
                    (
                        isset(
                        $row[
                        'expected_delivery_date'
                        ]
                        )
                    )
                    {

                        echo
                        $row[
                        'expected_delivery_date'
                        ];

                    }

                    else
                    {

                        echo "-";

                    }

                    ?>

                </td>


                <td>

                    <?php

                    if
                    (
                        isset(
                        $row[
                        'delivery_date'
                        ]
                        )
                        &&
                        $row[
                        'delivery_date'
                        ] != ""
                    )
                    {

                        echo
                        $row[
                        'delivery_date'
                        ];

                    }

                    else
                    {

                        echo "-";

                    }

                    ?>

                </td>


                <td>


                    <span
                    class="
                    delivered-status">

                        Delivered

                    </span>


                </td>


            </tr>


            <?php


                $number++;


                }


            }


            else
            {


            ?>


            <tr>


                <td
                colspan="9"
                class="
                empty-message">


                    No Previous Orders Found


                </td>


            </tr>


            <?php

            }

            ?>


            </tbody>


        </table>


    </div>


</div>


</body>

</html>