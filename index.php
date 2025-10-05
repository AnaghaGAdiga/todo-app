<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Welcome to My To-Do App</title>
    <style>
        body {
            font-family:'Segoe UI',sans-serif;
            margin:0; padding:0;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background: url('bg.jpg') no-repeat center center fixed;
            background-size: cover;
            transition: background 0.3s;
            color: #333;
        }
        body.dark {
            background: url('darkbg.jpeg') no-repeat center center fixed;
            background-size: cover;
        }
        .container {
            max-width:500px;
            padding:40px;
            background: rgba(255,255,255,0.9);
            border-radius:15px;
            box-shadow:0 10px 25px rgba(0,0,0,0.3);
            text-align:center;
        }
        h1{margin-bottom:20px;}
        a{display:inline-block;margin:10px;padding:10px 25px;border-radius:8px;text-decoration:none;color:#fff;font-weight:bold;transition:0.2s;}
        a.login{background:#2196f3;}
        a.register{background:#4caf50;}
        a:hover{opacity:0.8;}
        #toggle-theme{margin-top:20px;padding:8px 20px;border:none;border-radius:8px;background:#ff9800;color:#fff;cursor:pointer;transition:0.2s;}
        #toggle-theme:hover{opacity:0.8;}
    </style>
</head>
<body>
<div class="container">
    <h1>Welcome to My To-Do App</h1>
    <p>Organize your tasks and increase your productivity!</p>
    <a href="login.php" class="login">Login</a>
    <a href="register.php" class="register">Register</a>
    <br>
    <button id="toggle-theme">Toggle Dark Mode</button>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    if(localStorage.getItem('theme')==='dark') $('body').addClass('dark');
    $('#toggle-theme').click(function(){
        $('body').toggleClass('dark');
        localStorage.setItem('theme', $('body').hasClass('dark') ? 'dark' : 'light');
    });
});
</script>
</body>
</html>
