<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "lms_btec";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>