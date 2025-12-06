<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "rms001"; // change as per your setup

$conn = mysqli_connect($servername, $username, $password, $database);
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
?>
