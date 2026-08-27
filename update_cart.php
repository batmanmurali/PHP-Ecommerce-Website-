```php
<?php

require_once "config/db.php";

session_start();


/* =========================
   ONLY POST REQUEST
========================= */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: cart.php");
    exit;
}


/* =========================
   CHECK DATA
========================= */

if (
    !isset($_POST["cart_id"]) ||
    !isset($_POST["action"])
) {

    header("Location: cart.php");
    exit;
}


$cart_id = (int)$_POST["cart_id"];

$action = trim($_POST["action"]);


/* =========================
   VALIDATE
========================= */

if ($cart_id <= 0) {

    header("Location: cart.php");
    exit;
}


if (
    $action !== "increase" &&
    $action !== "decrease"
) {

    header("Location: cart.php");
    exit;
}


/* =========================
   GET CURRENT QUANTITY
========================= */

$stmt = mysqli_prepare(
    $conn,
    "SELECT quantity
     FROM cart
     WHERE id = ?"
);


if (!$stmt) {

    die(
        "Quantity check failed: " .
        mysqli_error($conn)
    );
}


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $cart_id
);


if (!mysqli_stmt_execute($stmt)) {

    die(
        "Quantity query failed: " .
        mysqli_stmt_error($stmt)
    );
}


$result = mysqli_stmt_get_result($stmt);


if (mysqli_num_rows($result) === 0) {

    mysqli_stmt_close($stmt);

    header("Location: cart.php");
    exit;
}


$row = mysqli_fetch_assoc($result);

$current_quantity =
    (int)$row["quantity"];


mysqli_stmt_close($stmt);


/* =========================
   INCREASE
========================= */

if ($action === "increase") {

    $new_quantity =
        $current_quantity + 1;


    $update = mysqli_prepare(
        $conn,
        "UPDATE cart
         SET quantity = ?
         WHERE id = ?"
    );


    if (!$update) {

        die(
            "Increase prepare failed: " .
            mysqli_error($conn)
        );
    }


    mysqli_stmt_bind_param(
        $update,
        "ii",
        $new_quantity,
        $cart_id
    );


    if (!mysqli_stmt_execute($update)) {

        die(
            "Increase failed: " .
            mysqli_stmt_error($update)
        );
    }


    mysqli_stmt_close($update);

}


/* =========================
   DECREASE
========================= */

if ($action === "decrease") {


    /*
       If quantity is 1,
       delete the product from cart.
    */

    if ($current_quantity <= 1) {


        $delete = mysqli_prepare(
            $conn,
            "DELETE FROM cart
             WHERE id = ?"
        );


        if (!$delete) {

            die(
                "Delete prepare failed: " .
                mysqli_error($conn)
            );
        }


        mysqli_stmt_bind_param(
            $delete,
            "i",
            $cart_id
        );


        if (!mysqli_stmt_execute($delete)) {

            die(
                "Delete failed: " .
                mysqli_stmt_error($delete)
            );
        }


        mysqli_stmt_close($delete);


    } else {


        $new_quantity =
            $current_quantity - 1;


        $update = mysqli_prepare(
            $conn,
            "UPDATE cart
             SET quantity = ?
             WHERE id = ?"
        );


        if (!$update) {

            die(
                "Decrease prepare failed: " .
                mysqli_error($conn)
            );
        }


        mysqli_stmt_bind_param(
            $update,
            "ii",
            $new_quantity,
            $cart_id
        );


        if (!mysqli_stmt_execute($update)) {

            die(
                "Decrease failed: " .
                mysqli_stmt_error($update)
            );
        }


        mysqli_stmt_close($update);

    }

}


/* =========================
   BACK TO CART
========================= */

header("Location: cart.php");
exit;

?>
```
