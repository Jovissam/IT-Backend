<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Login account</h1>
    <p>You must be logged in to continue</p>

   <form action="authentication.php" method="post">
     <fieldset>
        <legend>Log in email and password</legend>
        <label for="Em">Username</label>
        <input type="text" name="name">
        <label for="Em">Email</label>
        <input type="text">
        <br>
        <label for="">Password</label>
        <input type="password" name="password">
        <button type="submit" name="register" value="register" class="btn btn-primary">Submit</button>
    </fieldset>
    <p>Already have an account? <a href="login.php">login account</a></p>
   </form>
</body>

</html>