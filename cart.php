<?php

require_once "config/db.php";

session_start();

/* =========================================================
   AJAX CART ACTION
========================================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["ajax_action"])) {

    header("Content-Type: application/json");

    $cart_id = isset($_POST["cart_id"])
        ? (int) $_POST["cart_id"]
        : 0;

    $action = $_POST["ajax_action"] ?? "";

    if ($cart_id <= 0) {

        echo json_encode([
            "success" => false,
            "message" => "Invalid cart ID"
        ]);

        exit;
    }


    /* =====================================================
       GET CURRENT CART ITEM
    ===================================================== */

    $check = mysqli_prepare(
        $conn,
        "SELECT quantity
         FROM cart
         WHERE id = ?"
    );

    if (!$check) {

        echo json_encode([
            "success" => false,
            "message" => mysqli_error($conn)
        ]);

        exit;
    }

    mysqli_stmt_bind_param(
        $check,
        "i",
        $cart_id
    );

    mysqli_stmt_execute($check);

    $result = mysqli_stmt_get_result($check);

    if (mysqli_num_rows($result) === 0) {

        mysqli_stmt_close($check);

        echo json_encode([
            "success" => false,
            "message" => "Cart item not found"
        ]);

        exit;
    }

    $item = mysqli_fetch_assoc($result);

    $current_quantity = (int) $item["quantity"];

    mysqli_stmt_close($check);


    /* =====================================================
       INCREASE
    ===================================================== */

    if ($action === "increase") {

        $new_quantity = $current_quantity + 1;

        $update = mysqli_prepare(
            $conn,
            "UPDATE cart
             SET quantity = ?
             WHERE id = ?"
        );

        if (!$update) {

            echo json_encode([
                "success" => false,
                "message" => mysqli_error($conn)
            ]);

            exit;
        }

        mysqli_stmt_bind_param(
            $update,
            "ii",
            $new_quantity,
            $cart_id
        );

        mysqli_stmt_execute($update);

        mysqli_stmt_close($update);
    }


    /* =====================================================
       DECREASE
    ===================================================== */

    elseif ($action === "decrease") {

        if ($current_quantity > 1) {

            $new_quantity =
                $current_quantity - 1;

            $update = mysqli_prepare(
                $conn,
                "UPDATE cart
                 SET quantity = ?
                 WHERE id = ?"
            );

            if (!$update) {

                echo json_encode([
                    "success" => false,
                    "message" => mysqli_error($conn)
                ]);

                exit;
            }

            mysqli_stmt_bind_param(
                $update,
                "ii",
                $new_quantity,
                $cart_id
            );

            mysqli_stmt_execute($update);

            mysqli_stmt_close($update);

        } else {

            /* Quantity is 1 → delete product */

            $delete = mysqli_prepare(
                $conn,
                "DELETE FROM cart
                 WHERE id = ?"
            );

            if (!$delete) {

                echo json_encode([
                    "success" => false,
                    "message" => mysqli_error($conn)
                ]);

                exit;
            }

            mysqli_stmt_bind_param(
                $delete,
                "i",
                $cart_id
            );

            mysqli_stmt_execute($delete);

            mysqli_stmt_close($delete);

            echo json_encode([
                "success" => true,
                "deleted" => true,
                "cart_id" => $cart_id
            ]);

            exit;
        }
    }


    /* =====================================================
       REMOVE
       
       REMOVE = quantity குறையும்.
       quantity = 1 என்றால் product delete ஆகும்.
    ===================================================== */

    elseif ($action === "remove") {

        if ($current_quantity > 1) {

            $new_quantity =
                $current_quantity - 1;

            $update = mysqli_prepare(
                $conn,
                "UPDATE cart
                 SET quantity = ?
                 WHERE id = ?"
            );

            if (!$update) {

                echo json_encode([
                    "success" => false,
                    "message" => mysqli_error($conn)
                ]);

                exit;
            }

            mysqli_stmt_bind_param(
                $update,
                "ii",
                $new_quantity,
                $cart_id
            );

            mysqli_stmt_execute($update);

            mysqli_stmt_close($update);

        } else {

            $delete = mysqli_prepare(
                $conn,
                "DELETE FROM cart
                 WHERE id = ?"
            );

            if (!$delete) {

                echo json_encode([
                    "success" => false,
                    "message" => mysqli_error($conn)
                ]);

                exit;
            }

            mysqli_stmt_bind_param(
                $delete,
                "i",
                $cart_id
            );

            mysqli_stmt_execute($delete);

            mysqli_stmt_close($delete);

            echo json_encode([
                "success" => true,
                "deleted" => true,
                "cart_id" => $cart_id
            ]);

            exit;
        }
    }


    else {

        echo json_encode([
            "success" => false,
            "message" => "Invalid action"
        ]);

        exit;
    }


    /* =====================================================
       GET UPDATED CART ITEM
    ===================================================== */

    $get_item = mysqli_prepare(
        $conn,
        "SELECT
            c.quantity,
            p.price
         FROM cart AS c
         INNER JOIN products AS p
            ON c.product_id = p.id
         WHERE c.id = ?"
    );

    mysqli_stmt_bind_param(
        $get_item,
        "i",
        $cart_id
    );

    mysqli_stmt_execute($get_item);

    $item_result =
        mysqli_stmt_get_result($get_item);

    $updated_item =
        mysqli_fetch_assoc($item_result);

    mysqli_stmt_close($get_item);


    $quantity =
        (int) $updated_item["quantity"];

    $price =
        (float) $updated_item["price"];

    $item_total =
        $price * $quantity;


    /* =====================================================
       GET CART TOTAL
    ===================================================== */

    $total_query = mysqli_query(
        $conn,
        "SELECT
            COALESCE(
                SUM(
                    c.quantity * p.price
                ),
                0
            ) AS cart_total,

            COALESCE(
                SUM(c.quantity),
                0
            ) AS total_items

         FROM cart AS c

         INNER JOIN products AS p
            ON c.product_id = p.id"
    );


    $total_data =
        mysqli_fetch_assoc($total_query);


    echo json_encode([
        "success" => true,
        "deleted" => false,
        "cart_id" => $cart_id,
        "quantity" => $quantity,
        "item_total" => number_format(
            $item_total,
            2
        ),
        "cart_total" => number_format(
            (float) $total_data["cart_total"],
            2
        ),
        "total_items" =>
            (int) $total_data["total_items"]
    ]);

    exit;
}


