<?php

require_once "config/db.php";

$sql = "SELECT * FROM orders ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>ShopEase | Orders</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#070b1a;
    color:white;
    min-height:100vh;
}


/* HEADER */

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

.active{
    color:#22d3ee !important;
}


/* HERO */

.hero{
    padding:70px 20px 50px;

    text-align:center;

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

    background:
        linear-gradient(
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


/* DASHBOARD */

.dashboard{

    max-width:1250px;

    margin:auto;

    padding:50px 20px;
}


/* STAT CARDS */

.stats{

    display:grid;

    grid-template-columns:
        repeat(3,1fr);

    gap:20px;

    margin-bottom:35px;
}

.stat{

    padding:25px;

    border-radius:25px;

    background:
        linear-gradient(
            145deg,
            rgba(255,255,255,.09),
            rgba(255,255,255,.03)
        );

    border:1px solid rgba(255,255,255,.1);

    backdrop-filter:blur(15px);

    transition:.3s;
}

.stat:hover{

    transform:translateY(-5px);

    border-color:#7c3aed;

}

.stat-icon{

    font-size:35px;

    margin-bottom:12px;
}

.stat p{

    color:#94a3b8;

    margin-bottom:7px;
}

.stat h2{

    font-size:30px;
}


/* ORDER CARD */

.order-card{

    margin-bottom:25px;

    padding:30px;

    border-radius:28px;

    background:
        linear-gradient(
            145deg,
            rgba(255,255,255,.08),
            rgba(255,255,255,.03)
        );

    border:1px solid rgba(255,255,255,.1);

    backdrop-filter:blur(20px);

    transition:.3s;
}

.order-card:hover{

    transform:translateY(-4px);

    border-color:#22d3ee;

    box-shadow:
        0 20px 50px rgba(34,211,238,.08);
}


/* ORDER TOP */

.order-top{

    display:flex;

    justify-content:space-between;

    align-items:center;

    gap:20px;

    padding-bottom:20px;

    margin-bottom:20px;

    border-bottom:
        1px solid rgba(255,255,255,.08);
}

.order-number{

    font-size:22px;

    font-weight:bold;
}

.order-number span{

    color:#22d3ee;
}

.status{

    padding:8px 16px;

    border-radius:20px;

    background:
        rgba(34,197,94,.12);

    color:#4ade80;

    font-size:13px;

    font-weight:bold;
}


/* DETAILS */

.order-details{

    display:grid;

    grid-template-columns:
        repeat(2,1fr);

    gap:20px;
}

.detail{

    padding:17px;

    border-radius:15px;

    background:
        rgba(255,255,255,.04);
}

.detail label{

    display:block;

    color:#64748b;

    font-size:13px;

    margin-bottom:7px;
}

.detail strong{

    color:#e2e8f0;

    word-break:break-word;
}


/* AMOUNT */

.amount{

    margin-top:20px;

    padding-top:20px;

    border-top:
        1px solid rgba(255,255,255,.08);

    display:flex;

    justify-content:space-between;

    align-items:center;
}

.amount span{

    color:#94a3b8;
}

.amount strong{

    font-size:28px;

    color:#34d399;
}


/* EMPTY */

.empty{

    text-align:center;

    padding:80px 20px;

    color:#94a3b8;
}

.empty-icon{

    font-size:80px;

    margin-bottom:20px;
}

.empty h2{

    color:white;

    margin-bottom:12px;
}

.shop-btn{

    display:inline-block;

    margin-top:25px;

    padding:14px 25px;

    border-radius:30px;

    text-decoration:none;

    color:white;

    font-weight:bold;

    background:
        linear-gradient(
            135deg,
            #7c3aed,
            #06b6d4
        );
}


/* FOOTER */

footer{

    margin-top:60px;

    padding:35px;

    text-align:center;

    color:#64748b;

    border-top:
        1px solid rgba(255,255,255,.08);
}

footer strong{

    color:#a78bfa;
}


/* MOBILE */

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

    .stats{

        grid-template-columns:1fr;
    }

    .order-details{

        grid-template-columns:1fr;
    }

    .order-top{

        flex-direction:column;

        align-items:flex-start;
    }

    .amount{

        flex-direction:column;

        align-items:flex-start;

        gap:10px;
    }

}

</style>

</head>

<body>


<!-- HEADER -->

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

        <a href="orders.php"
           class="active">
            📦 Orders
        </a>

    </nav>

</header>


<!-- HERO -->

<section class="hero">

    <small>ORDER MANAGEMENT</small>

    <h1>
        All Orders 📦
    </h1>

    <p>
        Track and manage your customer orders.
    </p>

</section>


<!-- DASHBOARD -->

<div class="dashboard">


<?php

$total_orders = 0;

$total_sales = 0;

while ($order = mysqli_fetch_assoc($result)) {

    $total_orders++;

    $total_sales =
        $total_sales +
        $order['total_amount'];
}


/* Run query again */

$sql = "SELECT * FROM orders ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>


<!-- STATISTICS -->

<div class="stats">


    <div class="stat">

        <div class="stat-icon">
            📦
        </div>

        <p>
            Total Orders
        </p>

        <h2>
            <?php echo $total_orders; ?>
        </h2>

    </div>


    <div class="stat">

        <div class="stat-icon">
            💰
        </div>

        <p>
            Total Sales
        </p>

        <h2>
            ₹<?php echo number_format($total_sales); ?>
        </h2>

    </div>


    <div class="stat">

        <div class="stat-icon">
            🚀
        </div>

        <p>
            Order Status
        </p>

        <h2>
            Active
        </h2>

    </div>


</div>


<?php

if ($total_orders > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

?>


<!-- ORDER -->

<div class="order-card">


    <div class="order-top">

        <div class="order-number">

            Order
            <span>
                #<?php echo $row['id']; ?>
            </span>

        </div>


        <div class="status">

            ✓ Confirmed

        </div>

    </div>


    <div class="order-details">


        <div class="detail">

            <label>
                CUSTOMER
            </label>

            <strong>
                <?php
                echo htmlspecialchars(
                    $row['customer_name']
                );
                ?>
            </strong>

        </div>


        <div class="detail">

            <label>
                PHONE
            </label>

            <strong>
                <?php
                echo htmlspecialchars(
                    $row['phone']
                );
                ?>
            </strong>

        </div>


        <div class="detail">

            <label>
                DELIVERY ADDRESS
            </label>

            <strong>
                <?php
                echo htmlspecialchars(
                    $row['address']
                );
                ?>
            </strong>

        </div>


        <div class="detail">

            <label>
                ORDER DATE
            </label>

            <strong>
                <?php
                echo $row['created_at'];
                ?>
            </strong>

        </div>


    </div>


    <div class="amount">

        <span>
            Order Total
        </span>

        <strong>
            ₹<?php
            echo number_format(
                $row['total_amount'],
                2
            );
            ?>
        </strong>

    </div>


</div>


<?php

    }

} else {

?>


<!-- NO ORDERS -->

<div class="empty">

    <div class="empty-icon">
        📦
    </div>

    <h2>
        No Orders Yet
    </h2>

    <p>
        Your orders will appear here after checkout.
    </p>

    <a
        href="products.php"
        class="shop-btn"
    >
        Start Shopping →
    </a>

</div>


<?php

}

?>


</div>


<!-- FOOTER -->

<footer>

    © 2026
    <strong>ShopEase</strong>
    | Premium E-Commerce Website

</footer>


</body>

</html>