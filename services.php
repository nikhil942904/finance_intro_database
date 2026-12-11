
<?php

// =====================================
// CORS SETTINGS
// =====================================

header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

// Handle OPTIONS request
if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit();
}

// =====================================
// DATABASE CONNECTION
// =====================================

$host = "localhost";
$username = "root";
$password = "";
$database = "dharma_fin_solution";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

// Check database connection
if ($conn->connect_error) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Database connection failed: " . $conn->connect_error
    ]);

    exit();
}

// Set character encoding
$conn->set_charset("utf8mb4");

// =====================================
// FETCH SERVICES
// =====================================

$sql = "SELECT service_id, icon, title, description, features
        FROM services
        ORDER BY id ASC";

$result = $conn->query($sql);

$services = [];

if ($result) {

    while ($row = $result->fetch_assoc()) {

        // Convert features into an array
        if (!empty($row["features"])) {

            $row["features"] = array_map(
                "trim",
                explode(",", $row["features"])
            );

        } else {

            $row["features"] = [];

        }

        $services[] = $row;
    }

    echo json_encode([
        "success" => true,
        "services" => $services
    ]);

} else {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "SQL Error: " . $conn->error
    ]);

}

// =====================================
// CLOSE CONNECTION
// =====================================

$conn->close();

?>
