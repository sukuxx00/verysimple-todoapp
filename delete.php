<?php

if($_SERVER["REQUEST_METHOD"] === "POST"){
  $id = $_POST['delete_title'];
  include("databaseconn.php");
  $sql = mysqli_query($connect,"DELETE FROM addtasks WHERE id =$id ;");

} 
header("location: index.php");
exit();

