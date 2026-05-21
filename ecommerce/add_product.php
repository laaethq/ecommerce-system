<?php
include 'connection.php';

if(isset($_POST['submit'])){

$product_name = $_POST['product_name'];
$description = $_POST['description'];
$price = $_POST['price'];
$stock = $_POST['stock'];

mysqli_query($conn,"
INSERT INTO products(product_name,description,price,stock_quantity)
VALUES('$product_name','$description','$price','$stock')
");

header("Location: products.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Add Product</h1>

<form method="POST">

<input type="text" name="product_name" placeholder="Product Name" required>

<textarea name="description" placeholder="Description"></textarea>

<input type="text" name="price" placeholder="Price">

<input type="text" name="stock" placeholder="Stock Quantity">

<br><br>

<button type="submit" name="submit" class="btn">
Save
</button>

</form>

</div>

</body>
</html>