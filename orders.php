<?php

session_start();

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");
    exit();
}

include "php/db.php";

$user_id = $_SESSION['user_id'];

$orders = $conn->query("
SELECT * FROM orders
WHERE user_id='$user_id'
ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html>
<head>

<title>My Orders</title>

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

.orders-page{
    max-width:1100px;
    margin:auto;
    padding:20px;
}

.orders-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.back-btn{
    background:#eee;
    color:#111;
    text-decoration:none;
    padding:10px 18px;
    border-radius:12px;
    font-weight:600;
}

.orders-list{
    display:flex;
    flex-direction:column;
    gap:22px;
}

.order-card{
    background:#fff;
    border-radius:24px;
    padding:24px;
    box-shadow:0 4px 18px rgba(0,0,0,0.05);
}

.order-head{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    flex-wrap:wrap;
    gap:10px;
}

.order-id{
    font-size:20px;
    font-weight:700;
}

.order-date{
    color:#666;
    font-size:14px;
}

.status{
    padding:10px 16px;
    border-radius:30px;
    font-size:13px;
    font-weight:600;
    text-transform:capitalize;
}

.placed{
    background:#dbeafe;
    color:#2563eb;
}

.processing{
    background:#fef3c7;
    color:#d97706;
}

.shipped{
    background:#ede9fe;
    color:#7c3aed;
}

.delivered{
    background:#dcfce7;
    color:#16a34a;
}

.cancelled{
    background:#fee2e2;
    color:#dc2626;
}

.products{
    display:flex;
    flex-direction:column;
    gap:16px;
    margin-bottom:22px;
}

.product-item{
    display:flex;
    align-items:center;
    gap:14px;
}

.product-item img{
    width:80px;
    height:80px;
    object-fit:contain;
    background:#f5f5f5;
    border-radius:14px;
    padding:8px;
}

.product-info{
    flex:1;
}

.product-info h4{
    font-size:15px;
    margin-bottom:5px;
}

.product-info span{
    color:#666;
    font-size:13px;
}

.order-footer{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:15px;
    border-top:1px solid #eee;
    padding-top:18px;
}

.payment{
    font-size:14px;
    color:#444;
}

.total{
    font-size:22px;
    font-weight:700;
    color:#2563eb;
}

.empty{
    background:#fff;
    padding:45px;
    border-radius:24px;
    text-align:center;
    font-size:18px;
    font-weight:600;
}

@media(max-width:768px){

    .order-card{
        padding:18px;
    }

    .order-head{
        align-items:flex-start;
    }

    .order-footer{
        flex-direction:column;
        align-items:flex-start;
    }

}

</style>

</head>
<body>

<div class="orders-page">

<div class="orders-top">

<a href="javascript:history.back()" class="back-btn">
    ← Back
</a>

    <h2>My Orders</h2>

</div>

<?php if($orders->num_rows > 0): ?>

<div class="orders-list">

<?php while($order = $orders->fetch_assoc()): ?>

<div class="order-card">

<div class="order-head">

<div>

    <div class="order-id">
        Order #<?php echo $order['id']; ?>
    </div>

    <div class="order-date">
        <?php echo date(
        "d M Y, h:i A",
        strtotime($order['created_at'])
        ); ?>
    </div>

</div>

<div class="status <?php echo $order['status']; ?>">

    <?php echo $order['status']; ?>

</div>

</div>

<div class="products">

<?php

$order_id = $order['id'];

$items = $conn->query("
SELECT order_items.*, products.name,
products.image

FROM order_items

JOIN products
ON order_items.product_id = products.id

WHERE order_items.order_id='$order_id'
");

while($item = $items->fetch_assoc()):
?>

<div class="product-item">

    <img src="images/<?php echo $item['image']; ?>">

    <div class="product-info">

        <h4>
            <?php echo $item['name']; ?>
        </h4>

        <span>
            Quantity:
            <?php echo $item['quantity']; ?>
        </span>

    </div>

</div>

<?php endwhile; ?>

</div>

<div class="order-footer">

<div class="payment">

    Payment:
    <b><?php echo strtoupper($order['payment_method']); ?></b>

    •

    <?php echo ucfirst($order['payment']); ?>

</div>

<div class="total">

    Rs. <?php echo $order['total_price']; ?>

</div>

</div>

</div>

<?php endwhile; ?>

</div>

<?php else: ?>

<div class="empty">
    No orders found.
</div>

<?php endif; ?>

</div>

</body>
</html>