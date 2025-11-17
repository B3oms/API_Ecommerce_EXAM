<?php
header("Content-Type: application/json");
require "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$product_id = $data["product_id"];
$qty = $data["quantity"];

$stmt = $conn->prepare("INSERT INTO cart (product_id, quantity) VALUES (?, ?)");
$stmt->bind_param("ii", $product_id, $qty);
$stmt->execute();

echo json_encode(["message" => "Added to cart"]);
?>
