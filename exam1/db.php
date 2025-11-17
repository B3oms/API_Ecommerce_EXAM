<?php
$conn = new mysqli("localhost", "root", "", "exam_db");

if ($conn->connect_error) {
    die(json_encode(["error" => "DB Connection failed"]));
}
?>
