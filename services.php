
<?php

// =====================================
// CORS SETTINGS
// =====================================

header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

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

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Database connection failed."
    ]);

    exit();
}

$conn->set_charset("utf8mb4");

// =====================================
// GET SERVICES
// =====================================

if ($_SERVER["REQUEST_METHOD"] === "GET") {

    $sql = "SELECT
                id,
                service,
                icon,
                title,
                description,
                features,
                created_at
            FROM services
            ORDER BY id DESC";

    $result = $conn->query($sql);

    if ($result) {

        $services = [];

        while ($row = $result->fetch_assoc()) {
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
            "message" => "Unable to fetch services."
        ]);
    }

    $conn->close();
    exit();
}

// =====================================
// ADD NEW SERVICE
// =====================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $data = json_decode(file_get_contents("php://input"), true);

    if (!is_array($data)) {
        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Invalid JSON data."
        ]);

        $conn->close();
        exit();
    }

    $service = trim($data["service"] ?? "");
    $title = trim($data["title"] ?? "");
    $description = trim($data["description"] ?? "");

    // Support both icon and image property
    $icon = trim($data["icon"] ?? $data["image"] ?? "");

    $features = trim($data["features"] ?? "");

    // Validate required fields
    if ($service === "" || $title === "" || $description === "") {

        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Service, title and description are required."
        ]);

        $conn->close();
        exit();
    }

    // Insert service into database
    $stmt = $conn->prepare(
        "INSERT INTO services
            (service, icon, title, description, features, created_at)
         VALUES
            (?, ?, ?, ?, ?, NOW())"
    );

    if (!$stmt) {

        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Unable to prepare SQL statement."
        ]);

        $conn->close();
        exit();
    }

    $stmt->bind_param(
        "sssss",
        $service,
        $icon,
        $title,
        $description,
        $features
    );

    if ($stmt->execute()) {

        echo json_encode([
            "success" => true,
            "message" => "Service added successfully.",
            "id" => $stmt->insert_id
        ]);

    } else {

        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Unable to add service: " . $stmt->error
        ]);
    }

    $stmt->close();
    $conn->close();
    exit();
}

// =====================================
// INVALID METHOD
// =====================================

http_response_code(405);

echo json_encode([
    "success" => false,
    "message" => "Method not allowed."
]);

$conn->close();

?>
