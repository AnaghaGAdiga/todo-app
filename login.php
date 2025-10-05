<?php
session_start();
include "db.php";
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $username=trim($_POST['username']);
    $password=$_POST['password'];
    $result=mysqli_query($conn,"SELECT * FROM users WHERE username='".mysqli_real_escape_string($conn,$username)."'");
    $user=mysqli_fetch_assoc($result);
    if($user && password_verify($password,$user['password'])){
        $_SESSION['user_id']=$user['id'];
        $_SESSION['username']=$user['username'];
        header("Location: dashboard.php"); exit;
    }else{ $error="Invalid username or password."; }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body{font-family:Arial;background:url('bg.jpg') no-repeat center center fixed;background-size:cover;display:flex;justify-content:center;align-items:center;height:100vh;transition:background 0.3s;}
        body.dark{background:url('darkbg.jpeg') no-repeat center center fixed;background-size:cover;}
        .container{background: rgba(255,255,255,0.9);padding:30px;border-radius:15px;box-shadow:0 5px 15px rgba(0,0,0,0.3);width:350px;}
        input{width:100%;padding:10px;margin:8px 0;border-radius:5px;border:1px solid #ccc;}
        button{width:100%;padding:10px;background:#2196f3;color:#fff;border:none;border-radius:5px;cursor:pointer;}
        button:hover{opacity:0.9;}
        .error{color:#f44336;margin:5px 0;}
        a{color:#4caf50;text-decoration:none;}
    </style>
</head>
<body>
<div class="container">
    <h2>Login</h2>
    <?php if($error) echo "<div class='error'>$error</div>"; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="register.php">Register</a></p>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    if(localStorage.getItem('theme')==='dark') $('body').addClass('dark');
});
</script>
</body>
</html>
