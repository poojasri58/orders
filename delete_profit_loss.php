<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';


$order_id =
    intval(
        $_GET['id'] ?? 0
    );


if (
    $order_id <= 0
)
{

    header(
        'Location: profit_loss.php'
    );

    exit();

}


$sql = "

    DELETE FROM profit_loss

    WHERE order_id = '$order_id'

";


if (
    mysqli_query(
        $conn,
        $sql
    )
)
{

    echo '

    <script>

        alert(
            "Profit & Loss deleted successfully!"
        );

        window.location =
            "profit_loss.php";

    </script>

    ';

}
else
{

    echo '

    <script>

        alert('
        .
        json_encode(
            'Error: '
            .
            mysqli_error($conn)
        )
        .
        ');

        window.location =
            "profit_loss.php";

    </script>

    ';

}

?>