<?php
// $host = "localhost";
// $user = "root";
// $password = "";   
// $database = "User_db";

// $conn = mysqli_connect($host, $user, $password, $database);

// if (!$conn) {
//     die("Database connection failed: " . mysqli_connect_error());
// }
?>


<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "User_db";

$conn = new mysqli($host, $user, $password, $database);
if($conn->connect_error) {
    die("connection failed: ". $conn->connect_error);
}

?>