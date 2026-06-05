<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tokentri_db"; 

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Η σύνδεση απέτυχε: " . mysqli_connect_error());
}


mysqli_set_charset($conn, "utf8mb4");
?>