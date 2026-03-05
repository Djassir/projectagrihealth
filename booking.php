<?php
include "database.php";

$listings=mysqli_query($conn,"SELECT * FROM listings");
?>

<h2>Potato Listings</h2>

<table>

<tr>
<th>Sector</th>
<th>Quantity</th>
<th>Price</th>
<th>Book</th>
</tr>

<?php while($row=mysqli_fetch_assoc($listings)){ ?>

<tr>

<td><?php echo $row['sector']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td><?php echo $row['price']; ?></td>

<td>

<form action="booking_process.php" method="POST">

<input type="hidden" name="listing_id" value="<?php echo $row['id']; ?>">

<input type="number" name="quantity">

<button type="submit">Book</button>

</form>

</td>

</tr>

<?php } ?>

</table>