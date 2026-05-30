<?php

session_start();

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");
    exit();
}

include "php/db.php";

$user_id = $_SESSION['user_id'];

$cart = $conn->query("
SELECT
cart.*,
products.name,
products.image,
products.new_price,
products.delivery_charge

FROM cart

JOIN products
ON cart.product_id = products.id

WHERE cart.user_id='$user_id'
");

if($cart->num_rows == 0){

    header("Location: cart.php");
    exit();
}

$subtotal = 0;

/* ================= DELIVERY CHARGE ================= */
/* TAKE ONLY ONE DELIVERY CHARGE */
/* HIGHEST DELIVERY CHARGE */

$delivery_charge = 0;

?>

<!DOCTYPE html>
<html>
<head>

<title>Checkout - Trendzkart Nepal</title>

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="css/checkout_style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>

<div class="checkout-page">

    <!-- TOP -->

    <div class="checkout-top">

        <a href="cart.php" class="back-btn">
            ← Back
        </a>

        <h2>Checkout</h2>

    </div>

<form action="place_order.php" method="POST">

<div class="checkout-grid">

    <!-- LEFT -->

    <div class="checkout-box">

        <h3>Delivery Information</h3>

        <div class="input-group">

            <label>Full Name</label>

            <input
            type="text"
            name="fullname"
            placeholder="Enter your full name"
            required>

        </div>

        <div class="input-group">

            <label>Phone Number</label>

            <input
            type="text"
            name="phone"
            placeholder="98XXXXXXXX"
            required>

        </div>

        <div class="input-group">

            <label>Delivery Address</label>

            <textarea
            name="address"
            placeholder="Enter your full delivery address"
            required></textarea>

        </div>

        <div class="input-group">

            <label>Payment Method</label>

            <select name="payment_method">

                <option value="cod">
                    Cash on Delivery
                </option>

                <option value="online">
                    Online Payment
                </option>

            </select>

        </div>

    </div>

    <!-- RIGHT -->

    <div class="checkout-box">

        <h3>Order Summary</h3>

<?php while($row = $cart->fetch_assoc()):

$item_total =
$row['new_price'] * $row['quantity'];

$subtotal += $item_total;

/* TAKE HIGHEST DELIVERY CHARGE */

if($row['delivery_charge'] > $delivery_charge){

    $delivery_charge = $row['delivery_charge'];
}

?>

        <div class="order-item">


              <img
  src="images/<?php echo $row['image']; ?>"
  class="cart-img">

            <div class="order-info">

                <h4>
                    <?php echo $row['name']; ?>
                </h4>

                <div class="order-price">

                    Rs. <?php echo $row['new_price']; ?>

                    ×

                    <?php echo $row['quantity']; ?>

                </div>

            </div>

            <div class="item-total">

                Rs. <?php echo $item_total; ?>

            </div>

        </div>

<?php endwhile; ?>

<?php

$grand_total = $subtotal + $delivery_charge;

?>

        <!-- SUMMARY -->

        <div class="summary-row">

            <span>Subtotal</span>

            <span>
                Rs. <?php echo $subtotal; ?>
            </span>

        </div>

        <div class="summary-row">

            <span>Delivery Charge</span>

            <span>
                Rs. <?php echo $delivery_charge; ?>
            </span>

        </div>

        <div class="grand-total">

            <span>Total</span>

            <span>
                Rs. <?php echo $grand_total; ?>
            </span>

        </div>

        <button
        type="submit"
        class="place-btn">

            Place Order

        </button>

    </div>

</div>

</form>

</div>

</body>
</html>