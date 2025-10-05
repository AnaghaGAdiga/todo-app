<?php
session_start();
include "db.php";
$user_id=$_SESSION['user_id']??0;
if(!$user_id) exit;

$action=$_POST['action']??'';

if($action==='add'){
    $task=mysqli_real_escape_string($conn,$_POST['task']);
    $priority=mysqli_real_escape_string($conn,$_POST['priority']);
    mysqli_query($conn,"INSERT INTO tasks(user_id,task,priority) VALUES($user_id,'$task','$priority')");
}

if($action==='done'){
    $id=(int)$_POST['id'];
    mysqli_query($conn,"UPDATE tasks SET status='done' WHERE id=$id AND user_id=$user_id");
}

if($action==='delete'){
    $id=(int)$_POST['id'];
    mysqli_query($conn,"DELETE FROM tasks WHERE id=$id AND user_id=$user_id");
}
