<?php
include 'connection.php';

$id = $_GET['id'];

$result = mysqli_query($conn,"
SELECT * FROM products WHERE product_id=$id
");

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$product_name = $_POST['product_name'];
$description = $_POST['description'];
$price = $_POST['price'];
$stock = $_POST['stock'];

mysqli_query($conn,"
UPDATE products SET
product_name='$product_name',
description='$description',
price='$price',
stock_quantity='$stock'
WHERE product_id=$id
");

header("Location: products.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Edit Product</h1>

<form method="POST">

<input type="text" name="product_name"
value="<?php echo $row['product_name']; ?>">

<textarea name="description"><?php echo $row['description']; ?></textarea>

<input type="text" name="price"
value="<?php echo $row['price']; ?>">

<input type="text" name="stock"
value="<?php echo $row['stock_quantity']; ?>">

<br><br>

<button type="submit" name="update" class="btn">
Update
</button>

</form>

</div>

</body>
</html>