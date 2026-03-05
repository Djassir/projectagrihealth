<?php

session_start();
include "database.php";

$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];
$role=$_POST['role'];

mysqli_query($conn,"
INSERT INTO users(name,email,password,role)
VALUES('$name','$email','$password','$role')
");

$id=mysqli_insert_id($conn);

$_SESSION['user_id']=$id;
$_SESSION['name']=$name;
$_SESSION['role']=$role;

header("Location: dashboard.php");

?>