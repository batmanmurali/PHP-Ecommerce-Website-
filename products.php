<?php

require_once "config/db.php";


/* =========================
   SEARCH
========================= */

$search = "";

if (isset($_GET['search'])) {

    $search = trim($_GET['search']);

}


/* =========================
   SEARCH PRODUCTS
========================= */

if ($search != "") {

    $searchTerm = "%" . $search . "%";

    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM products
         WHERE name LIKE ?
         OR description LIKE ?
         OR category LIKE ?
         ORDER BY id DESC"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $searchTerm,
        $searchTerm,
        $searchTerm
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

} else {

    /* =========================
       ALL PRODUCTS
    ========================= */

    $sql = "
        SELECT *
        FROM products
        ORDER BY id DESC
    ";

    $result = mysqli_query($conn, $sql);

}


/* =========================
   CART COUNT
========================= */

$cart_count = 0;

$count_sql = "
    SELECT COALESCE(SUM(quantity), 0) AS total
    FROM cart
";

$count_result = mysqli_query(
    $conn,
    $count_sql
);

if ($count_result) {

    $count_row =
        mysqli_fetch_assoc($count_result);

    $cart_count =
        (int)$count_row['total'];

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>ShopEase - Products</title>


<style>

/* =========================
   RESET
========================= */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, Helvetica, sans-serif;
    background: #f5f7fb;
    color: #172033;
}


/* =========================
   NAVBAR
========================= */

.navbar {

    width: 100%;

    background: #ffffff;

    padding: 18px 6%;

    display: flex;

    align-items: center;

    justify-content: space-between;

    box-shadow: 0 2px 15px rgba(0,0,0,0.08);

    position: sticky;

    top: 0;

    z-index: 1000;
}

.logo {

    font-size: 28px;

    font-weight: bold;

    color: #6c3df4;
}

.nav-links {

    display: flex;

    gap: 25px;

    align-items: center;
}

.nav-links a {

    text-decoration: none;

    color: #333;

    font-weight: 600;

    transition: 0.3s;
}

.nav-links a:hover {

    color: #6c3df4;
}

.cart-link {

    background: #6c3df4;

    color: white !important;

    padding: 10px 18px;

    border-radius: 25px;
}


/* CART COUNT */

.cart-count {

    background: #ff4757;

    color: white;

    padding: 3px 8px;

    border-radius: 20px;

    font-size: 12px;

    margin-left: 5px;
}


/* =========================
   HERO
========================= */

.hero {

    background:
        linear-gradient(
            135deg,
            #6c3df4,
            #00bcd4
        );

    padding: 70px 6%;

    color: white;

    text-align: center;
}

.hero h1 {

    font-size: 50px;

    margin-bottom: 15px;
}

.hero p {

    font-size: 18px;

    opacity: 0.9;
}


/* =========================
   SEARCH
========================= */

.search-area {

    max-width: 900px;

    margin: -30px auto 50px;

    padding: 0 20px;

    position: relative;
}

.search-form {

    background: white;

    padding: 12px;

    border-radius: 50px;

    display: flex;

    box-shadow:
        0 10px 35px rgba(0,0,0,0.15);
}

.search-form input {

    flex: 1;

    border: none;

    outline: none;

    padding: 15px 20px;

    font-size: 16px;

    border-radius: 40px;
}

.search-form button {

    border: none;

    background: #6c3df4;

    color: white;

    padding: 0 30px;

    border-radius: 40px;

    font-size: 16px;

    font-weight: bold;

    cursor: pointer;
}

.search-form button:hover {

    background: #5424d6;
}


/* =========================
   MAIN
========================= */

.container {

    width: 88%;

    max-width: 1400px;

    margin: auto;
}

.section-title {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 30px;
}

.section-title h2 {

    font-size: 32px;
}

.section-title span {

    color: #777;
}


/* =========================
   PRODUCT GRID
========================= */

.product-grid {

    display: grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap: 25px;

    padding-bottom: 80px;
}


/* =========================
   PRODUCT CARD
========================= */

.product-card {

    background: white;

    border-radius: 18px;

    overflow: hidden;

    box-shadow:
        0 5px 20px rgba(0,0,0,0.07);

    transition: 0.3s;

    position: relative;
}

.product-card:hover {

    transform: translateY(-8px);

    box-shadow:
        0 15px 35px rgba(0,0,0,0.15);
}


/* =========================
   IMAGE
========================= */

.product-image {

    height: 240px;

    background: #f1f3f8;

    display: flex;

    justify-content: center;

    align-items: center;

    overflow: hidden;
}

.product-image img {

    width: 100%;

    height: 100%;

    object-fit: cover;

    transition: 0.4s;
}

.product-card:hover
.product-image img {

    transform: scale(1.08);
}

.no-image {

    font-size: 80px;
}


/* =========================
   PRODUCT INFO
========================= */

.product-info {

    padding: 20px;
}

