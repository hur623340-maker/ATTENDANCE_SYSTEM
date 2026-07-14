<?php
include("config.php");

$message = "";

if(isset($_POST['register']))
{
    $fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = password_hash($_POST['password'],PASSWORD_DEFAULT);

    $check = mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");

    if(mysqli_num_rows($check)>0)
    {
        $message = "Username already exists.";
    }
    else
    {
        mysqli_query($conn,"
        INSERT INTO users(full_name,username,password)
        VALUES('$fullname','$username','$password')
        ");

        $message = "Registration Successful. Wait for Admin Approval.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Register</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="login-container">

<div class="login-box">

<h1>Create Account</h1>

<form method="POST">

<input
type="text"
name="fullname"
placeholder="Full Name"
required>

<input
type="text"
name="username"
placeholder="Username"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button
type="submit"
name="register">
Register
</button>

</form>

<br>

<a href="index.php" class="register-btn">
Back to Login
</a>

<br><br>

<b><?php echo $message; ?></b>

</div>

</div>

</body>
</html>