/* =========================================================
   LOAD CART PRODUCTS
========================================================= */

$sql = "
    SELECT
        c.id AS cart_id,
        c.product_id,
        c.quantity,
        p.name,
        p.description,
        p.category,
        p.price,
        p.image

    FROM cart AS c

    INNER JOIN products AS p
        ON c.product_id = p.id

    ORDER BY c.id DESC
";


$result = mysqli_query(
    $conn,
    $sql
);


if (!$result) {

    die(
        "Cart loading failed: " .
        mysqli_error($conn)
    );
}


/* =========================================================
   CART TOTAL
========================================================= */

$cart_total = 0;

$total_items = 0;

$cart_items = [];


while ($row = mysqli_fetch_assoc($result)) {

    $row["cart_id"] =
        (int) $row["cart_id"];

    $row["product_id"] =
        (int) $row["product_id"];

    $row["quantity"] =
        (int) $row["quantity"];

    $row["price"] =
        (float) $row["price"];


    if ($row["quantity"] < 1) {

        $row["quantity"] = 1;
    }


    $row["item_total"] =
        $row["price"] *
        $row["quantity"];


    $cart_total +=
        $row["item_total"];


    $total_items +=
        $row["quantity"];


    $cart_items[] =
        $row;
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>ShopEase | Cart</title>


<style>

/* =========================================================
   RESET
========================================================= */

* {

    margin: 0;

    padding: 0;

    box-sizing: border-box;

    font-family:
        Arial,
        Helvetica,
        sans-serif;
}


/* =========================================================
   BODY
========================================================= */

body {

    background:
        linear-gradient(
            135deg,
            #f5f7ff,
            #eef7ff
        );

    color: #172033;

    min-height: 100vh;
}


/* =========================================================
   NAVBAR
========================================================= */

.navbar {

    width: 100%;

    background: white;

    padding: 18px 6%;

    display: flex;

    align-items: center;

    justify-content: space-between;

    box-shadow:
        0 3px 20px
        rgba(0,0,0,.08);

    position: sticky;

    top: 0;

    z-index: 1000;
}


.logo {

    font-size: 28px;

    font-weight: 900;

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

    font-weight: 700;

    transition: .3s;
}


.nav-links a:hover {

    color: #6c3df4;
}


.cart-link {

    background:
        linear-gradient(
            135deg,
            #6c3df4,
            #00bcd4
        );

    color: white !important;

    padding: 11px 20px;

    border-radius: 30px;
}


/* =========================================================
   HERO
========================================================= */

.hero {

    background:
        linear-gradient(
            135deg,
            #6c3df4,
            #00bcd4
        );

    color: white;

    text-align: center;

    padding: 65px 20px;
}


.hero h1 {

    font-size: 48px;

    margin-bottom: 12px;
}


.hero p {

    font-size: 18px;

    opacity: .9;
}


/* =========================================================
   CONTAINER
========================================================= */

.container {

    width: 90%;

    max-width: 1400px;

    margin: 50px auto;
}


/* =========================================================
   CART LAYOUT
========================================================= */

.cart-layout {

    display: grid;

    grid-template-columns:
        2fr 1fr;

    gap: 30px;

    align-items: start;
}


.cart-items {

    display: flex;

    flex-direction: column;

    gap: 20px;
}


/* =========================================================
   CART CARD
========================================================= */

.cart-card {

    background: white;

    border-radius: 20px;

    padding: 20px;

    display: grid;

    grid-template-columns:
        130px 1fr auto;

    gap: 20px;

    align-items: center;

    box-shadow:
        0 7px 25px
        rgba(0,0,0,.08);

    transition:
        transform .25s ease,
        opacity .25s ease,
        max-height .3s ease;
}


.cart-card:hover {

    transform: translateY(-3px);

    box-shadow:
        0 12px 30px
        rgba(0,0,0,.12);
}


/* =========================================================
   REMOVE ANIMATION
========================================================= */

.cart-card.removing {

    opacity: 0;

    transform:
        translateX(50px)
        scale(.95);

    max-height: 0;

    margin: 0;

    padding-top: 0;

    padding-bottom: 0;

    overflow: hidden;
}


/* =========================================================
   IMAGE
========================================================= */

.cart-image {

    width: 130px;

    height: 130px;

    border-radius: 15px;

    background: #f1f3f8;

    display: flex;

    justify-content: center;

    align-items: center;

    overflow: hidden;
}


.cart-image img {

    width: 100%;

    height: 100%;

    object-fit: cover;
}


.no-image {

    font-size: 50px;
}


/* =========================================================
   PRODUCT INFO
========================================================= */

.cart-info h3 {

    font-size: 21px;

    margin-bottom: 8px;
}


.category {

    color: #6c3df4;

    font-size: 12px;

    font-weight: bold;

    text-transform: uppercase;

    margin-bottom: 7px;
}


.description {

    color: #777;

    font-size: 14px;

    line-height: 1.5;

    margin-bottom: 10px;
}


.price {

    font-size: 20px;

    font-weight: 900;

    color: #172033;
}


/* =========================================================
   QUANTITY
========================================================= */

.quantity-area {

    display: flex;

    align-items: center;

    gap: 8px;

    margin-top: 12px;
}


.quantity-btn {

    width: 34px;

    height: 34px;

    border: none;

    border-radius: 8px;

    background: #eef0ff;

    color: #6c3df4;

    font-size: 20px;

    font-weight: bold;

    cursor: pointer;

    transition: .2s;
}


.quantity-btn:hover {

    background: #6c3df4;

    color: white;
}


.quantity {

    min-width: 35px;

    text-align: center;

    font-weight: bold;

    font-size: 16px;
}


/* =========================================================
   ITEM TOTAL
========================================================= */

.item-right {

    text-align: right;

    min-width: 130px;
}


.item-total {

    font-size: 22px;

    font-weight: 900;

    color: #172033;

    margin-bottom: 15px;
}


/* =========================================================
   REMOVE
========================================================= */

.remove-btn {

    display: inline-block;

    padding: 9px 14px;

    border: none;

    border-radius: 10px;

    background: #ffe5e8;

    color: #e63946;

    font-weight: bold;

    cursor: pointer;

    transition: .3s;
}


.remove-btn:hover {

    background: #e63946;

    color: white;
}


.remove-btn:disabled,
.quantity-btn:disabled {

    opacity: .5;

    cursor: not-allowed;
}


/* =========================================================
   SUMMARY
========================================================= */

.summary {

    background: white;

    border-radius: 22px;

    padding: 28px;

    box-shadow:
        0 8px 30px
        rgba(0,0,0,.09);

    position: sticky;

    top: 100px;
}


.summary h2 {

    font-size: 26px;

    margin-bottom: 25px;
}


.summary-row {

    display: flex;

    justify-content: space-between;

    align-items: center;

    padding: 13px 0;

    color: #666;
}


.summary-row strong {

    color: #172033;
}


.summary-total {

    border-top:
        1px solid #eee;

    margin-top: 10px;

    padding-top: 20px;

    display: flex;

    justify-content: space-between;

    align-items: center;
}


.summary-total span {

    font-size: 18px;

    font-weight: bold;
}


.summary-total strong {

    font-size: 28px;

    color: #6c3df4;
}


/* =========================================================
   CHECKOUT
========================================================= */

.checkout-btn {

    display: block;

    width: 100%;

    margin-top: 25px;

    padding: 15px;

    border-radius: 12px;

    text-align: center;

    text-decoration: none;

    color: white;

    font-weight: bold;

    background:
        linear-gradient(
            135deg,
            #6c3df4,
            #00bcd4
        );

    transition: .3s;
}


.checkout-btn:hover {

    transform: translateY(-3px);
}


.continue-btn {

    display: block;

    text-align: center;

    margin-top: 15px;

    color: #6c3df4;

    text-decoration: none;

    font-weight: bold;
}


/* =========================================================
   EMPTY CART
========================================================= */

.empty-cart {

    background: white;

    border-radius: 25px;

    padding: 90px 20px;

    text-align: center;

    box-shadow:
        0 8px 30px
        rgba(0,0,0,.08);
}


.empty-icon {

    font-size: 80px;

    margin-bottom: 20px;
}


.empty-cart h2 {

    font-size: 30px;

    margin-bottom: 10px;
}


.empty-cart p {

    color: #777;

    margin-bottom: 25px;
}


.shop-btn {

    display: inline-block;

    padding: 14px 25px;

    border-radius: 30px;

    background:
        linear-gradient(
            135deg,
            #6c3df4,
            #00bcd4
        );

    color: white;

    text-decoration: none;

    font-weight: bold;
}


/* =========================================================
   FOOTER
========================================================= */

footer {

    background: #172033;

    color: white;

    text-align: center;

    padding: 30px;

    margin-top: 70px;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media(max-width:900px) {

    .cart-layout {

        grid-template-columns: 1fr;
    }

    .summary {

        position: static;
    }
}


@media(max-width:650px) {

    .navbar {

        flex-direction: column;

        gap: 15px;
    }

    .nav-links {

        gap: 12px;

        flex-wrap: wrap;

        justify-content: center;
    }

    .hero h1 {

        font-size: 36px;
    }

    .cart-card {

        grid-template-columns: 1fr;

        text-align: center;
    }

    .cart-image {

        margin: auto;
    }

    .quantity-area {

        justify-content: center;
    }

    .item-right {

        text-align: center;

        min-width: 0;
    }
}

</style>

</head>


<body>


<!-- =======================================================
     NAVBAR
======================================================= -->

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

        <a
            href="cart.php"
            class="cart-link"
            id="cartLink"
        >

            🛒 Cart

            <?php if ($total_items > 0) { ?>

                (<?php echo $total_items; ?>)

            <?php } ?>

        </a>

    </div>

</nav>


<!-- =======================================================
     HERO
======================================================= -->

<section class="hero">

    <h1>
        Your Shopping Cart 🛒
    </h1>

    <p>
        Review your products before checkout.
    </p>

</section>


<!-- =======================================================
     CONTAINER
======================================================= -->

<div class="container">


<?php if (count($cart_items) > 0) { ?>


<div class="cart-layout">


    <!-- ===================================================
         CART ITEMS
    =================================================== -->

    <div
        class="cart-items"
        id="cartItems"
    >


<?php foreach ($cart_items as $row) { ?>


        <div
            class="cart-card"
            id="cart-item-<?php
                echo $row["cart_id"];
            ?>"
        >


            <!-- IMAGE -->

            <div class="cart-image">

                <?php if (!empty($row["image"])) { ?>

                    <img
                        src="<?php
                        echo htmlspecialchars(
                            $row["image"]
                        );
                        ?>"
                        alt="<?php
                        echo htmlspecialchars(
                            $row["name"]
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

                <?php } else { ?>

                    <div class="no-image">
                        🛍️
                    </div>

                <?php } ?>

            </div>


            <!-- PRODUCT INFO -->

            <div class="cart-info">

                <div class="category">

                    <?php
                    echo htmlspecialchars(
                        $row["category"]
                    );
                    ?>

                </div>


                <h3>

                    <?php
                    echo htmlspecialchars(
                        $row["name"]
                    );
                    ?>

                </h3>


                <p class="description">

                    <?php
                    echo htmlspecialchars(
                        $row["description"]
                    );
                    ?>

                </p>


                <div class="price">

                    ₹<?php
                    echo number_format(
                        $row["price"],
                        2
                    );
                    ?>

                </div>


                <!-- QUANTITY -->

                <div class="quantity-area">


                    <!-- DECREASE -->

                    <button
                        type="button"
                        class="quantity-btn"
                        onclick="updateCart(
                            <?php echo $row["cart_id"]; ?>,
                            'decrease',
                            this
                        )"
                    >

                        −

                    </button>


                    <span
                        class="quantity"
                        id="quantity-<?php
                            echo $row["cart_id"];
                        ?>"
                    >

                        <?php
                        echo $row["quantity"];
                        ?>

                    </span>


                    <!-- INCREASE -->

                    <button
                        type="button"
                        class="quantity-btn"
                        onclick="updateCart(
                            <?php echo $row["cart_id"]; ?>,
                            'increase',
                            this
                        )"
                    >

                        +

                    </button>


                </div>

            </div>


            <!-- RIGHT SIDE -->

            <div class="item-right">


                <div
                    class="item-total"
                    id="item-total-<?php
                        echo $row["cart_id"];
                    ?>"
                >

                    ₹<?php
                    echo number_format(
                        $row["item_total"],
                        2
                    );
                    ?>

                </div>


                <!-- REMOVE -->

                <button
                    type="button"
                    class="remove-btn"
                    onclick="updateCart(
                        <?php echo $row["cart_id"]; ?>,
                        'remove',
                        this
                    )"
                >

                    🗑 Remove

                </button>


            </div>


        </div>


<?php } ?>


    </div>


    <!-- ===================================================
         SUMMARY
    =================================================== -->

    <div class="summary">


        <h2>
            Order Summary
        </h2>


        <div class="summary-row">

            <span>
                Items
            </span>

            <strong id="summaryItems">

                <?php
                echo $total_items;
                ?>

            </strong>

        </div>


        <div class="summary-row">

            <span>
                Subtotal
            </span>

            <strong id="summarySubtotal">

                ₹<?php
                echo number_format(
                    $cart_total,
                    2
                );
                ?>

            </strong>

        </div>


        <div class="summary-row">

            <span>
                Delivery
            </span>

            <strong>
                FREE
            </strong>

        </div>


        <div class="summary-total">

            <span>
                Total
            </span>

            <strong id="summaryTotal">

                ₹<?php
                echo number_format(
                    $cart_total,
                    2
                );
                ?>

            </strong>

        </div>


        <a
            href="checkout.php"
            class="checkout-btn"
        >

            Proceed to Checkout →

        </a>


        <a
            href="products.php"
            class="continue-btn"
        >

            ← Continue Shopping

        </a>


    </div>


</div>


<?php } else { ?>


<!-- =======================================================
     EMPTY CART
======================================================= -->

<div
    class="empty-cart"
    id="emptyCart"
>

    <div class="empty-icon">
        🛒
    </div>

    <h2>
        Your Cart is Empty
    </h2>

    <p>
        You haven't added any products yet.
    </p>

    <a
        href="products.php"
        class="shop-btn"
    >

        🛍 Start Shopping

    </a>

</div>


<?php } ?>


