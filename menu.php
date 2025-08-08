<?php
include 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $res = $conn->query("SELECT * FROM menu");
    $menu = [];
    while ($row = $res->fetch_assoc()) {
        $menu[] = $row;
    }
    echo json_encode($menu);
}

if ($method === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stmt = $conn->prepare("INSERT INTO menu (name, price) VALUES (?, ?)");
    $stmt->bind_param("sd", $name, $price);
    echo json_encode(['success' => $stmt->execute()]);
}

if ($method === 'PUT') {
    parse_str(file_get_contents("php://input"), $data);
    $id = $data['id'];
    $name = $data['name'];
    $price = $data['price'];
    $stmt = $conn->prepare("UPDATE menu SET name=?, price=? WHERE id=?");
    $stmt->bind_param("sdi", $name, $price, $id);
    echo json_encode(['success' => $stmt->execute()]);
}

if ($method === 'DELETE') {
    parse_str(file_get_contents("php://input"), $data);
    $id = $data['id'];
    $stmt = $conn->prepare("DELETE FROM menu WHERE id=?");
    $stmt->bind_param("i", $id);
    echo json_encode(['success' => $stmt->execute()]);
}
$conn->close();
