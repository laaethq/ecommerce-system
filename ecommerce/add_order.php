<?php
include 'connection.php';

$customers = mysqli_query($conn,"SELECT * FROM customers");

if(isset($_POST['submit'])){

$customer_id = $_POST['customer_id'];
$status = $_POST['status'];
$total = $_POST['total'];

mysqli_query($conn,"
INSERT INTO orders(customer_id,order_status,total_amount)
VALUES('$customer_id','$status','$total')
");

header("Location: orders.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Order</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Add Order</h1>

<form method="POST">

<select name="customer_id">

<?php while($c=mysqli_fetch_assoc($customers)){ ?>

<option value="<?php echo $c['customer_id']; ?>">
<?php echo $c['first_name']; ?>
</option>

<?php } ?>

</select>

<br><br>

<input type="text" name="status" placeholder="Order Status">

<input type="text" name="total" placeholder="Total Amount">

<br><br>

<button type="submit" name="submit" class="btn">
Save
</button>

</form>

</div>

</body>
</html>