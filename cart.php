<?php
session_start();
include "php/db.php";
?>
<!DOCTYPE html>
<html>
<head>
  <title>Trendzkart Nepal</title>

  <meta name="viewport"
  content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="css/cart_style.css">

  <link
  href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap"
  rel="stylesheet">

  <link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <link
  href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600&display=swap"
  rel="stylesheet">

  <style>
    /* ================= FIX DESKTOP NAVBAR ================= */

@media(min-width:1024px){

    .navbar{
        position:fixed;
        top:0;
        left:0;
        width:100%;

        background:#fff;

        z-index:9999;
    }

    body{
        padding-top:90px;
    }

}
    </style>
</head>

<body>

<!-- =========================================================
     NAVBAR
========================================================= -->

<div class="navbar">

<!-- SCROLL TOP -->

<button id="scrollTopBtn">
  <i class="fas fa-arrow-up"></i>
</button>

<!-- ================= MOBILE NAV ================= -->

<div class="mobile-nav">

  <div class="nav-top">

    <div class="nav-left">

      <i
      class="fas fa-bars menu-toggle"
      onclick="toggleSidebar()"></i>

      <a href="index.php" class="logo-wrap">

        <img
        src="images/logo.png"
        class="logo-img">

        <span class="logo-name">
          Trendzkart Nepal
        </span>

      </a>

    </div>

    <div class="nav-right">

      <a href="notifications.php">
        <i class="fas fa-bell"></i>
      </a>

      <a href="wishlist.php">
        <i class="fas fa-heart"></i>
      </a>

    </div>

  </div>

</div>

<!-- ================= DESKTOP NAV ================= -->

<div class="desktop-nav">

  <!-- LEFT -->

  <div class="nav-left">

    <a href="index.php" class="logo-wrap">

      <img
      src="images/logo.png"
      class="logo-img">

      <div class="logo-text">

        <b>Trendzkart Nepal</b>

        <span>
          Premium Quality Shop
        </span>

      </div>

    </a>

  </div>

  <!-- CENTER -->
<div class="nav-links">

  <a class="active" href="index.php">HOME</a>
  <a href="products.php">PRODUCTS</a>
  <a href="cart.php">CART</a>

  <div class="dropdown">
    <span id="moreBtn" class="more-btn">
      MORE <i class="fas fa-chevron-down"></i>
    </span>

    <div class="dropdown-menu" id="dropdownMenu">
      <a href="wishlist.php">My Wishlist</a>
      <a href="orders.php">Order Tracking</a>
      <a href="settings.php">Settings</a>
      <a href="profile.php">My Account</a>
    </div>
  </div>

</div>
  <!-- SEARCH -->

  <div class="nav-search desktop-search">

    <input
    type="text"
    placeholder="Search products...">

  </div>

  <!-- RIGHT -->

  <div class="nav-icons">


    <a href="notifications.php">
      <i class="fas fa-bell"></i>
    </a>

    <a href="wishlist.php">
      <i class="fas fa-heart"></i>
    </a>

    <a href="profile.php">
      <i class="fas fa-user"></i>
    </a>

  </div>

</div>

</div>

<!-- =========================================================
     SIDEBAR
========================================================= -->

<div class="sidebar" id="sidebar">

  <!-- TOP -->

  <div class="sidebar-header">

    <div class="sidebar-logo">

      <img
      src="images/logo.png"
      class="sidebar-logo-img">

      <div class="sidebar-logo-text">

        <b>Trendzkart Nepal</b>

      </div>

    </div>

    <i class="fas fa-times close-menu"></i>

  </div>

  <!-- LINKS -->

  <div class="sidebar-links">

    <a href="index.php">
      <i class="fas fa-home"></i>
      <span>Home</span>
    </a>

    <a href="products.php">
      <i class="fas fa-shopping-bag"></i>
      <span>Products</span>
    </a>

    <a href="cart.php">
      <i class="fas fa-shopping-cart"></i>
      <span>Cart</span>
    </a>

    <a href="wishlist.php">
      <i class="fas fa-heart"></i>
      <span>Wishlist</span>
    </a>

    <a href="orders.php">
      <i class="fas fa-box"></i>
      <span>Track Order</span>
    </a>

    <a href="settings.php">
      <i class="fas fa-gear"></i>
      <span>Settings</span>
    </a>

  </div>

</div>

<!-- =========================================================
     CART SECTION
========================================================= -->

<div class="cart-section">

<?php

