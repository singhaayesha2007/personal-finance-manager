<?php
$conn = new mysqli("localhost", "root", "", "finance_manager");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>