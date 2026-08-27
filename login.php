<?php

require_once "config/db.php";

$message = "";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users 
            WHERE email='$email' AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $message = "Login Successful";
    } else {
        $message = "Invalid Email or Password";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
</head>

<body>

<h2>User Login</h2>

<?php
echo $message;
?>

<br><br>

<form method="POST">

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="login">
        Login
    </button>

</form>

</body>
</html>