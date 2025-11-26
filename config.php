<?php
$serverusername ="localhost";
$username = "root";
$password = "";
$dbname = "libray";

$conn = new mysqli($serverusername,$username,$password,$dbname);

if($conn->connect_error){
    die("yo shit failed". $conn->connect_error);
}

?>