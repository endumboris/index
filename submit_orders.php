<?php
header("Content-Type: application/json");

// Check if POST is JSON
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["success" => false, "message" => "Invalid data."]);
    exit;
}

// Sanitize and validate inputs
$name = trim($data['name'] ?? '');
$phone = trim($data['phone'] ?? '');
$address = trim($data['address'] ?? '');
$items = trim($data['items'] ?? '');
$total_price = floatval($data['total_price'] ?? 0);

if (!$name || !$phone || !$address || !$items || $total_price <= 0) {
    echo json_encode(["success" => false, "message" => "Incomplete or invalid input."]);
    exit;
}

// DB config
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "divine_db1";

// Connect
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "❌ DB connection failed."]);
    exit;
}

// 1. Check if customer already exists
$stmt = $conn->prepare("SELECT id FROM customers WHERE phone = ?");
$stmt->bind_param("s", $phone);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($customer_id);
    $stmt->fetch();
} else {
    $stmt->close();
    $insert = $conn->prepare("INSERT INTO customers (name, phone, address) VALUES (?, ?, ?)");
    $insert->bind_param("sss", $name, $phone, $address);
    if ($insert->execute()) {
        $customer_id = $insert->insert_id;
    } else {
        echo json_encode(["success" => false, "message" => "❌ Failed to save customer."]);
        $conn->close();
        exit;
    }
    $insert->close();
}
$stmt->close();

// 2. Insert order
$order = $conn->prepare("INSERT INTO orders (customer_id, items, total_price) VALUES (?, ?, ?)");
$order->bind_param("isd", $customer_id, $items, $total_price);

if ($order->execute()) {
    echo json_encode([
        "success" => true,
        "order_id" => $order->insert_id
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "❌ Failed to place order."
    ]);
}

$order->close();
$conn->close();
