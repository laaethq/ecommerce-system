<?php
include 'connection.php';

$id = $_GET['id'];

$result = mysqli_query($conn,"
SELECT * FROM customers WHERE customer_id=$id
");

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $address    = $_POST['address'];

    mysqli_query($conn,"
    UPDATE customers SET
    first_name='$first_name',
    last_name='$last_name',
    email='$email',
    phone='$phone',
    address='$address'
    WHERE customer_id=$id
    ");

    header("Location: customers.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Edit Customer</h1>

<form method="POST">

<input type="text" name="first_name"
value="<?php echo $row['first_name']; ?>">

<input type="text" name="last_name"
value="<?php echo $row['last_name']; ?>">

<input type="email" name="email"
value="<?php echo $row['email']; ?>">

<input type="text" name="phone"
value="<?php echo $row['phone']; ?>">

<textarea name="address"><?php echo $row['address']; ?></textarea>

<br><br>

<button type="submit" name="update" class="btn">
Update
</button>

</form>

</div>

</body>
</html>