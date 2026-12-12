
<?php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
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
        "message" => "Database connection failed"
    ]);
    exit;
}

$conn->set_charset("utf8mb4");

// Fetch contact messages
$sql = "SELECT id, name, email, phone, service, message
        FROM contact
        ORDER BY id DESC";

$result = $conn->query($sql);

if ($result) {

    $messages = [];

    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }

    echo json_encode([
        "success" => true,
        "messages" => $messages
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Unable to fetch messages"
    ]);

}

$conn->close();

?>
