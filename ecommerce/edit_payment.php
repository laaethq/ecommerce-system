<?php
include 'connection.php';

$id = $_GET['id'];

$payment = mysqli_query($conn,"
SELECT * FROM payments WHERE payment_id=$id
");

$row = mysqli_fetch_assoc($payment);

$orders = mysqli_query($conn,"SELECT * FROM orders");

if(isset($_POST['update'])){

$order_id = $_POST['order_id'];
$method = $_POST['method'];
$status = $_POST['status'];
$amount = $_POST['amount'];

mysqli_query($conn,"
UPDATE payments SET
order_id='$order_id',
payment_method='$method',
payment_status='$status',
amount='$amount'
WHERE payment_id=$id
");

header("Location: payments.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Payment</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Edit Payment</h1>

<form method="POST">

<select name="order_id">

<?php while($o=mysqli_fetch_assoc($orders)){ ?>

<option value="<?php echo $o['order_id']; ?>">
Order <?php echo $o['order_id']; ?>
</option>

<?php } ?>

</select>

<br><br>

<input type="text" name="method"
value="<?php echo $row['payment_method']; ?>">

<input type="text" name="status"
value="<?php echo $row['payment_status']; ?>">

<input type="text" name="amount"
value="<?php echo $row['amount']; ?>">

<br><br>

<button type="submit" name="update" class="btn">
Update
</button>

</form>

</div>

</body>
</html>