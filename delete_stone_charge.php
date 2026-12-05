<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';


/* =========================================================
   CHECK ID
========================================================= */

if (
    !isset($_GET['id'])
) {

    header(
        "Location: stone_charge.php"
    );

    exit();

}


$stone_charge_id =
    intval(
        $_GET['id']
    );


if (
    $stone_charge_id <= 0
) {

    header(
        "Location: stone_charge.php"
    );

    exit();

}


/* =========================================================
   DELETE
========================================================= */

$sql = "

    DELETE FROM stone_charges

    WHERE stone_charge_id =
        '$stone_charge_id'

";


if (
    mysqli_query(
        $conn,
        $sql
    )
) {

    echo "

    <script>

        alert(
            'Stone Charge deleted successfully!'
        );

        window.location =
            'stone_charge.php';

    </script>

    ";

}
else {

    echo "

    <script>

        alert(" .

        json_encode(
            "Delete Error: "
            . mysqli_error($conn)
        )

        . ");

        window.location =
            'stone_charge.php';

    </script>

    ";

}


mysqli_close($conn);

?>