.product-category {

    color: #6c3df4;

    font-size: 13px;

    font-weight: bold;

    text-transform: uppercase;

    margin-bottom: 8px;
}

.product-name {

    font-size: 20px;

    margin-bottom: 8px;
}

.product-description {

    color: #777;

    font-size: 14px;

    line-height: 1.5;

    min-height: 42px;

    margin-bottom: 12px;
}


/* =========================
   RATING
========================= */

.rating {

    color: #f5a623;

    font-size: 14px;

    margin-bottom: 12px;
}


/* =========================
   PRICE
========================= */

.price-row {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 18px;
}

.price {

    font-size: 23px;

    font-weight: bold;

    color: #172033;
}


/* =========================
   ADD CART
========================= */

.add-cart {

    width: 100%;

    border: none;

    padding: 13px;

    border-radius: 10px;

    background:
        linear-gradient(
            135deg,
            #6c3df4,
            #8b5cf6
        );

    color: white;

    font-size: 15px;

    font-weight: bold;

    cursor: pointer;

    transition: 0.3s;
}

.add-cart:hover {

    background:
        linear-gradient(
            135deg,
            #5424d6,
            #6c3df4
        );

    transform: scale(1.02);
}


/* ADDED */

.add-cart.added {

    background:
        linear-gradient(
            135deg,
            #00b894,
            #00cec9
        );

    cursor: default;
}


/* LOADING */

.add-cart.loading {

    opacity: 0.7;

    cursor: wait;
}


/* =========================
   TOAST
========================= */

#toast {

    position: fixed;

    right: 25px;

    bottom: 25px;

    background:
        linear-gradient(
            135deg,
            #00b894,
            #00cec9
        );

    color: white;

    padding: 16px 25px;

    border-radius: 12px;

    font-weight: bold;

    box-shadow:
        0 10px 30px rgba(0,0,0,0.2);

    transform: translateY(120px);

    opacity: 0;

    transition: 0.4s;

    z-index: 9999;
}

#toast.show {

    transform: translateY(0);

    opacity: 1;
}


/* =========================
   NO PRODUCTS
========================= */

.no-products {

    grid-column: 1 / -1;

    text-align: center;

    padding: 80px;

    background: white;

    border-radius: 20px;

    color: #777;

    font-size: 20px;
}


/* =========================
   FOOTER
========================= */

footer {

    background: #172033;

    color: white;

    text-align: center;

    padding: 30px;

    margin-top: 30px;
}


/* =========================
   RESPONSIVE
========================= */

@media(max-width:1100px) {

    .product-grid {

        grid-template-columns:
            repeat(3, 1fr);
    }
}

@media(max-width:800px) {

    .product-grid {

        grid-template-columns:
            repeat(2, 1fr);
    }

    .nav-links {

        gap: 10px;
    }

    .hero h1 {

        font-size: 38px;
    }
}

@media(max-width:550px) {

    .product-grid {

        grid-template-columns: 1fr;
    }

    .navbar {

        flex-direction: column;

        gap: 15px;
    }

    .search-form button {

        padding: 0 18px;
    }
}

</style>

</head>


<body>


<!-- =========================
     NAVBAR
========================= -->

<nav class="navbar">

    <div class="logo">

        🛍️ ShopEase

    </div>


    <div class="nav-links">

        <a href="index.php">
            Home
        </a>

        <a href="products.php">
            Products
        </a>

        <a href="orders.php">
            Orders
        </a>

        <a href="cart.php"
           class="cart-link">

            🛒 Cart

            <span
                id="cartCount"
                class="cart-count">

                <?php
                echo $cart_count;
                ?>

            </span>

        </a>

    </div>

</nav>


<!-- =========================
     HERO
========================= -->

<section class="hero">

    <h1>
        Discover Amazing Products
    </h1>

    <p>
        Shop your favourite products
        at the best prices.
    </p>

</section>


<!-- =========================
     SEARCH
========================= -->

<div class="search-area">

    <form
        method="GET"
        action="products.php"
        class="search-form"
    >

        <input
            type="text"
            name="search"
            placeholder="🔍 Search mobiles, laptops, electronics..."
            value="<?php
            echo htmlspecialchars($search);
            ?>"
        >

        <button type="submit">

            Search

        </button>

    </form>

</div>


<!-- =========================
     PRODUCTS
========================= -->

<div class="container">


    <div class="section-title">

        <h2>
            All Products
        </h2>

        <span>

            <?php

            echo mysqli_num_rows($result);

            ?>

            Products

        </span>

    </div>


    <div class="product-grid">


<?php

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

