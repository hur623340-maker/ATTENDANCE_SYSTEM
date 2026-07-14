<?php
session_start();
include("config.php");

if(isset($_POST['username']) && isset($_POST['password']))
{
    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");

    if(mysqli_num_rows($query)==1)
    {
        $user = mysqli_fetch_assoc($query);

        if(password_verify($password,$user['password']))
        {
            if($user['status']!="approved")
            {
                die("Your account is waiting for Admin Approval.");
            }

            $_SESSION['id']=$user['id'];
            $_SESSION['name']=$user['full_name'];
            $_SESSION['role']=$user['role'];

            if($user['role']=="admin")
            {
                header("Location: admin/dashboard.php");
            }
            else
            {
                header("Location: user/dashboard.php");
            }

            exit();
        }
        else
        {
            echo "Wrong Password";
        }
    }
    else
    {
        echo "Username Not Found";
    }
}
?>