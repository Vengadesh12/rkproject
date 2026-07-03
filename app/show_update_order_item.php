<?php
$productId = $_GET['productId'];
$rate = $_GET['rate'];
$order_id = $_GET['order_id'];
$quantity = $_GET['quantity'];
$company_id = $_GET['company_id'];
$selected_date = $_COOKIE['selected_date'];
$category_id = $_GET['category_id'];
include '../connection.php';

$dele=mysqli_query($con,"DELETE FROM order_items where product_id='$productId' AND order_id='$order_id'");

if($quantity!=0)
{
    $total= $quantity*$rate;
    $insert=mysqli_query($con,"INSERT into order_items VALUES(DEFAULT,'$order_id','$selected_date','$company_id','$category_id','$productId','$quantity','$rate','$total','1')"); 
}




?>