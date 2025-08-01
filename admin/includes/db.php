<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'health_assist_db'; // fixed from 'health'

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
