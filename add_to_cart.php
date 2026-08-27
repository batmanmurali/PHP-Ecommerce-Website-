<?php

require_once "config/db.php";

header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method"
    ]);
    exit;
}

if (!isset($_POST["product_id"])) {
    echo json_encode([
        "success" => false,
        "message" => "Product ID missing"
    ]);
    exit;
}

$product_id = (int)$_POST["product_id"];

if ($product_id <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid product"
    ]);
    exit;
}


/* CHECK PRODUCT */

$product_stmt = mysqli_prepare(
    $conn,
    "SELECT id FROM products WHERE id = ?"
);

mysqli_stmt_bind_param(
    $product_stmt,
    "i",
    $product_id
);

mysqli_stmt_execute($product_stmt);

$product_result = mysqli_stmt_get_result($product_stmt);

if (mysqli_num_rows($product_result) == 0) {
    echo json_encode([
        "success" => false,
        "message" => "Product not found"
    ]);
    exit;
}

mysqli_stmt_close($product_stmt);


/* CHECK CART */

$check_stmt = mysqli_prepare(
    $conn,
    "SELECT id, quantity
     FROM cart
     WHERE product_id = ?"
);

mysqli_stmt_bind_param(
    $check_stmt,
    "i",
    $product_id
);

mysqli_stmt_execute($check_stmt);

$cart_result = mysqli_stmt_get_result($check_stmt);


/* ALREADY EXISTS */

if (mysqli_num_rows($cart_result) > 0) {

    $cart = mysqli_fetch_assoc($cart_result);

    $new_quantity = (int)$cart["quantity"] + 1;

    $update_stmt = mysqli_prepare(
        $conn,
        "UPDATE cart
         SET quantity = ?
         WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $update_stmt,
        "ii",
        $new_quantity,
        $cart["id"]
    );

    if (!mysqli_stmt_execute($update_stmt)) {

        echo json_encode([
            "success" => false,
            "message" => "Failed to update cart"
        ]);

        exit;
    }

    mysqli_stmt_close($update_stmt);

}


/* NEW PRODUCT */

else {

    $insert_stmt = mysqli_prepare(
        $conn,
        "INSERT INTO cart (product_id, quantity)
         VALUES (?, 1)"
    );

    mysqli_stmt_bind_param(
        $insert_stmt,
        "i",
        $product_id
    );

    if (!mysqli_stmt_execute($insert_stmt)) {

        echo json_encode([
            "success" => false,
            "message" => "Failed to add product to cart"
        ]);

        exit;
    }

    mysqli_stmt_close($insert_stmt);
}


/* CART COUNT */

$count_sql = "
    SELECT COALESCE(SUM(quantity), 0) AS total
    FROM cart
";

$count_result = mysqli_query($conn, $count_sql);

$count_row = mysqli_fetch_assoc($count_result);

$cart_count = (int)$count_row["total"];


/* SUCCESS */

echo json_encode([
    "success" => true,
    "message" => "Product added to cart",
    "cart_count" => $cart_count
]);

exit;

?>