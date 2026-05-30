<?php

session_start();

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");
    exit();
}

include "php/db.php";

$user_id = $_SESSION['user_id'];

$wishlist = $conn->query("
SELECT wishlist.id AS wishlist_id,
products.*

FROM wishlist

JOIN products
ON wishlist.product_id = products.id

WHERE wishlist.user_id='$user_id'

ORDER BY wishlist.id DESC
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Trendzkart Nepal</title>

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<link rel="stylesheet"
href="css/wishlist_style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600&display=swap"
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
body{
    /* background:#eef7fb; */
}

/* ================= PAGE ================= */

.wishlist-page{
    max-width:1200px;
    margin:auto;
    padding:10px 18px 30px;
}

/* ================= TOP BAR ================= */

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.back-btn{
    background:#f1f1f1;
    color:#111;
    padding:10px 18px;
    border-radius:12px;
    font-weight:600;
    font-size:14px;
    text-decoration:none;
}

.title{
    font-size:34px;
    font-weight:700;
    color:#111;
}

/* ================= GRID ================= */

.wishlist-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:22px;
}

/* ================= CARD ================= */

.card{
    background:#fff;
    border-radius:24px;
    overflow:hidden;
    box-shadow:0 4px 18px rgba(0,0,0,0.05);
    transition:0.2s;
}

.card:hover{
    transform:translateY(-4px);
}

.card img{
    width:100%;
    height:260px;
    object-fit:contain;
    background:#f8fafc;
    padding:16px;
}

/* ================= CONTENT ================= */

.card-content{
    padding:18px;
}

.card h3{
    font-size:17px;
    line-height:1.4;
    margin-bottom:12px;
    color:#111;
}

.price{
    color:#2563eb;
    font-size:26px;
    font-weight:700;
    margin-bottom:18px;
}

/* ================= BUTTONS ================= */

.action-row{
    display:flex;
    gap:10px;
}

.cart-form{
    flex:1;
}

.cart-btn,
.remove-btn{
    width:100%;
    border:none;
    text-align:center;
    padding:12px;
    border-radius:14px;
    font-size:13px;
    font-weight:600;
    transition:0.2s;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    cursor:pointer;
    text-decoration:none;
    font-family:'Poppins', sans-serif;
}

.cart-btn{
    background:#111827;
    color:#fff;
}

.remove-btn{
    background:#fee2e2;
    color:#dc2626;
}

.cart-btn:hover,
.remove-btn:hover{
    transform:translateY(-2px);
}

/* ================= FLOATING TOAST ================= */

.floating-toast{

    position:fixed;

    left:50%;
    bottom:90px;

    transform:translateX(-50%);

    background: #059600;
    color: #fff;

    padding:14px 20px;

    border-radius:16px;

    font-size:14px;
    font-weight:600;

    z-index:9999;

    opacity:0;
    visibility:hidden;

    transition:0.3s;

    box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

.floating-toast.show{

    opacity:1;
    visibility:visible;

}

@media(min-width:769px){

    .floating-toast{
        bottom:30px;
    }

}

/* ================= EMPTY ================= */

.empty{
    background:#fff;
    padding:50px;
    border-radius:24px;
    text-align:center;
    font-size:18px;
    font-weight:600;
}

/* ================= MOBILE ================= */

@media(max-width:768px){

    .wishlist-page{
        padding:15px 14px 20px;
    }

    .top-bar{
        display:none;
    }

    .wishlist-grid{
        grid-template-columns:repeat(2,1fr);
        gap:14px;
    }

    .card{
        border-radius:18px;
    }

    .card img{
        height:150px;
        padding:12px;
    }

    .card-content{
        padding:12px;
    }

    .card h3{
        font-size:13px;
        min-height:38px;
    }

    .price{
        font-size:22px;
        margin-bottom:12px;
    }

    .action-row{
        flex-direction:column;
    }

    .cart-form{
        width:100%;
    }

    .cart-btn,
    .remove-btn{
        width:100%;
        font-size:12px;
        padding:10px;
        border-radius:12px;
    }

}

</style>

</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

  <!-- MOBILE NAV -->
  <div class="mobile-nav">

    <div class="nav-top">

      <a href="javascript:history.back()"
      class="back-btn">

      ← Back

      </a>

      <h2 class="mobile-title">
        My Wishlist
      </h2>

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

<!-- CONTENT -->
<div class="wishlist-page">

<div class="top-bar">

<a href="javascript:history.back()" class="back-btn">
    ← Back
</a>

<div class="title">
My Wishlist
</div>

</div>

<?php if($wishlist->num_rows > 0): ?>

<div class="wishlist-grid">

<?php while($row = $wishlist->fetch_assoc()): ?>

<div class="card">

<a href="product.php?id=<?php echo $row['id']; ?>">

<img
src="images/<?php echo $row['image']; ?>">

</a>

<div class="card-content">

<h3>
<?php echo $row['name']; ?>
</h3>

<div class="price">
Rs. <?php echo $row['new_price']; ?>
</div>

<div class="action-row">

<!-- ADD TO CART -->
<form
class="cart-form">

<input
type="hidden"
name="product_id"
value="<?php echo $row['id']; ?>">

<button
type="submit"
class="cart-btn">

<i class="fas fa-shopping-cart"></i>
Cart

</button>

</form>

<!-- REMOVE -->
<a
href="remove_wishlist.php?id=<?php echo $row['id']; ?>"
class="remove-btn">

<i class="fas fa-trash"></i>
Remove

</a>

</div>

</div>

</div>

<?php endwhile; ?>

</div>

<?php else: ?>

<div class="empty">

Your wishlist is empty.

</div>

<?php endif; ?>

</div>

<!-- CHAT BUTTON -->
<a href="chatbot.php"
class="chat-btn">

<i class="fa-regular fa-message"></i>

</a>

<!-- MOBILE NAV -->
<div class="bottom-nav">

<a href="index.php">
<i class="fas fa-home"></i>
</a>

<a href="products.php">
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

<p>
© 2026 Trendzkart Nepal
</p>

</div>

</footer>

<script src="js/main.js"></script>

<script>

const forms =
document.querySelectorAll(".cart-form");

forms.forEach(form=>{

    form.addEventListener("submit",function(e){

        e.preventDefault();

        const formData =
        new FormData(form);

        fetch("add_to_cart.php",{

            method:"POST",

            body:formData

        })

        .then(response=>response.text())

        .then(data=>{

            // REMOVE OLD TOAST
            const oldToast =
            document.querySelector(".floating-toast");

            if(oldToast){
                oldToast.remove();
            }

            // CREATE TOAST
            const toast =
            document.createElement("div");

            toast.className =
            "floating-toast show";

            toast.innerHTML =
            "Added to cart successfully.";

            document.body.appendChild(toast);

            // HIDE
            setTimeout(()=>{

                toast.classList.remove("show");

            },2000);

            // REMOVE
            setTimeout(()=>{

                toast.remove();

            },2400);

        });

    });

});

</script>

</body>
</html>