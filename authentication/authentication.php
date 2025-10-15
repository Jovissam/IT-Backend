<?php
session_start();
// Connect to DB

$mysql = new mysqli("localhost", 'root', '', "ecommerce");
if ($mysql->connect_error) {
    die("conectiom failed");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    // Collect data

    $name = mysqli_real_escape_string($mysql,  $_POST['name']);
    $email = mysqli_real_escape_string($mysql,  $_POST['email']);
    $password = mysqli_real_escape_string($mysql,  $_POST['password']);

    // Store data in DB
    $statement = "INSERT INTO users";
    $statement .= "(username, email, password) VALUES('$name', '$email', '$password')";
    $result = $mysql->query($statement);

    if ($result) {
        // Store in session
        $_SESSION['authenticated'] = true;
        // Redirect to dashboard
        return header("location:dashboard.php");
    } else {
        echo "Unable to register account";
    }
} 

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    # code...
}
