<?php
// saveconnect.php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    exit;
}

// Allow only POST requests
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

// Read JSON data
$data = json_decode(file_get_contents("php://input"), true);

// Get form fields
$name = trim($data["name"] ?? "");
$email = trim($data["email"] ?? "");
$phone = trim($data["phone"] ?? "");
$message = trim($data["message"] ?? "");

// Validate fields
if ($name === "" || $email === "" || $message === "") {
    echo json_encode([
        "success" => false,
        "message" => "Name, email and message are required."
    ]);
    $conn->close();
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid email address."
    ]);
    $conn->close();
    exit;
}

// Insert message into database
$sql = "INSERT INTO contact
        (id, name, email, phone, message)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ssss",
    $name,
    $email,
    $phone,
    $message
);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Connect message saved successfully."
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Failed to save connect message."
    ]);
}

$stmt->close();
$conn->close();
?>