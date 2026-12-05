<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';


$sql = "SELECT
        orders.*,
        order_status.status

        FROM orders

        LEFT JOIN order_status

        ON orders.order_id = order_status.order_id

        WHERE order_status.status = 'On Progress'

        ORDER BY orders.order_id DESC";


$result = mysqli_query(
    $conn,
    $sql
);


if (!$result)
{

?>

<tr>

    <td colspan="9">

        Database Error:

        <?php
        echo mysqli_error($conn);
        ?>

    </td>

</tr>

<?php

    exit;

}


if (
    mysqli_num_rows($result) > 0
)
{

    $number = 1;


    while (
        $row = mysqli_fetch_assoc($result)
    )
    {

?>

<tr>


    <!-- S.NO -->


    <td>

        <?php
        echo $number;
        ?>

    </td>


    <!-- ORDER ID -->


    <td>

        <?php
        echo $row['order_id'];
        ?>

    </td>


    <!-- CLIENT ID -->


    <td>

        <?php
        echo $row['client_id'];
        ?>

    </td>


    <!-- CLIENT NAME -->


    <td>

        <?php
        echo $row['client_name'];
        ?>

    </td>


    <!-- BRANCH -->


    <td>

        <?php
        echo $row['branch'];
        ?>

    </td>


    <!-- ITEM CODE -->


    <td>

        <?php
        echo $row['item_code'];
        ?>

    </td>


    <!-- EXPECTED DELIVERY DATE -->


    <td>

        <?php

        if (
            isset(
                $row[
                    'expected_delivery_date'
                ]
            )
            &&
            $row[
                'expected_delivery_date'
            ] != ""
        )
        {

            echo
            date(
                "d-m-Y",
                strtotime(
                    $row[
                        'expected_delivery_date'
                    ]
                )
            );

        }

        else
        {

            echo "-";

        }

        ?>

    </td>


    <!-- STATUS -->


    <td>

        <span class="progress-status">

            On Progress

        </span>

    </td>


    <!-- ACTION -->


    <td>

        <a
        href="index.php">

            View

        </a>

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
    style="
    text-align:center;
    padding:20px;
    ">

        No On Progress Orders Found

    </td>

</tr>

<?php

}

?>
