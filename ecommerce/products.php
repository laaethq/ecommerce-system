<?php
include 'connection.php';

$result = mysqli_query($conn,"SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
<title>Products</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Products</h1>

<a href="add_product.php" class="btn">Add Product</a>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Price</th>
<th>Stock</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['product_id']; ?></td>
<td><?php echo $row['product_name']; ?></td>
<td><?php echo $row['price']; ?></td>
<td><?php echo $row['stock_quantity']; ?></td>

<td>

<a href="edit_product.php?id=<?php echo $row['product_id']; ?>" class="btn">
Edit
</a>

<a href="delete_product.php?id=<?php echo $row['product_id']; ?>" class="btn delete">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>