<?php
include "db.php";
$errors=[]; $success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];
    if(strlen($username)<3) $errors[]="Username must be at least 3 chars.";
    if(strlen($password)<6) $errors[]="Password must be at least 6 chars.";
    if($password!==$confirm) $errors[]="Passwords do not match.";
    $check=mysqli_query($conn,"SELECT id FROM users WHERE username='".mysqli_real_escape_string($conn,$username)."'");
    if(mysqli_num_rows($check)>0) $errors[]="Username already exists.";
    if(empty($errors)){
        $hash=password_hash($password,PASSWORD_DEFAULT);
        mysqli_query($conn,"INSERT INTO users (username,password) VALUES ('$username','$hash')");
        $success="Registration successful! You can now <a href='login.php'>login</a>.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body{font-family:Arial;background:url('bg.jpg') no-repeat center center fixed;background-size:cover;display:flex;justify-content:center;align-items:center;height:100vh;transition:background 0.3s;}
        body.dark{background:url('darkbg.jpeg') no-repeat center center fixed;background-size:cover;}
        .container{background: rgba(255,255,255,0.9);padding:30px;border-radius:15px;box-shadow:0 5px 15px rgba(0,0,0,0.3);width:350px;}
        input{width:100%;padding:10px;margin:8px 0;border-radius:5px;border:1px solid #ccc;}
        button{width:100%;padding:10px;background:#4caf50;color:#fff;border:none;border-radius:5px;cursor:pointer;}
        button:hover{opacity:0.9;}
        .error{color:#f44336;margin:5px 0;}
        .success{color:#4caf50;margin:5px 0;}
        a{color:#2196f3;text-decoration:none;}
    </style>
</head>
<body>
<div class="container">
    <h2>Register</h2>
    <?php foreach($errors as $err) echo "<div class='error'>$err</div>"; ?>
    <?php if($success) echo "<div class='success'>$success</div>"; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    if(localStorage.getItem('theme')==='dark') $('body').addClass('dark');
});
</script>
</body>
</html>
