<?php

session_start();
include "database.php";

$listing=$_POST['listing_id'];
$quantity=$_POST['quantity'];

$buyer=$_SESSION['user_id'];

mysqli_query($conn,"
INSERT INTO bookings(listing_id,buyer_id,quantity,status)
VALUES('$listing','$buyer','$quantity','Pending')
");

header("Location: dashboard.php");

?>