?>


        <!-- PRODUCT CARD -->

        <div class="product-card">


            <!-- IMAGE -->

            <div class="product-image">

                <?php

                if (!empty($row['image'])) {

                ?>

                    <img
                        src="<?php
                        echo htmlspecialchars(
                            $row['image']
                        );
                        ?>"
                        alt="<?php
                        echo htmlspecialchars(
                            $row['name']
                        );
                        ?>"
                        onerror="
                            this.style.display='none';
                            this.nextElementSibling.style.display='block';
                        "
                    >

                    <div
                        class="no-image"
                        style="display:none;"
                    >
                        🛍️
                    </div>

                <?php

                } else {

                ?>

                    <div class="no-image">
                        🛍️
                    </div>

                <?php

                }

                ?>

            </div>


            <!-- PRODUCT INFO -->

            <div class="product-info">


                <div class="product-category">

                    <?php

                    echo htmlspecialchars(
                        $row['category']
                    );

                    ?>

                </div>


                <h3 class="product-name">

                    <?php

                    echo htmlspecialchars(
                        $row['name']
                    );

                    ?>

                </h3>


                <p class="product-description">

                    <?php

                    echo htmlspecialchars(
                        $row['description']
                    );

                    ?>

                </p>


                <div class="rating">

                    ⭐⭐⭐⭐⭐

                    <span style="color:#999;">
                        4.5
                    </span>

                </div>


                <div class="price-row">

                    <div class="price">

                        ₹<?php

                        echo number_format(
                            $row['price']
                        );

                        ?>

                    </div>

                </div>


                <!-- ADD TO CART -->

                <button
                    type="button"
                    class="add-cart"
                    data-id="<?php
                    echo $row['id'];
                    ?>"
                    onclick="addToCart(this)"
                >

                    🛒 Add to Cart

                </button>


            </div>


        </div>


<?php

    }

} else {

?>


        <div class="no-products">

            😔

            <br><br>

            No products found.

            <?php

            if ($search != "") {

                echo "Try another search.";

            }

            ?>

        </div>


<?php

}

?>


    </div>

</div>


<!-- =========================
     TOAST
========================= -->

<div id="toast">

    ✅ Product added to cart!

</div>


<!-- =========================
     FOOTER
========================= -->

<footer>

    🛍️ ShopEase

    <br><br>

    © 2026 ShopEase.
    All Rights Reserved.

</footer>


<!-- =========================
     JAVASCRIPT
========================= -->

<script>


function addToCart(button) {


    /* =========================
       GET PRODUCT ID
    ========================= */

    const productId =
        button.getAttribute("data-id");


    /* =========================
       PREVENT DOUBLE CLICK
    ========================= */

    if (button.classList.contains("loading")) {

        return;

    }


    /* =========================
       LOADING
    ========================= */

    button.classList.add("loading");

    button.disabled = true;

    button.innerHTML =
        "⏳ Adding...";


    /* =========================
       AJAX
    ========================= */

    fetch(
        "add_to_cart.php",
        {

            method: "POST",

            headers: {

                "Content-Type":
                    "application/x-www-form-urlencoded"

            },

            body:
                "product_id=" +
                encodeURIComponent(productId)

        }
    )


    /* =========================
       READ JSON
    ========================= */

    .then(response => {

        return response.json();

    })


    /* =========================
       RESPONSE
    ========================= */

    .then(data => {


        console.log(
            "Server Response:",
            data
        );


        /* =========================
           SUCCESS
        ========================= */

        if (data.success) {


            button.classList.remove(
                "loading"
            );


            button.classList.add(
                "added"
            );


            button.innerHTML =
                "✅ Added to Cart";


            button.disabled = true;


            /* =========================
               UPDATE CART COUNT
            ========================= */

            const cartCount =
                document.getElementById(
                    "cartCount"
                );


            if (cartCount) {

                cartCount.innerText =
                    data.cart_count;

            }


            /* =========================
               TOAST
            ========================= */

            showToast(
                "✅ Product added to cart"
            );


            /* =========================
               RESET BUTTON
            ========================= */

            setTimeout(() => {


                button.classList.remove(
                    "added"
                );


                button.disabled = false;


                button.innerHTML =
                    "🛒 Add to Cart";


            }, 2000);


        }


        /* =========================
           ERROR
        ========================= */

        else {


            button.classList.remove(
                "loading"
            );


            button.disabled = false;


            button.innerHTML =
                "🛒 Add to Cart";


            showToast(
                "❌ " +
                (
                    data.message ||
                    "Failed to add product"
                )
            );

        }


    })


    /* =========================
       FETCH ERROR
    ========================= */

    .catch(error => {


        console.error(
            "Add To Cart Error:",
            error
        );


        button.classList.remove(
            "loading"
        );


        button.disabled = false;


        button.innerHTML =
            "🛒 Add to Cart";


        showToast(
            "❌ Server response error"
        );


    });

}


/* =========================
   TOAST
========================= */

function showToast(message) {


    const toast =
        document.getElementById(
            "toast"
        );


    toast.innerText =
        message;


    toast.classList.add(
        "show"
    );


    setTimeout(() => {


        toast.classList.remove(
            "show"
        );


    }, 2500);

}


</script>


</body>

</html>