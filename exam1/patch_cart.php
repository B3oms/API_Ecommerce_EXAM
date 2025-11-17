<?php
header("Content-Type: application/json");
require "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = $data["id"];            
$newQty = $data["quantity"];   

$stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
$stmt->bind_param("ii", $newQty, $id);
$stmt->execute();

echo json_encode(["message" => "Quantity updated successfully"]);
?>
