<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "ml_realestate";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
  die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}
?>