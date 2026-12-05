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
        "Location: hm_charge.php"
    );

    exit();

}


$hm_charge_id =
    intval(
        $_GET['id']
    );


if (
    $hm_charge_id <= 0
) {

    header(
        "Location: hm_charge.php"
    );

    exit();

}


/* =========================================================
   DELETE
========================================================= */

$sql = "

    DELETE FROM hm_charges

    WHERE hm_charge_id =
        '$hm_charge_id'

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
            'HM Charge deleted successfully!'
        );

        window.location =
            'hm_charge.php';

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
            'hm_charge.php';

    </script>

    ";

}


mysqli_close($conn);

?>