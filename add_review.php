<?php

session_start();

include "php/db.php";

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");
    exit();
}

if(isset($_POST['submit_review'])){

    $user_id = $_SESSION['user_id'];

    $product_id = $_POST['product_id'];

    $comment = mysqli_real_escape_string(
        $conn,
        $_POST['comment']
    );

    if($comment != ""){

        $conn->query("
        INSERT INTO reviews(
        user_id,
        product_id,
        comment
        )

        VALUES(
        '$user_id',
        '$product_id',
        '$comment'
        )
        ");
    }

    header("Location: product.php?id=$product_id");
    exit();
}
?>