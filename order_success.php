<?php

session_start();

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");
    exit();
}

if(!isset($_GET['id'])){

    header("Location: index.php");
    exit();
}

$order_id = $_GET['id'];

?>

<!DOCTYPE html>
<html>
<head>

<title>Order Success</title>

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

.success-page{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
    background:#f5f6fa;
}

.success-box{
    width:100%;
    max-width:520px;
    background:#fff;
    border-radius:28px;
    padding:45px 30px;
    text-align:center;
    box-shadow:0 5px 25px rgba(0,0,0,0.05);
}

.success-icon{
    width:90px;
    height:90px;
    margin:auto;
    border-radius:50%;
    background:#dcfce7;
    color:#16a34a;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:38px;
    margin-bottom:22px;
}

.success-box h1{
    font-size:32px;
    margin-bottom:12px;
}

.success-box p{
    color:#666;
    line-height:1.7;
    margin-bottom:25px;
}

.order-id{
    background:#f3f4f6;
    padding:14px;
    border-radius:14px;
    font-size:15px;
    font-weight:600;
    margin-bottom:28px;
}

.action-buttons{
    display:flex;
    gap:14px;
}

.shop-btn,
.order-btn{
    flex:1;
    text-decoration:none;
    padding:15px;
    border-radius:16px;
    font-weight:600;
    font-size:14px;
}

.shop-btn{
    background:#2563eb;
    color:#fff;
}

.order-btn{
    background:#edf4ff;
    color:#2563eb;
}

@media(max-width:768px){

    .success-box{
        padding:35px 22px;
        border-radius:24px;
    }

    .success-box h1{
        font-size:26px;
    }

    .action-buttons{
        flex-direction:column;
    }

}

</style>

</head>
<body>

<div class="success-page">

<div class="success-box">

    <div class="success-icon">
        <i class="fas fa-check"></i>
    </div>

    <h1>Order Placed!</h1>

    <p>

        Your order has been placed successfully.
        Our team will contact you soon.

    </p>

    <div class="order-id">

        Order ID:
        #<?php echo $order_id; ?>

    </div>

    <div class="action-buttons">

        <a href="index.php" class="shop-btn">
            Continue Shopping
        </a>

        <a href="orders.php" class="order-btn">
            View Orders
        </a>

    </div>

</div>

</div>

</body>
</html>