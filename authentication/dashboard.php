<?php
$logged_in = $_SESSION['authenticated'] ?? false;

if ($logged_in == false) {
    return header("Location:login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Protected</h1>
    <p>Only registered or logged user can access this page</p>
</body>
</html>