<?php
include "database.php";

$orders=mysqli_query($conn,"SELECT * FROM bookings");
?>

<h2>Manage Orders</h2>

<table>

<tr>
<th>ID</th>
<th>Quantity</th>
<th>Status</th>
<th>Update</th>
</tr>

<?php while($row=mysqli_fetch_assoc($orders)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td><?php echo $row['status']; ?></td>

<td>

<form action="update_status.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<select name="status">
<option>Pending</option>
<option>Approved</option>
<option>Collected</option>
</select>

<button>Update</button>

</form>

</td>

</tr>

<?php } ?>

</table>