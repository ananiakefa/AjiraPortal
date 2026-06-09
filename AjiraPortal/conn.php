<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "ajira_qna_system";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed");
}
?>