if(!isset($_SESSION['user_id'])){

?>

<!-- EMPTY LOGIN -->

<div class="empty-cart">

  <i class="fas fa-shopping-cart"></i>

  <h2>Your cart is empty</h2>

  <p>
    Login to view products added to your cart.
  </p>

  <a href="login.php">
    Login Now
  </a>

</div>

<?php

}else{

$uid = $_SESSION['user_id'];

$cart = $conn->query("
SELECT cart.*, products.*
FROM cart
JOIN products
ON cart.product_id = products.id
WHERE cart.user_id='$uid'
ORDER BY cart.id DESC
");

$total = 0;

if($cart->num_rows == 0){

?>

<!-- EMPTY CART -->

<div class="empty-cart">

  <i class="fas fa-bag-shopping"></i>

  <h2>Your cart is empty</h2>

  <p>
    Add products and they will appear here.
  </p>

  <a href="products.php">
    Continue Shopping
  </a>

</div>

<?php

}else{

?>

<div class="cart-layout">

<!-- =========================================================
     LEFT SIDE
========================================================= -->

<div class="cart-items">

<?php while($row = $cart->fetch_assoc()):

$item_total =
$row['new_price'] * $row['quantity'];

$total += $item_total;

?>

<div class="cart-card">

  <!-- IMAGE -->

  <img
  src="images/<?php echo $row['image']; ?>"
  class="cart-img">

  <!-- INFO -->

  <div class="cart-info">

    <h3>
      <?php echo $row['name']; ?>
    </h3>

    <div class="cart-price">

      <span class="new-price">
        Rs. <?php echo $row['new_price']; ?>
      </span>

      <span class="old-price">
        Rs. <?php echo $row['old_price']; ?>
      </span>

    </div>

    <!-- QUANTITY -->

    <div class="qty-box">

      <a
      href="decrease_qty.php?id=<?php echo $row['product_id']; ?>"
      class="qty-btn">

        −

      </a>

      <span>
        <?php echo $row['quantity']; ?>
      </span>

      <a
      href="increase_qty.php?id=<?php echo $row['product_id']; ?>"
      class="qty-btn">

        +

      </a>

    </div>

  </div>

  <!-- RIGHT -->

  <div class="cart-right">

    <!-- ITEM TOTAL -->

    <div class="item-total">

      Rs. <?php echo $item_total; ?>

    </div>

    <!-- BUY NOW -->

    <form
    action="buy_now.php"
    method="POST"
    class="cart-buy-form">

      <input
      type="hidden"
      name="product_id"
      value="<?php echo $row['product_id']; ?>">

      <button
      type="submit"
      class="cart-buy-btn">

        Buy Now

      </button>

    </form>

    <!-- DELETE -->

    <a
    href="remove_cart.php?id=<?php echo $row['product_id']; ?>"
    class="remove-btn">

      <i class="fas fa-trash"></i>

    </a>

  </div>

</div>

<?php endwhile; ?>

</div>

<!-- =========================================================
     SUMMARY
========================================================= -->

<div class="summary-box">

  <h2>Order Summary</h2>

  <div class="summary-row">

    <span>Subtotal</span>

    <b>
      Rs. <?php echo $total; ?>
    </b>

  </div>

  <div class="summary-row total-row">

    <span>Total</span>

    <strong>
      Rs. <?php echo $total; ?>
    </strong>

  </div>

  <a
  href="checkout.php"
  class="checkout-btn">

    Proceed to Checkout

  </a>

</div>

</div>

<?php } } ?>

</div>

<!-- =========================================================
     CHAT BUTTON
========================================================= -->

<a href="chatbot.php" class="chat-btn">

  <i class="fa-regular fa-message"></i>

</a>

<!-- =========================================================
     MOBILE NAV
========================================================= -->

<div class="bottom-nav">

  <a href="index.php">
    <i class="fas fa-home"></i>
  </a>

  <a href="products.php">
    <i class="fa-solid fa-bag-shopping"></i>
  </a>

  <a href="cart.php" class="active">
    <i class="fas fa-shopping-cart"></i>
  </a>

  <a href="profile.php">
    <i class="fas fa-user"></i>
  </a>

</div>

<!-- =========================================================
     FOOTER
========================================================= -->

<footer class="footer">

  <div class="footer-inner">

    <p>
      © 2026 Trendzkart Nepal
    </p>

  </div>

</footer>

<script src="js/main.js"></script>

<script>

/* ================= ALWAYS OPEN AT TOP ================= */

window.onload = function(){

  window.scrollTo(0,0);

};

/* ================= SCROLL BUTTON ================= */

const scrollBtn =
document.getElementById("scrollTopBtn");

window.addEventListener("scroll", ()=>{

  if(window.scrollY > 300){

    scrollBtn.classList.add("show");

  }else{

    scrollBtn.classList.remove("show");

  }

});

scrollBtn.addEventListener("click", ()=>{

  window.scrollTo({
    top:0,
    behavior:"smooth"
  });

});

</script>

</body>
</html>