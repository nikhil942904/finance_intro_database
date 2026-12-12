
<?php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}

// Database connection
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "dharma_fin_solution"
);

// Check connection
if ($conn->connect_error) {
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed."
    ]);
    exit;
}

// Get JSON data
$data = json_decode(file_get_contents("php://input"), true);

// Check ID
if (!isset($data["id"]) || !is_numeric($data["id"])) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid service ID."
    ]);
    exit;
}

$id = intval($data["id"]);

// Delete service
$stmt = $conn->prepare(
    "DELETE FROM services WHERE id = ?"
);

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    if ($stmt->affected_rows > 0) {
        echo json_encode([
            "success" => true,
            "message" => "Service deleted successfully."
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Service not found."
        ]);
    }

} else {
    echo json_encode([
        "success" => false,
        "message" => "Unable to delete service."
    ]);
}

$stmt->close();
$conn->close();

?>
