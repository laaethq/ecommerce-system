<?php
include 'connection.php';

$result = mysqli_query($conn,"
SELECT payments.*, orders.order_id
FROM payments
JOIN orders
ON payments.order_id=orders.order_id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Payments</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Payments</h1>

<a href="add_payment.php" class="btn">Add Payment</a>

<table>

<tr>
<th>ID</th>
<th>Order ID</th>
<th>Method</th>
<th>Status</th>
<th>Amount</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['payment_id']; ?></td>
<td><?php echo $row['order_id']; ?></td>
<td><?php echo $row['payment_method']; ?></td>
<td><?php echo $row['payment_status']; ?></td>
<td><?php echo $row['amount']; ?></td>

<td>

<a href="edit_payment.php?id=<?php echo $row['payment_id']; ?>" class="btn">
Edit
</a>

<a href="delete_payment.php?id=<?php echo $row['payment_id']; ?>" class="btn delete">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>