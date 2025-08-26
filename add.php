<?php
if($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST["task"])){
  $task = $_POST["task"];
  include("databaseconn.php");
  $sql = mysqli_query($connect,"INSERT INTO addtasks (title) VALUES('$task');");
  
} 
header("location: index.php");
exit();