</div>


<!-- =======================================================
     FOOTER
======================================================= -->

<footer>

    🛍️ ShopEase

    <br><br>

    © 2026 ShopEase.
    All Rights Reserved.

</footer>


<!-- =======================================================
     JAVASCRIPT
======================================================= -->

<script>

async function updateCart(cartId, action, button) {

    /* Prevent double click */

    const card =
        document.getElementById(
            "cart-item-" + cartId
        );

    if (!card) {

        return;
    }


    const buttons =
        card.querySelectorAll(
            "button"
        );


    buttons.forEach(function(btn) {

        btn.disabled = true;

    });


    try {

        const formData =
            new FormData();


        formData.append(
            "ajax_action",
            action
        );


        formData.append(
            "cart_id",
            cartId
        );


        const response =
            await fetch(
                "cart.php",
                {
                    method: "POST",
                    body: formData
                }
            );


        const data =
            await response.json();


        if (!data.success) {

            alert(
                data.message ||
                "Cart update failed"
            );

            buttons.forEach(
                function(btn) {

                    btn.disabled = false;

                }
            );

            return;
        }


        /* =================================================
           PRODUCT DELETED
        ================================================= */

        if (data.deleted === true) {

            card.classList.add(
                "removing"
            );


            setTimeout(
                function() {

                    card.remove();


                    updateCartSummary(
                        data.total_items,
                        data.cart_total
                    );


                    checkEmptyCart();

                },
                300
            );


            return;
        }


        /* =================================================
           UPDATE QUANTITY
        ================================================= */

        const quantityElement =
            document.getElementById(
                "quantity-" + cartId
            );


        if (quantityElement) {

            quantityElement.textContent =
                data.quantity;

        }


        /* =================================================
           UPDATE ITEM TOTAL
        ================================================= */

        const itemTotal =
            document.getElementById(
                "item-total-" + cartId
            );


        if (itemTotal) {

            itemTotal.textContent =
                "₹" + data.item_total;

        }


        /* =================================================
           UPDATE CART SUMMARY
        ================================================= */

        updateCartSummary(
            data.total_items,
            data.cart_total
        );


        /* Enable buttons again */

        buttons.forEach(
            function(btn) {

                btn.disabled = false;

            }
        );


    } catch (error) {

        console.error(error);


        alert(
            "Something went wrong. Please try again."
        );


        buttons.forEach(
            function(btn) {

                btn.disabled = false;

            }
        );

    }

}


