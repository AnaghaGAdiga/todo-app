<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }
include "db.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - To-Do App</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body{font-family:'Segoe UI',sans-serif;margin:0;padding:0;min-height:100vh;display:flex;flex-direction:column;align-items:center;background:url('bg.jpg') no-repeat center center fixed;background-size:cover;transition:background 0.3s;color:#333;}
        body.dark{background:url('darkbg.jpeg') no-repeat center center fixed;background-size:cover;color:#f5f5f5;}
        .container{width:100%;max-width:600px;margin-top:50px;background: rgba(255,255,255,0.9);padding:30px;border-radius:15px;box-shadow:0 10px 25px rgba(0,0,0,0.3);}
        h2{text-align:center;margin-bottom:20px;}
        button{padding:8px 15px;border:none;border-radius:8px;cursor:pointer;transition:0.2s;}
        #toggle-theme{background:#ff9800;color:#fff;margin-bottom:15px;}
        #toggle-theme:hover{opacity:0.8;}
        form{display:flex;flex-wrap:wrap;margin-bottom:20px;gap:10px;}
        form input, form select{flex:1;padding:10px;border-radius:8px;border:1px solid #ccc;}
        form button{background:#4caf50;color:#fff;flex:none;padding:10px 20px;}
        ul{list-style:none;padding:0;}
        li{display:flex;justify-content:space-between;align-items:center;background:#f0f0f0;padding:10px 15px;margin-bottom:10px;border-radius:10px;transition:0.3s;}
        body.dark li{background:#3a3a3a;}
        li.completed{opacity:0.7;text-decoration:line-through;}
        li span.priority{font-weight:bold;margin-right:10px;}
        li button{margin-left:5px;background:#2196f3;color:#fff;font-size:0.8rem;}
        li button.delete-btn{background:#f44336;}
        #sort{margin-bottom:10px;}
        form.logout-btn button{background:#f44336;cursor:pointer;}
        form.logout-btn button:hover{opacity:0.8;transform:scale(1.05);transition:0.2s;}
    </style>
</head>
<body>
<div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>

    <!-- Logout Button -->
    <form method="POST" action="logout.php" class="logout-btn" style="text-align:center; margin-bottom:15px;">
        <button type="submit">Logout</button>
    </form>

    <button id="toggle-theme">Toggle Dark Mode</button>

    <form id="add-form">
        <input type="text" name="task" placeholder="Enter a task" required>
        <select name="priority" required>
            <option value="High">High Priority</option>
            <option value="Medium" selected>Medium Priority</option>
            <option value="Low">Low Priority</option>
        </select>
        <button type="submit">Add Task</button>
    </form>

    <label for="sort">Sort by: </label>
    <select id="sort">
        <option value="priority">Priority</option>
        <option value="date">Date Added</option>
    </select>

    <div id="task-list"><?php include "load_tasks.php"; ?></div>
</div>

<script>
$(document).ready(function(){
    if(localStorage.getItem('theme')==='dark') $('body').addClass('dark');

    $('#toggle-theme').click(function(){
        $('body').toggleClass('dark');
        localStorage.setItem('theme',$('body').hasClass('dark')?'dark':'light');
    });

    function loadTasks(sort='priority'){
        $('#task-list').load('load_tasks.php?sort='+sort);
    }

    $('#sort').change(function(){ loadTasks($(this).val()); });

    $('#add-form').submit(function(e){
        e.preventDefault();
        let taskVal = $('input[name="task"]').val();
        let priorityVal = $('select[name="priority"]').val();
        if(taskVal.trim()==='') return;
        $.post('ajax.php',{action:'add',task:taskVal,priority:priorityVal},function(){
            loadTasks($('#sort').val());
            $('input[name="task"]').val('');
        });
    });

    $(document).on('click','.done-btn',function(){
        let li=$(this).closest('li');
        let id=li.data('id');
        $.post('ajax.php',{action:'done',id:id},function(){ li.addClass('completed'); li.find('.done-btn').remove(); });
    });

    $(document).on('click','.delete-btn',function(){
        let li=$(this).closest('li');
        let id=li.data('id');
        $.post('ajax.php',{action:'delete',id:id},function(){ li.remove(); });
    });
});
</script>
</body>
</html>
