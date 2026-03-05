<?php

session_start();
include "database.php";

$sector=$_POST['sector'];
$quantity=$_POST['quantity'];
$price=$_POST['price'];

$farmer=$_SESSION['user_id'];

mysqli_query($conn,"
INSERT INTO listings(farmer_id,sector,quantity,price)
VALUES('$farmer','$sector','$quantity','$price')
");

header("Location: dashboard.php");

?>