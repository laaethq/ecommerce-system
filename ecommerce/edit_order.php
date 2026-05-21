<?php
include 'connection.php';

$id = $_GET['id'];

$order = mysqli_query($conn,"
SELECT * FROM orders WHERE order_id=$id
");

$row = mysqli_fetch_assoc($order);

$customers = mysqli_query($conn,"SELECT * FROM customers");

if(isset($_POST['update'])){

$customer_id = $_POST['customer_id'];
$status = $_POST['status'];
$total = $_POST['total'];

mysqli_query($conn,"
UPDATE orders SET
customer_id='$customer_id',
order_status='$status',
total_amount='$total'
WHERE order_id=$id
");

header("Location: orders.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Order</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Edit Order</h1>

<form method="POST">

<select name="customer_id">

<?php while($c=mysqli_fetch_assoc($customers)){ ?>

<option value="<?php echo $c['customer_id']; ?>">

<?php echo $c['first_name']; ?>

</option>

<?php } ?>

</select>

<br><br>

<input type="text" name="status"
value="<?php echo $row['order_status']; ?>">

<input type="text" name="total"
value="<?php echo $row['total_amount']; ?>">

<br><br>

<button type="submit" name="update" class="btn">
Update
</button>

</form>

</div>

</body>
</html>