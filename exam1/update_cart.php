<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$cart_id = $_GET['id'];
$new_quantity = $data['quantity'];

if ($new_quantity) {
    $stmt = $pdo->prepare('UPDATE cart SET quantity = ? WHERE id = ?');
    $stmt->execute([$new_quantity, $cart_id]);

    echo json_encode(["message" => "Cart updated"]);
} else {
    echo json_encode(["error" => "Invalid quantity"]);
}
?>
