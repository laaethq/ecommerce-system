<?php
include 'connection.php';

$result = mysqli_query($conn,"SELECT * FROM customers");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customers</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Customers</h1>

<a href="add_customer.php" class="btn">Add Customer</a>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['customer_id']; ?></td>

<td>
<?php echo $row['first_name']." ".$row['last_name']; ?>
</td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td>
<a href="edit_customer.php?id=<?php echo $row['customer_id']; ?>" class="btn">
Edit
</a>

<a href="delete_customer.php?id=<?php echo $row['customer_id']; ?>" class="btn delete">
Delete
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>