<?php
$connect = mysqli_connect("localhost", "root", "", "todoapp");

if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
};