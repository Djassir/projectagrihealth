<!DOCTYPE html>
<html>
<head>
<title>Add Listing</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Add Potato Listing</h2>

<form action="add_listing_process.php" method="POST">

<input type="text" name="sector" placeholder="Sector">

<input type="number" id="qty" name="quantity" placeholder="Quantity">

<input type="number" id="price" name="price" placeholder="Price">

<p>Total: <span id="total">0</span></p>

<button type="submit">Add Listing</button>

</form>

<script src="script.js"></script>

</body>
</html>