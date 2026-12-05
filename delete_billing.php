<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';


$order_id =
    intval(
        $_GET['id'] ?? 0
    );


if ($order_id <= 0) {

    header(
        'Location: billing.php'
    );

    exit();
}


$sql = "

    DELETE FROM billing

    WHERE order_id = '$order_id'

";


if (
    mysqli_query(
        $conn,
        $sql
    )
) {

    echo '

    <script>

        alert(
            "Billing deleted successfully!"
        );

        window.location =
            "billing.php";

    </script>

    ';

}

else {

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
            "billing.php";

    </script>

    ';

}

?>