/* =========================================================
   UPDATE SUMMARY
========================================================= */

function updateCartSummary(
    totalItems,
    cartTotal
) {


    const summaryItems =
        document.getElementById(
            "summaryItems"
        );


    const summarySubtotal =
        document.getElementById(
            "summarySubtotal"
        );


    const summaryTotal =
        document.getElementById(
            "summaryTotal"
        );


    if (summaryItems) {

        summaryItems.textContent =
            totalItems;

    }


    if (summarySubtotal) {

        summarySubtotal.textContent =
            "₹" + cartTotal;

    }


    if (summaryTotal) {

        summaryTotal.textContent =
            "₹" + cartTotal;

    }


    /* Update navbar cart count */

    const cartLink =
        document.getElementById(
            "cartLink"
        );


    if (cartLink) {

        if (totalItems > 0) {

            cartLink.innerHTML =
                "🛒 Cart (" +
                totalItems +
                ")";

        } else {

            cartLink.innerHTML =
                "🛒 Cart";

        }

    }

}


/* =========================================================
   CHECK EMPTY CART
========================================================= */

function checkEmptyCart() {

    const cartItems =
        document.getElementById(
            "cartItems"
        );


    if (!cartItems) {

        return;
    }


    if (
        cartItems.children.length === 0
    ) {

        setTimeout(
            function() {

                location.reload();

            },
            100
        );

    }

}

</script>


</body>

</html>