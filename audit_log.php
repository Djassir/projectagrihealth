<?php
include "database.php";

$logs=mysqli_query($conn,"SELECT * FROM bookings");
?>

<h2>Audit Log</h2>

<table>

<tr>
<th>ID</th>
<th>Buyer</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($logs)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['buyer_id']; ?></td>
<td><?php echo $row['status']; ?></td>

</tr>

<?php } ?>

</table>