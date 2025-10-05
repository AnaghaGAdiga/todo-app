<?php
include "db.php";
session_start();
$user_id = $_SESSION['user_id'] ?? 0;
if(!$user_id) exit;

$sort = $_GET['sort'] ?? 'priority';
$orderBy = $sort === 'date' ? 'created_at DESC' : "FIELD(priority,'High','Medium','Low') ASC, created_at DESC";

$tasks = mysqli_query($conn, "SELECT * FROM tasks WHERE user_id=$user_id ORDER BY $orderBy");

echo "<ul>";
while($row = mysqli_fetch_assoc($tasks)){
    $completedClass = $row['status'] === 'done' ? 'completed' : '';

    // Priority color
    $priorityColor = '';
    switch($row['priority']){
        case 'High': $priorityColor = 'red'; break;
        case 'Medium': $priorityColor = 'orange'; break;
        case 'Low': $priorityColor = 'green'; break;
    }

    echo "<li data-id='{$row['id']}' class='$completedClass'>";
    echo "<span class='priority' style='color:$priorityColor'>[{$row['priority']}]</span> ";
    echo htmlspecialchars($row['task']);
    if($row['status'] === 'pending'){
        echo " <button class='done-btn'>Done</button>";
    }
    echo " <button class='delete-btn'>Delete</button>";
    echo "</li>";
}
echo "</ul>";
?>
