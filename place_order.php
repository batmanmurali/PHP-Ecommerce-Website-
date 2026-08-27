<?php

require_once "config/db.php";

session_start();


/* =========================
   CHECK REQUEST METHOD
========================= */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: checkout.php");
    exit();

}


/* =========================
   CHECK PLACE ORDER
========================= */

if (!isset($_POST["place_order"])) {

    header("Location: checkout.php");
    exit();

}


/* =========================
   CUSTOMER DETAILS
========================= */

$customer_name = isset($_POST["customer_name"])
    ? mysqli_real_escape_string(
        $conn,
        $_POST["customer_name"]
    )
    : "";

$phone = isset($_POST["phone"])
    ? mysqli_real_escape_string(
        $conn,
        $_POST["phone"]
    )
    : "";

$address = isset($_POST["address"])
    ? mysqli_real_escape_string(
        $conn,
        $_POST["address"]
    )
    : "";


/* =========================
   VALIDATE CUSTOMER DETAILS
========================= */

if (
    empty($customer_name) ||
    empty($phone) ||
    empty($address)
) {

    header("Location: checkout.php");
    exit();

}


/* =========================
   CALCULATE TOTAL
========================= */

$total_amount = 0;

$cart_sql = "
    SELECT
        c.quantity,
        p.price
    FROM cart AS c
    INNER JOIN products AS p
        ON c.product_id = p.id
";

$cart_result = mysqli_query(
    $conn,
    $cart_sql
);


if (!$cart_result) {

    die(
        "Cart total calculation failed: " .
        mysqli_error($conn)
    );

}


/* =========================
   CHECK EMPTY CART
========================= */

if (mysqli_num_rows($cart_result) == 0) {

    header("Location: cart.php");
    exit();

}


while ($cart_row = mysqli_fetch_assoc($cart_result)) {

    $quantity = (int)$cart_row["quantity"];

    $price = (float)$cart_row["price"];

    $total_amount += $quantity * $price;

}


/* =========================
   INSERT ORDER
========================= */

$sql = "
    INSERT INTO orders
    (
        customer_name,
        phone,
        address,
        total_amount
    )
    VALUES
    (
        '$customer_name',
        '$phone',
        '$address',
        '$total_amount'
    )
";


if (!mysqli_query($conn, $sql)) {

    die(
        "Failed to Place Order: " .
        mysqli_error($conn)
    );

}


/* =========================
   CLEAR CART
========================= */

$delete_cart = "DELETE FROM cart";

mysqli_query($conn, $delete_cart);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>ShopEase | Order Success</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{

    min-height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    background:#070b1a;

    color:white;

    overflow:hidden;
}

body::before{

    content:"";

    position:fixed;

    width:500px;

    height:500px;

    background:#7c3aed;

    border-radius:50%;

    filter:blur(150px);

    opacity:.25;

    top:-150px;

    left:-150px;
}

body::after{

    content:"";

    position:fixed;

    width:500px;

    height:500px;

    background:#06b6d4;

    border-radius:50%;

    filter:blur(150px);

    opacity:.20;

    bottom:-180px;

    right:-150px;
}

.success-card{

    position:relative;

    z-index:10;

    width:90%;

    max-width:650px;

    padding:55px 40px;

    text-align:center;

    border-radius:35px;

    background:
        linear-gradient(
            145deg,
            rgba(255,255,255,.10),
            rgba(255,255,255,.03)
        );

    border:1px solid rgba(255,255,255,.15);

    backdrop-filter:blur(25px);

    box-shadow:
        0 30px 80px rgba(0,0,0,.5);
}

.success-icon{

    width:100px;

    height:100px;

    margin:0 auto 25px;

    display:flex;

    align-items:center;

    justify-content:center;

    border-radius:50%;

    font-size:50px;

    background:
        linear-gradient(
            135deg,
            #22c55e,
            #06b6d4
        );

    box-shadow:
        0 0 50px rgba(34,197,94,.35);
}

h1{

    font-size:45px;

    margin-bottom:15px;

    background:
        linear-gradient(
            90deg,
            #34d399,
            #22d3ee,
            #a78bfa
        );

    -webkit-background-clip:text;

    color:transparent;
}

.subtitle{

    color:#94a3b8;

    font-size:18px;

    line-height:1.6;
}

.order-info{

    margin:30px 0;

    padding:22px;

    border-radius:20px;

    background:rgba(255,255,255,.05);

    border:1px solid rgba(255,255,255,.08);
}

.order-info p{

    color:#94a3b8;

    margin-bottom:8px;
}

.order-info strong{

    color:white;

    font-size:22px;
}

.buttons{

    display:flex;

    justify-content:center;

    gap:15px;

    flex-wrap:wrap;

    margin-top:30px;
}

.btn{

    padding:14px 25px;

    border-radius:30px;

    text-decoration:none;

    color:white;

    font-weight:bold;

    transition:.3s;
}

.btn-primary{

    background:
        linear-gradient(
            135deg,
            #7c3aed,
            #06b6d4
        );

    box-shadow:
        0 10px 30px rgba(124,58,237,.35);
}

.btn-secondary{

    border:1px solid rgba(255,255,255,.15);

    background:rgba(255,255,255,.05);
}

.btn:hover{

    transform:translateY(-4px);
}

.footer{

    margin-top:30px;

    color:#64748b;

    font-size:13px;
}

@media(max-width:600px){

    .success-card{

        padding:40px 25px;
    }

    h1{

        font-size:34px;
    }

    .success-icon{

        width:80px;

        height:80px;

        font-size:40px;
    }

}

</style>

</head>

<body>

<div class="success-card">

    <div class="success-icon">
        ✓
    </div>

    <h1>
        Order Placed!
    </h1>

    <p class="subtitle">

        🎉 Thank you for shopping with
        <strong>ShopEase</strong>.

        <br>

        Your order has been successfully placed.

    </p>

    <div class="order-info">

        <p>
            Order Status
        </p>

        <strong>
            ✅ Confirmed
        </strong>

    </div>

    <div class="buttons">

        <a
            href="products.php"
            class="btn btn-primary"
        >
            🛍 Continue Shopping
        </a>

        <a
            href="orders.php"
            class="btn btn-secondary"
        >
            📦 View Orders
        </a>

    </div>

    <div class="footer">

        © 2026 ShopEase • Thank you for choosing us ❤️

    </div>

</div>

</body>

</html>