<?php

require_once "config/db.php";

/* =========================
   GET CART PRODUCTS
========================= */

$sql = "SELECT
            cart.id,
            products.name,
            products.price,
            cart.quantity
        FROM cart
        INNER JOIN products
        ON cart.product_id = products.id
        ORDER BY cart.id DESC";

$result = mysqli_query($conn, $sql);

$total = 0;
$cart_items = [];

/* =========================
   CALCULATE CART TOTAL
========================= */

if ($result) {

    while ($row = mysqli_fetch_assoc($result)) {

        $row['price'] = (float)$row['price'];
        $row['quantity'] = (int)$row['quantity'];

        $subtotal =
            $row['price'] *
            $row['quantity'];

        $total += $subtotal;

        $cart_items[] = [
            'name' => $row['name'],
            'price' => $row['price'],
            'quantity' => $row['quantity'],
            'subtotal' => $subtotal
        ];
    }
}

/* =========================
   EMPTY CART
========================= */

if (count($cart_items) === 0) {

    header("Location: cart.php");
    exit;
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>ShopEase | Checkout</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    min-height:100vh;
    background:#070b1a;
    color:white;
}

/* =========================
   HEADER
========================= */

header{
    position:sticky;
    top:0;
    z-index:1000;

    display:flex;
    justify-content:space-between;
    align-items:center;

    padding:18px 7%;

    background:rgba(7,11,26,.85);
    backdrop-filter:blur(20px);

    border-bottom:1px solid rgba(255,255,255,.1);
}

.logo{
    font-size:27px;
    font-weight:bold;

    background:linear-gradient(
        90deg,
        #a78bfa,
        #22d3ee
    );

    -webkit-background-clip:text;
    color:transparent;
}

nav{
    display:flex;
    gap:25px;
}

nav a{
    color:#cbd5e1;
    text-decoration:none;
    font-weight:bold;
    transition:.3s;
}

nav a:hover{
    color:#22d3ee;
}

/* =========================
   HERO
========================= */

.hero{
    text-align:center;
    padding:70px 20px 50px;

    background:
        radial-gradient(
            circle at center,
            #312e81,
            #070b1a 65%
        );
}

.hero small{
    color:#22d3ee;
    letter-spacing:4px;
    font-weight:bold;
}

.hero h1{
    font-size:55px;
    margin:15px 0;

    background:linear-gradient(
        90deg,
        #a78bfa,
        #22d3ee,
        #34d399
    );

    -webkit-background-clip:text;
    color:transparent;
}

.hero p{
    color:#94a3b8;
    font-size:18px;
}

/* =========================
   CHECKOUT
========================= */

.checkout-container{
    max-width:1100px;
    margin:auto;

    padding:60px 20px;

    display:grid;

    grid-template-columns:1.5fr 1fr;

    gap:30px;
}

/* =========================
   CARD
========================= */

.card{
    padding:35px;

    border-radius:30px;

    background:
        linear-gradient(
            145deg,
            rgba(255,255,255,.09),
            rgba(255,255,255,.03)
        );

    border:1px solid rgba(255,255,255,.1);

    backdrop-filter:blur(20px);

    box-shadow:
        0 25px 60px rgba(0,0,0,.3);
}

.card h2{
    margin-bottom:25px;
    font-size:28px;
}

/* =========================
   FORM
========================= */

.form-group{
    margin-bottom:22px;
}

.form-group label{
    display:block;

    margin-bottom:9px;

    color:#cbd5e1;

    font-weight:bold;
}

.form-group input,
.form-group textarea{

    width:100%;

    padding:15px 18px;

    border-radius:14px;

    border:1px solid rgba(255,255,255,.15);

    background:rgba(255,255,255,.06);

    color:white;

    outline:none;

    font-size:15px;

    transition:.3s;
}

.form-group textarea{
    min-height:130px;
    resize:vertical;
}

.form-group input:focus,
.form-group textarea:focus{

    border-color:#22d3ee;

    box-shadow:
        0 0 20px
        rgba(34,211,238,.12);
}

.form-group input::placeholder,
.form-group textarea::placeholder{

    color:#64748b;
}

/* =========================
   SUMMARY
========================= */

.summary{
    position:sticky;
    top:100px;
}

.summary-title{
    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:25px;
}

.summary-title h2{
    margin:0;
}

/* =========================
   ORDER ITEM
========================= */

.order-item{

    display:flex;

    justify-content:space-between;

    align-items:center;

    padding:15px 0;

    border-bottom:
        1px solid
        rgba(255,255,255,.08);
}

.order-item p{
    color:#94a3b8;
    margin-top:5px;
}

.order-item strong{
    color:#e2e8f0;
}

/* =========================
   TOTAL
========================= */

.total{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-top:25px;

    padding-top:20px;

    border-top:
        1px solid
        rgba(255,255,255,.12);
}

.total span{

    font-size:30px;

    color:#34d399;

    font-weight:bold;
}

