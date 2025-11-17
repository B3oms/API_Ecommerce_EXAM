<?php
header("Content-Type: application/json");
require "db.php";

$sql = "SELECT cart.id, product_id, quantity, price FROM cart 
JOIN products ON cart.product_id = products.id";
$result = $conn->query($sql);

$total = 0;
$items = [];

while ($row = $result->fetch_assoc()) {
    $total += $row["price"] * $row["quantity"];
    $items[] = $row;
}

if (empty($items)) {
    echo json_encode(["message" => "Cart is empty"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO orders (total) VALUES (?)");
$stmt->bind_param("d", $total);
$stmt->execute();

$order_id = $stmt->insert_id;

foreach ($items as $item) {
    $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
    $stmt2->bind_param("iii", $order_id, $item["product_id"], $item["quantity"]);
    $stmt2->execute();
}

$conn->query("DELETE FROM cart");

echo json_encode(["message" => "Order placed! Total = $" . $total]);
?>
