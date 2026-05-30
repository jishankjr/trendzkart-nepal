<?php
session_start();
include "php/db.php";
?>
<!DOCTYPE html>
<html>
<head>
  <title>Trendzkart Nepal</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="css/products_style.css">
  <!-- <link rel="stylesheet" href="css/style.css"> -->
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
  </style>
</head>

<body>

<!-- NAVBAR -->
<!-- NAVBAR -->
<div class="navbar">

<!-- SCROLL TOP -->

<button id="scrollTopBtn">
  <i class="fas fa-arrow-up"></i>
</button>

  <!-- ================= MOBILE NAV ================= -->
  <div class="mobile-nav">

    <div class="nav-top">

      <div class="nav-left">
        <i class="fas fa-bars menu-toggle" onclick="toggleSidebar()"></i>

        <div class="nav-search">
          <input type="text" placeholder="Search products, brands...">
          <i class="fas fa-microphone mic-icon"></i>
        </div>

      </div>

      <div class="nav-right">
        <a href="notifications.php"><i class="fas fa-bell"></i></a>
        <a href="wishlist.php"><i class="fas fa-heart"></i></a>
      </div>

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
      <!-- <a href="cart.php"><i class="fas fa-shopping-bag"></i></a> -->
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

<!-- CATEGORY BAR -->

<div class="category-bar">

  <a
  href="products.php?category=All"

  class="<?php echo ($category=='All') ? 'active-category' : ''; ?>"
  >

  All

  </a>

<?php

$cat_query = $conn->query("
SELECT DISTINCT category
FROM products
WHERE TRIM(category) != ''
ORDER BY category ASC
");

while($cat = $cat_query->fetch_assoc()):

?>

  <a

  href="products.php?category=<?php echo urlencode($cat['category']); ?>"

  class="<?php echo ($category==$cat['category']) ? 'active-category' : ''; ?>"

  >

  <?php echo $cat['category']; ?>

  </a>

<?php endwhile; ?>

</div>

<!------------------------ Products ---------------------------------->



<!-- PRODUCTS -->
<div class="section">

    <div class="products">

<?php

$category = isset($_GET['category'])
? $_GET['category']
: 'All';

/* ================= CATEGORY QUERY ================= */

if($category == 'All'){

  $products = $conn->query("
  SELECT * FROM products
  ORDER BY id DESC
  ");

}else{

  $products = $conn->query("
  SELECT * FROM products
  WHERE category='$category'
  ORDER BY id DESC
  ");

}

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
class="cart-form"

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

                    ⚡ BUY

                    </button>

                </form>

            </div>

        </div>

<?php endwhile; ?>

    </div>

</div>



<div class="cart-toast" id="cartToast">
  Added to cart
</div>


<!-- CHAT BUTTON -->
<a href="chatbot.php" class="chat-btn">
  <i class="fa-regular fa-message"></i>
</a>

<!-- MOBILE NAV -->
<div class="bottom-nav">

  <a href="index.php">
    <i class="fas fa-home"></i>
  </a>

  <a href="products.php" class="active">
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

/* ================= ADD TO CART POPUP ================= */

const cartForms =
document.querySelectorAll(".cart-form");

const cartToast =
document.getElementById("cartToast");

cartForms.forEach(form=>{

  form.addEventListener("submit", async(e)=>{

    e.preventDefault();

    const formData =
    new FormData(form);

    const response =
    await fetch("add_to_cart.php",{
      method:"POST",
      body:formData
    });

    if(response.ok){

      cartToast.classList.add("show");

      setTimeout(()=>{

        cartToast.classList.remove("show");

      },2000);

    }

  });

});

</script>

</body>
</html>