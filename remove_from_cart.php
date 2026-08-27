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
   GET CART ID
========================= */

if (
    !isset($_POST["cart_id"]) ||
    !isset($_POST["remove_from_cart"])
) {

    header("Location: cart.php");
    exit;
}


$cart_id = (int)$_POST["cart_id"];


/* =========================
   VALIDATE CART ID
========================= */

if ($cart_id <= 0) {

    header("Location: cart.php");
    exit;
}


/* =========================
   DELETE CART ITEM
========================= */

$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM cart WHERE id = ?"
);


if (!$stmt) {

    die(
        "Delete prepare failed: " .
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
        "Remove from cart failed: " .
        mysqli_stmt_error($stmt)
    );
}


$deleted_rows =
    mysqli_stmt_affected_rows($stmt);


mysqli_stmt_close($stmt);


/* =========================
   REDIRECT TO CART
========================= */

header("Location: cart.php");
exit;

?>
```