/* =========================
   BUTTON
========================= */

.place-order{

    width:100%;

    margin-top:30px;

    padding:16px;

    border:none;

    border-radius:30px;

    color:white;

    font-size:17px;

    font-weight:bold;

    cursor:pointer;

    background:
        linear-gradient(
            135deg,
            #7c3aed,
            #06b6d4
        );

    box-shadow:
        0 12px 30px
        rgba(124,58,237,.35);

    transition:.3s;
}

.place-order:hover{

    transform:translateY(-4px);

    box-shadow:
        0 18px 40px
        rgba(6,182,212,.4);
}

/* =========================
   SECURITY
========================= */

.security{

    margin-top:20px;

    padding:15px;

    border-radius:15px;

    background:
        rgba(34,197,94,.08);

    border:
        1px solid
        rgba(34,197,94,.15);

    color:#86efac;

    text-align:center;

    font-size:13px;
}

/* =========================
   BACK
========================= */

.back{

    display:inline-block;

    margin-top:25px;

    color:#94a3b8;

    text-decoration:none;
}

.back:hover{
    color:#22d3ee;
}

/* =========================
   FOOTER
========================= */

footer{

    margin-top:60px;

    padding:35px;

    text-align:center;

    border-top:
        1px solid
        rgba(255,255,255,.08);

    color:#64748b;
}

footer strong{
    color:#a78bfa;
}

/* =========================
   MOBILE
========================= */

@media(max-width:800px){

    header{

        flex-direction:column;

        gap:18px;
    }

    nav{

        flex-wrap:wrap;

        justify-content:center;

        gap:15px;
    }

    .hero h1{
        font-size:40px;
    }

    .checkout-container{

        grid-template-columns:1fr;
    }

    .summary{
        position:static;
    }

}

</style>

</head>

<body>


<!-- =========================
     HEADER
========================= -->

<header>

    <div class="logo">
        🛍️ ShopEase
    </div>

    <nav>

        <a href="index.php">
            Home
        </a>

        <a href="products.php">
            Products
        </a>

        <a href="cart.php">
            🛒 Cart
        </a>

        <a href="orders.php">
            Orders
        </a>

    </nav>

</header>


<!-- =========================
     HERO
========================= -->

<section class="hero">

    <small>
        SECURE CHECKOUT
    </small>

    <h1>
        Complete Your Order 🚀
    </h1>

    <p>
        Almost there! Enter your delivery details below.
    </p>

</section>


<!-- =========================
     CHECKOUT
========================= -->

<div class="checkout-container">


<!-- =========================
     CUSTOMER DETAILS
========================= -->

<div class="card">

    <h2>
        👤 Customer Details
    </h2>


    <form
        action="place_order.php"
        method="POST"
    >


        <div class="form-group">

            <label>
                Customer Name
            </label>

            <input
                type="text"
                name="customer_name"
                placeholder="Enter your full name"
                required
            >

        </div>


        <div class="form-group">

            <label>
                Phone Number
            </label>

            <input
                type="tel"
                name="phone"
                placeholder="Enter your phone number"
                pattern="[0-9]{10}"
                maxlength="10"
                required
            >

        </div>


        <div class="form-group">

            <label>
                Delivery Address
            </label>

            <textarea
                name="address"
                placeholder="Enter your complete delivery address"
                required
            ></textarea>

        </div>


        <!--
            DO NOT SEND TOTAL FROM BROWSER.
            place_order.php will calculate
            the total directly from database.
        -->


        <button
            type="submit"
            name="place_order"
            class="place-order"
        >

            🔒 Place Order •
            ₹<?php echo number_format($total); ?>

        </button>


    </form>


    <a
        href="cart.php"
        class="back"
    >

        ← Back to Cart

    </a>

</div>


<!-- =========================
     ORDER SUMMARY
========================= -->

<div class="card summary">

    <div class="summary-title">

        <h2>
            🧾 Order Summary
        </h2>

    </div>


<?php foreach ($cart_items as $item) { ?>

    <div class="order-item">

        <div>

            <strong>

                <?php
                echo htmlspecialchars(
                    $item['name']
                );
                ?>

            </strong>

            <p>

                Qty:
                <?php
                echo $item['quantity'];
                ?>

            </p>

        </div>

        <strong>

            ₹<?php
            echo number_format(
                $item['subtotal']
            );
            ?>

        </strong>

    </div>

<?php } ?>


    <!-- =========================
         TOTAL
    ========================= -->

    <div class="total">

        <strong>
            Total
        </strong>

        <span>

            ₹<?php
            echo number_format($total);
            ?>

        </span>

    </div>


    <!-- =========================
         SECURITY
    ========================= -->

    <div class="security">

        🔐 Your order information is securely processed.

    </div>

</div>


</div>


<!-- =========================
     FOOTER
========================= -->

<footer>

    © 2026

    <strong>
        ShopEase
    </strong>

    | Premium E-Commerce Website

</footer>


</body>

</html>