<?php
session_start();
include "php/db.php";
?>
<!DOCTYPE html>
<html>
<head>
  <title>Trendzkart Nepal</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600&display=swap" rel="stylesheet">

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
.actions{
    display:flex;
    gap:10px;
    margin-top:14px;
}

.actions form{
    flex:1;
}

.actions button{
    width:100%;
    height:46px;

    border:none;
    border-radius:14px;

    display:flex;
    justify-content:center;
    align-items:center;
    gap:8px;

    font-size:13px;
    font-weight:600;

    cursor:pointer;
    transition:0.2s;
}

.add{
    background:#eef2ff;
    color:#2563eb;
}

.add:hover{
    background:#dbeafe;
}

.buy{
    background:#2563eb;
    color:#fff;
}

.buy:hover{
    background:#1d4ed8;
}

</style>

</head>

<body>

<!-- NAVBAR -->
<!-- NAVBAR -->
<div class="navbar">

  <!-- ================= MOBILE NAV ================= -->
  <div class="mobile-nav">

    <div class="nav-top">

      <div class="nav-left">
        <i class="fas fa-bars menu-toggle" onclick="toggleSidebar()"></i>

        <a href="index.php" class="logo-wrap">
          <img src="images/logo.png" class="logo-img">
          <span class="logo-name">Trendzkart Nepal</span>
        </a>
      </div>

      <div class="nav-right">
        <a href="notifications.php"><i class="fas fa-bell"></i></a>
        <a href="wishlist.php"><i class="fas fa-heart"></i></a>
      </div>

    </div>

    <div class="nav-search">
      <input type="text" placeholder="Search products, brands...">
      <i class="fas fa-microphone mic-icon"></i>
    </div>

  </div>


  <!-- ================= DESKTOP NAV ================= -->
  <div class="desktop-nav">

    <!-- LEFT -->
    <div class="nav-left">
      <a href="index.php" class="logo-wrap">
        <img src="images/logo.png" class="logo-img">
        <div class="logo-text">
          <b>Trendzkart Nepal</b>
          <span>Premium Quality Shop</span>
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
      <input type="text" placeholder="Search products...">
    </div>

    <!-- RIGHT -->
    <div class="nav-icons">
      <a href="notifications.php"><i class="fas fa-bell"></i></a>
      <a href="wishlist.php"><i class="fas fa-heart"></i></a>
      <a href="profile.php"><i class="fas fa-user"></i></a>
    </div>

  </div>

</div>


<!-- SIDEBAR -->
<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">

  <!-- TOP -->
  <div class="sidebar-header">

    <div class="sidebar-logo">
      <img src="images/logo.png" class="sidebar-logo-img">

      <div class="sidebar-logo-text">
        <b>Trendzkart Nepal</b>
        <!-- <span>Premium Quality Shop</span> -->
      </div>
    </div>

    <i class="fas fa-times close-menu"></i>

  </div>

  <!-- MENU LINKS -->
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

<!-- HERO -->
<div class="hero">
  <img src="images/banner.webp">
  <div class="hero-content">
    <span class="tag">⚡ TRENDING & ELECTRIC 2026</span>
    <h1>Power Your Lifestyle.</h1>
    <a href="products.php">
        <button>Explore</button>
    </a>
  </div>
</div>

<!-- MARQUEE -->
<marquee class="marquee" behavior="scroll" direction="left" scrollamount="5">
🚚 Free delivery on orders over Rs. 5000 | ⚡ New gadgets live now!
</marquee>

<!-- PRODUCTS -->
<div class="section">

    <div class="section-header">
        <h3>🔥 Trending Collection</h3>

        <a href="products.php" class="view-all">
            View All
        </a>
    </div>

    <div class="products">

<?php

$products = $conn->query("
SELECT * FROM products
ORDER BY id DESC
");

/* ================= WISHLIST ARRAY ================= */

$wishlist_items = [];

if(isset($_SESSION['user_id'])){

    $uid = $_SESSION['user_id'];

    $wishlist_query = $conn->query("
    SELECT product_id
    FROM wishlist
    WHERE user_id='$uid'
    ");

    while($wish = $wishlist_query->fetch_assoc()){

        $wishlist_items[] = $wish['product_id'];

    }
}

/* ================= PRODUCTS LOOP ================= */

while($row = $products->fetch_assoc()):

$discount = 0;

if($row['old_price'] > 0){

    $discount = round(
    (
    ($row['old_price'] - $row['new_price'])
    / $row['old_price']
    ) * 100
    );

}

$wish_check = in_array(
$row['id'],
$wishlist_items
);

?>

        <div class="card">

            <!-- DISCOUNT -->

            <?php if($discount > 0): ?>

            <span class="discount">
                <?php echo $discount; ?>% OFF
            </span>

            <?php endif; ?>

            <!-- STOCK -->

            <?php if($row['stock'] < 15): ?>

            <span class="stock">
                ONLY <?php echo $row['stock']; ?> LEFT
            </span>

            <?php endif; ?>

            <!-- WISHLIST -->

            <a

            href="<?php

            echo $wish_check
            ? 'remove_wishlist.php?id='.$row['id']
            : 'add_to_wishlist.php?id='.$row['id'];

            ?>"

            class="wishlist"

            onclick="event.stopPropagation()"

            >

            <i
            class="fas fa-heart"

            style="
            color:
            <?php echo $wish_check ? '#ef4444' : '#999'; ?>
            "

            ></i>

            </a>

            <!-- PRODUCT LINK -->

            <a
            href="product.php?id=<?php echo $row['id']; ?>"
            class="card-link">

                <!-- IMAGE -->

                <img
                src="images/<?php echo $row['image']; ?>"
                >

                <!-- NAME -->

                <h4>
                    <?php echo $row['name']; ?>
                </h4>

            </a>

            <!-- PRICE -->

            <div class="price">

                <span class="new">
                    Rs. <?php echo $row['new_price']; ?>
                </span>
                <br>
                <span class="old">
                    Rs. <?php echo $row['old_price']; ?>
                </span>

            </div>

            <!-- BUTTONS -->

            <div class="actions">

                <!-- ADD TO CART -->

                <form
                action="add_to_cart.php"
                method="POST"

                onclick="event.stopPropagation()">

                    <input
                    type="hidden"
                    name="product_id"
                    value="<?php echo $row['id']; ?>">

                    <button
                    class="add"
                    type="submit">

                    Add to cart

                    </button>

                </form>

                <!-- BUY NOW -->

                <form
                action="buy_now.php"
                method="POST"

                onclick="event.stopPropagation()">

                    <input
                    type="hidden"
                    name="product_id"
                    value="<?php echo $row['id']; ?>">

                    <button
                    class="buy"
                    type="submit">

                    Buy now

                    </button>

                </form>

            </div>

        </div>

<?php endwhile; ?>

    </div>

</div>

<!-- CHAT BUTTON -->
<a href="chatbot.php" class="chat-btn">
  <i class="fa-regular fa-message"></i>
</a>

<!-- MOBILE NAV -->
<div class="bottom-nav">

  <a href="index.php" class="active">
    <i class="fas fa-home"></i>
  </a>

  <a href="products.php">
    <!-- <i class="fas fa-box"></i> -->
    <i class="fa-solid fa-bag-shopping"></i>
  </a>

  <a href="cart.php">
    <i class="fas fa-shopping-cart"></i>
  </a>

  <a href="profile.php">
    <i class="fas fa-user"></i>
  </a>

</div>

<footer class="footer">
  <div class="footer-inner">
    <p>© 2026 Trendzkart Nepal</p>
  </div>
</footer>
<script src="js/main.js"></script>
</body>
</html>