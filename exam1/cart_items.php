<?php
header("Content-Type: application/json");
require "db.php";

$sql = "
SELECT cart.id, products.name, products.price, cart.quantity 
FROM cart
JOIN products ON cart.product_id = products.id
";

$result = $conn->query($sql);

$items = [];
while ($row = $result->fetch_assoc()) {
    $items[] = $row;
}

echo json_encode($items);
?>
