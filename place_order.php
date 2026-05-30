<?php

session_start();

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");
    exit();
}

include "php/db.php";

$user_id = $_SESSION['user_id'];

/* GET FORM DATA */

$fullname = mysqli_real_escape_string(
$conn,
$_POST['fullname']
);

$phone = mysqli_real_escape_string(
$conn,
$_POST['phone']
);

$address = mysqli_real_escape_string(
$conn,
$_POST['address']
);

$payment_method = mysqli_real_escape_string(
$conn,
$_POST['payment_method']
);

/* GET CART ITEMS */

$cart = $conn->query("
SELECT cart.*, products.new_price

FROM cart

JOIN products
ON cart.product_id = products.id

WHERE cart.user_id='$user_id'
");

if($cart->num_rows == 0){

    header("Location: cart.php");
    exit();
}

/* CALCULATE TOTAL */

$subtotal = 0;
$delivery_charge = 150;

$cart_items = [];

while($row = $cart->fetch_assoc()){

    $item_total =
    $row['new_price'] * $row['quantity'];

    $subtotal += $item_total;

    $cart_items[] = $row;
}

$total_price = $subtotal + $delivery_charge;

/* INSERT ORDER */

$conn->query("
INSERT INTO orders(

user_id,
total_price,
status,
address,
fullname,
phone,
subtotal,
delivery_charge,
payment,
payment_method

)

VALUES(

'$user_id',
'$total_price',
'placed',
'$address',
'$fullname',
'$phone',
'$subtotal',
'$delivery_charge',
'pending',
'$payment_method'

)
");

/* GET ORDER ID */

$order_id = $conn->insert_id;

/* INSERT ORDER ITEMS */

foreach($cart_items as $item){

    $product_id = $item['product_id'];

    $quantity = $item['quantity'];

    $conn->query("
    INSERT INTO order_items(

    order_id,
    product_id,
    quantity

    )

    VALUES(

    '$order_id',
    '$product_id',
    '$quantity'

    )
    ");
}

/* CLEAR CART */

$conn->query("
DELETE FROM cart
WHERE user_id='$user_id'
");

/* REDIRECT */

header("Location: order_success.php?id=$order_id");
exit();

?>