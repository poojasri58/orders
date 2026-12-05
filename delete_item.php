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


$sql = "

    DELETE FROM order_items

    WHERE item_id = '$item_id'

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
            'Item deleted successfully!'
        );

        window.location =
            'items.php';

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
            'items.php';

    </script>

    ";

}


mysqli_close($conn);

?>