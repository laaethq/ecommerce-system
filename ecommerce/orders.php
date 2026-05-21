<?php
include 'connection.php';

$result = mysqli_query($conn,"
SELECT orders.*, customers.first_name
FROM orders
JOIN customers
ON orders.customer_id=customers.customer_id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Orders</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Orders</h1>

<a href="add_order.php" class="btn">Add Order</a>

<table>

<tr>
<th>ID</th>
<th>Customer</th>
<th>Status</th>
<th>Total</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['order_id']; ?></td>
<td><?php echo $row['first_name']; ?></td>
<td><?php echo $row['order_status']; ?></td>
<td><?php echo $row['total_amount']; ?></td>

<td>

<a href="edit_order.php?id=<?php echo $row['order_id']; ?>" class="btn">
Edit
</a>

<a href="delete_order.php?id=<?php echo $row['order_id']; ?>" class="btn delete">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>