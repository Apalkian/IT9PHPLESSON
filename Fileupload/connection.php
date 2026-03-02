<?php
$servername ="localhost";   
$username = "root";
$password = "";
$dbname = "journal_system";
// create conncection
$conn = new mysqli($servername, $username, $password, $dbname);
//check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>