<?php
header("Content-Type: application/json");
require "db.php";

if (!isset($_GET["id"])) {
    echo json_encode(["message" => "Missing cart item ID"]);
    exit;
}

$id = $_GET["id"];

$stmt = $conn->prepare("DELETE FROM cart WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

echo json_encode(["message" => "Item removed successfully"]);
?>
