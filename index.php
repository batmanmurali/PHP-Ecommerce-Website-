<?php
require_once "config/db.php";

$sql = "SELECT * FROM products ORDER BY id DESC LIMIT 3";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>ShopEase | Online Shopping</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

html{
    scroll-behavior:smooth;
}

body{
    background:#070b1a;
    color:white;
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

    background:rgba(7,11,26,.82);
    backdrop-filter:blur(20px);

    border-bottom:1px solid rgba(255,255,255,.1);
}

.logo{
    font-size:28px;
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
    align-items:center;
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

.cart-btn{
    padding:10px 18px;

    border-radius:25px;

    background:
        linear-gradient(
            135deg,
            #7c3aed,
            #06b6d4
        );

    color:white !important;
}


/* HERO */

.hero{
    min-height:700px;

    display:flex;
    align-items:center;

    padding:80px 7%;

    position:relative;
    overflow:hidden;

    background:
        radial-gradient(
            circle at 80% 30%,
            #312e81,
            transparent 35%
        ),
        radial-gradient(
            circle at 20% 80%,
            #164e63,
            transparent 30%
        ),
        #070b1a;
}

.hero-content{
    max-width:700px;
    position:relative;
    z-index:2;
}

.badge{
    display:inline-block;

    padding:9px 17px;

    border-radius:30px;

    background:rgba(34,211,238,.1);

    border:1px solid rgba(34,211,238,.3);

    color:#22d3ee;

    font-size:13px;

    font-weight:bold;

    letter-spacing:2px;

    margin-bottom:25px;
}

.hero h1{
    font-size:75px;

    line-height:1.05;

    margin-bottom:25px;

    background:
        linear-gradient(
            90deg,
            #ffffff,
            #a78bfa,
            #22d3ee
        );

    -webkit-background-clip:text;

    color:transparent;
}

.hero p{
    color:#94a3b8;

    font-size:20px;

    line-height:1.7;

    max-width:600px;
}

.hero-buttons{
    display:flex;

    gap:18px;

    margin-top:35px;

    flex-wrap:wrap;
}

.primary-btn,
.secondary-btn{
    padding:16px 28px;

    border-radius:30px;

    text-decoration:none;

    font-weight:bold;

    transition:.3s;
}

.primary-btn{
    color:white;

    background:
        linear-gradient(
            135deg,
            #7c3aed,
            #06b6d4
        );

    box-shadow:
        0 15px 40px rgba(124,58,237,.35);
}

.secondary-btn{
    color:#e2e8f0;

    border:1px solid rgba(255,255,255,.15);

    background:rgba(255,255,255,.05);
}

.primary-btn:hover,
.secondary-btn:hover{
    transform:translateY(-5px);
}


/* FLOATING PRODUCT */

.hero-product{
    position:absolute;

    right:8%;

    width:360px;
    height:360px;

    border-radius:50%;

    display:flex;

    justify-content:center;
    align-items:center;

    background:
        radial-gradient(
            circle,
            rgba(124,58,237,.35),
            rgba(6,182,212,.08),
            transparent 70%
        );

    font-size:170px;

    animation:float 4s ease-in-out infinite;
}

@keyframes float{

    0%,100%{
        transform:translateY(0);
    }

    50%{
        transform:translateY(-20px);
    }
}


/* STATS */

.stats{
    display:grid;

    grid-template-columns:
        repeat(4,1fr);

    gap:20px;

    padding:40px 7%;

    background:#0a1024;
}

.stat{
    text-align:center;

    padding:25px;

    border-radius:20px;

    background:rgba(255,255,255,.04);

    border:1px solid rgba(255,255,255,.08);
}

.stat h2{
    font-size:32px;

    color:#22d3ee;

    margin-bottom:7px;
}

.stat p{
    color:#94a3b8;
}


/* SECTION */

.section{
    padding:90px 7%;
}

.section-heading{
    text-align:center;

    margin-bottom:50px;
}

.section-heading small{
    color:#22d3ee;

    letter-spacing:4px;

    font-weight:bold;
}

.section-heading h2{
    font-size:45px;

    margin:15px 0;
}

.section-heading p{
    color:#94a3b8;

    font-size:17px;
}


/* FEATURES */

.features{
    display:grid;

    grid-template-columns:
        repeat(3,1fr);

    gap:25px;
}

.feature{
    padding:35px;

    border-radius:25px;

    background:
        linear-gradient(
            145deg,
            rgba(255,255,255,.08),
            rgba(255,255,255,.03)
        );

    border:1px solid rgba(255,255,255,.1);

    transition:.3s;
}

.feature:hover{
    transform:translateY(-8px);

    border-color:#7c3aed;

    box-shadow:
        0 20px 50px rgba(124,58,237,.15);
}

.feature-icon{
    font-size:45px;

    margin-bottom:20px;
}

.feature h3{
    font-size:23px;

    margin-bottom:12px;
}

.feature p{
    color:#94a3b8;

    line-height:1.6;
}


/* PRODUCTS */

.products{
    display:grid;

    grid-template-columns:
        repeat(3,1fr);

    gap:25px;
}

.product{
    overflow:hidden;

    border-radius:25px;

    background:
        linear-gradient(
            145deg,
            rgba(255,255,255,.09),
            rgba(255,255,255,.03)
        );

    border:1px solid rgba(255,255,255,.1);

    transition:.3s;
}

.product:hover{
    transform:translateY(-8px);

    border-color:#22d3ee;
}

.product-image{
    height:230px;

    display:flex;

    justify-content:center;

    align-items:center;

    background:
        radial-gradient(
            circle,
            #312e81,
            #111827
        );

    font-size:90px;
}

.product-image img{
    width:100%;
    height:100%;

    object-fit:cover;
}

.product-info{
    padding:25px;
}

.product-info h3{
    font-size:23px;

    margin-bottom:10px;
}

.product-info p{
    color:#94a3b8;

    margin-bottom:15px;
}

.product-price{
    color:#34d399;

    font-size:22px;

    font-weight:bold;
}

.view-btn{
    display:inline-block;

    margin-top:20px;

    padding:11px 20px;

    border-radius:25px;

    color:white;

    text-decoration:none;

    background:
        linear-gradient(
            135deg,
            #7c3aed,
            #06b6d4
        );
}


/* CTA */

.cta{
    margin:40px 7% 90px;

    padding:70px 40px;

    text-align:center;

    border-radius:35px;

    background:
        radial-gradient(
            circle at center,
            #312e81,
            #111827
        );

    border:1px solid rgba(255,255,255,.12);
}

.cta h2{
    font-size:45px;

    margin-bottom:15px;
}

.cta p{
    color:#94a3b8;

    margin-bottom:30px;

    font-size:18px;
}


/* FOOTER */

footer{
    padding:60px 7% 30px;

    background:#050817;

    border-top:
        1px solid rgba(255,255,255,.08);
}

.footer-content{
    display:grid;

    grid-template-columns:
        2fr 1fr 1fr;

    gap:50px;

    margin-bottom:40px;
}

.footer h3{
    margin-bottom:15px;
}

.footer p,
.footer a{
    color:#64748b;

    line-height:2;

    text-decoration:none;
}

.footer a:hover{
    color:#22d3ee;
}

.copyright{
    text-align:center;

    padding-top:25px;

    border-top:
        1px solid rgba(255,255,255,.08);

    color:#475569;
}


/* MOBILE */

@media(max-width:900px){

    header{
        flex-direction:column;
        gap:18px;
    }

    nav{
        flex-wrap:wrap;
        justify-content:center;
    }

    .hero{
        text-align:center;
        justify-content:center;
    }

    .hero h1{
        font-size:50px;
    }

    .hero p{
        margin:auto;
    }

    .hero-buttons{
        justify-content:center;
    }

    .hero-product{
        opacity:.15;
        right:50%;
        transform:translateX(50%);
    }

    .stats{
        grid-template-columns:
            repeat(2,1fr);
    }

    .features,
    .products{
        grid-template-columns:1fr;
    }

    .footer-content{
        grid-template-columns:1fr;
    }

}

@media(max-width:500px){

    .hero h1{
        font-size:40px;
    }

    .stats{
        grid-template-columns:1fr;
    }

    .section-heading h2{
        font-size:35px;
    }

    .cta h2{
        font-size:32px;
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

        <a href="orders.php">
            Orders
        </a>

        <a href="cart.php" class="cart-btn">
            🛒 Cart
        </a>

    </nav>

</header>


<!-- HERO -->

<section class="hero">

    <div class="hero-content">

        <span class="badge">
            ✨ NEXT GENERATION SHOPPING
        </span>

        <h1>
            Shop Smart.<br>
            Live Better.
        </h1>

        <p>
            Discover premium products, amazing deals
            and a seamless shopping experience —
            all in one place.
        </p>

        <div class="hero-buttons">

            <a
                href="products.php"
                class="primary-btn"
            >
                🛍 Explore Products →
            </a>

            <a
                href="#features"
                class="secondary-btn"
            >
                Discover More
            </a>

        </div>

    </div>


    <div class="hero-product">
        🛍️
    </div>

</section>


<!-- STATS -->

<section class="stats">

    <div class="stat">

        <h2>
            100+
        </h2>

        <p>
            Products
        </p>

    </div>


    <div class="stat">

        <h2>
            24/7
        </h2>

        <p>
            Shopping
        </p>

    </div>


    <div class="stat">

        <h2>
            100%
        </h2>

        <p>
            Secure
        </p>

    </div>


    <div class="stat">

        <h2>
            ⚡
        </h2>

        <p>
            Fast Experience
        </p>

    </div>

</section>


<!-- FEATURES -->

<section
    class="section"
    id="features"
>

    <div class="section-heading">

        <small>
            WHY CHOOSE US
        </small>

        <h2>
            Shopping Made Better
        </h2>

        <p>
            Everything you need for a modern
            online shopping experience.
        </p>

    </div>


    <div class="features">


        <div class="feature">

            <div class="feature-icon">
                🚀
            </div>

            <h3>
                Fast Shopping
            </h3>

            <p>
                Browse products and add them
                to your cart quickly and easily.
            </p>

        </div>


        <div class="feature">

            <div class="feature-icon">
                🔐
            </div>

            <h3>
                Secure Checkout
            </h3>

            <p>
                Your customer and order information
                is securely processed.
            </p>

        </div>


        <div class="feature">

            <div class="feature-icon">
                💎
            </div>

            <h3>
                Premium Experience
            </h3>

            <p>
                Enjoy a beautiful, responsive and
                modern shopping interface.
            </p>

        </div>


    </div>

</section>


<!-- PRODUCTS -->

<section class="section">

    <div class="section-heading">

        <small>
            TRENDING NOW
        </small>

        <h2>
            Featured Products
        </h2>

        <p>
            Check out some of our latest products.
        </p>

    </div>


    <div class="products">


<?php

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

?>


        <div class="product">


            <div class="product-image">

                <?php if(!empty($row['image'])) { ?>

                    <img
                        src="<?php echo $row['image']; ?>"
                        alt="<?php echo $row['name']; ?>"
                    >

                <?php } else { ?>

                    🛍️

                <?php } ?>

            </div>


            <div class="product-info">

                <h3>
                    <?php echo $row['name']; ?>
                </h3>

                <p>
                    <?php echo $row['description']; ?>
                </p>

                <div class="product-price">

                    ₹<?php
                    echo number_format($row['price']);
                    ?>

                </div>


                <a
                    href="products.php"
                    class="view-btn"
                >
                    View Product →
                </a>

            </div>


        </div>


<?php

    }

} else {

?>


        <div class="product">

            <div class="product-image">
                🛍️
            </div>

            <div class="product-info">

                <h3>
                    Products Coming Soon
                </h3>

                <p>
                    Add products from your
                    admin/database.
                </p>

            </div>

        </div>


<?php

}

?>


    </div>

</section>


<!-- CTA -->

<section class="cta">

    <h2>
        Ready to Start Shopping? 🚀
    </h2>

    <p>
        Explore our products and find something
        amazing today.
    </p>

    <a
        href="products.php"
        class="primary-btn"
    >
        Start Shopping →
    </a>

</section>


<!-- FOOTER -->

<footer>

    <div class="footer-content">


        <div>

            <h3>
                🛍️ ShopEase
            </h3>

            <p>
                Your modern destination for
                simple, secure and smart shopping.
            </p>

        </div>


        <div>

            <h3>
                Quick Links
            </h3>

            <p>
                <a href="index.php">
                    Home
                </a>
            </p>

            <p>
                <a href="products.php">
                    Products
                </a>
            </p>

            <p>
                <a href="cart.php">
                    Cart
                </a>
            </p>

        </div>


        <div>

            <h3>
                Account
            </h3>

            <p>
                <a href="orders.php">
                    My Orders
                </a>
            </p>

            <p>
                <a href="checkout.php">
                    Checkout
                </a>
            </p>

        </div>


    </div>


    <div class="copyright">

        © 2026
        <strong>ShopEase</strong>
        | Built with PHP + MySQL

    </div>

</footer>


</body>

</html>