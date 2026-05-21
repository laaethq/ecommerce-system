<?php
include 'connection.php';

$orders = mysqli_query($conn,"SELECT * FROM orders");

if(isset($_POST['submit'])){

$order_id = $_POST['order_id'];
$method = $_POST['method'];
$status = $_POST['status'];
$amount = $_POST['amount'];

mysqli_query($conn,"
INSERT INTO payments(order_id,payment_method,payment_status,amount)
VALUES('$order_id','$method','$status','$amount')
");

header("Location: payments.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Payment</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Add Payment</h1>

<form method="POST">

<select name="order_id">

<?php while($o=mysqli_fetch_assoc($orders)){ ?>

<option value="<?php echo $o['order_id']; ?>">
Order <?php echo $o['order_id']; ?>
</option>

<?php } ?>

</select>

<br><br>

<input type="text" name="method" placeholder="Payment Method">

<input type="text" name="status" placeholder="Payment Status">

<input type="text" name="amount" placeholder="Amount">

<br><br>

<button type="submit" name="submit" class="btn">
Save
</button>

</form>

</div>

</body>
</html>