<?php
session_start();
include "php/db.php";

/* ================= LOGIN CHECK ================= */

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");
    exit();

}

$user_id = $_SESSION['user_id'];

$product_id = $_POST['product_id'];

/* ================= CHECK ALREADY EXISTS ================= */

$check = $conn->query("
SELECT * FROM cart
WHERE user_id='$user_id'
AND product_id='$product_id'
");

/* ================= IF EXISTS ================= */

if($check->num_rows > 0){

    $conn->query("
    UPDATE cart
    SET quantity = quantity + 1
    WHERE user_id='$user_id'
    AND product_id='$product_id'
    ");

}else{

    $conn->query("
    INSERT INTO cart(user_id, product_id, quantity)
    VALUES('$user_id','$product_id','1')
    ");

}

/* ================= REDIRECT ================= */

header("Location: products.php?added=1");
exit();

?>