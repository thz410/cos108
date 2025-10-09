<?php
//data information
$server = "localhost:3308";
$username = "root";
$password = "";
$database = "cos108";

//database connection
$connect = mysqli_connect($server, $username, $password, $database) or die ("mysql_error");
?>