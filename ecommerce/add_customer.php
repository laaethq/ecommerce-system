<?php
include 'connection.php';

if(isset($_POST['submit'])){

    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $address    = $_POST['address'];

    mysqli_query($conn,"
    INSERT INTO customers(first_name,last_name,email,phone,address)
    VALUES('$first_name','$last_name','$email','$phone','$address')
    ");

    header("Location: customers.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Customer</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Add Customer</h1>

<form method="POST">

<input type="text" name="first_name" placeholder="First Name" required>

<input type="text" name="last_name" placeholder="Last Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="text" name="phone" placeholder="Phone">

<textarea name="address" placeholder="Address"></textarea>

<br><br>

<button type="submit" name="submit" class="btn">
Save
</button>

</form>

</div>

</body>
</html>