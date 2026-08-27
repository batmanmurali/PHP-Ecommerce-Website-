<?php

require_once "config/db.php";

if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO users (name, email, password, phone)
            VALUES ('$name', '$email', '$password', '$phone')";

    if (mysqli_query($conn, $sql)) {
        echo "Registration Successful";
    } else {
        echo "Registration Failed";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
</head>

<body>

<h2>User Registration</h2>

<form method="POST">

    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <label>Phone:</label><br>
    <input type="text" name="phone" required><br><br>

    <button type="submit" name="register">
        Register
    </button>

</form>

</body>
</html>