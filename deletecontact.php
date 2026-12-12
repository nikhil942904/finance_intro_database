
<?php
// delete_contact.php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    exit;
}

// Allow only POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "success" => false,
        "message" => "Only POST method is allowed."
    ]);
    exit;
}

// Database connection
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "dharma_fin_solution"
);

if ($conn->connect_error) {
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed."
    ]);
    exit;
}

$conn->set_charset("utf8mb4");

// Get JSON data
$data = json_decode(file_get_contents("php://input"), true);

// Get message ID
$id = intval($data["id"] ?? 0);

// Validate ID
if ($id <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid contact message ID."
    ]);
    $conn->close();
    exit;
}

// Delete message
$sql = "DELETE FROM contact WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    if ($stmt->affected_rows > 0) {
        echo json_encode([
            "success" => true,
            "message" => "Contact message deleted successfully."
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Contact message not found."
        ]);
    }

} else {
    echo json_encode([
        "success" => false,
        "message" => "Failed to delete contact message."
    ]);
}

$stmt->close();
$conn->close();
?>
