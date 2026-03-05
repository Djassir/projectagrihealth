<?php
session_start();
include "database.php";

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<nav>

<a href="dashboard.php">Dashboard</a>
<a href="add_listing.php">Add Listing</a>
<a href="booking.php">Listings</a>
<a href="manage_orders.php">Orders</a>
<a href="audit_log.php">Audit Log</a>
<a href="logout.php">Logout</a>

</nav>

<h1>Welcome <?php echo $_SESSION['name']; ?></h1>

<div class="card-container">

<div class="card">
<h3>Potato Listings</h3>
<p>
<?php
$r=mysqli_query($conn,"SELECT * FROM listings");
echo mysqli_num_rows($r);
?>
</p>
</div>

<div class="card">
<h3>Bookings</h3>
<p>
<?php
$r=mysqli_query($conn,"SELECT * FROM bookings");
echo mysqli_num_rows($r);
?>
</p>
</div>

</div>

</body>
</html>