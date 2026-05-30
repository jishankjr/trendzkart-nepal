<?php

session_start();
include "php/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])){

    $uid = $_SESSION['user_id'];

    $product_id = $_GET['id'];

    $conn->query("
    DELETE FROM cart
    WHERE user_id='$uid'
    AND product_id='$product_id'
    ");

}

header("Location: cart.php");
exit();

?>