
<?php

// =====================================
// CORS SETTINGS
// =====================================

header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// =====================================
// HANDLE OPTIONS REQUEST
// =====================================

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit();
}

// =====================================
// ONLY ALLOW POST
// =====================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Method not allowed"
    ]);

    exit();
}

// =====================================
// SESSION SETTINGS
// =====================================

session_set_cookie_params([
    "httponly" => true,
    "secure" => false,
    "samesite" => "Lax",
    "path" => "/"
]);

session_start();

// =====================================
// DATABASE CONNECTION
// =====================================

$host = "localhost";
$dbUsername = "root";
$dbPassword = "";
$database = "dharma_fin_solution";

$conn = new mysqli(
    $host,
    $dbUsername,
    $dbPassword,
    $database
);

if ($conn->connect_error) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Database connection failed"
    ]);

    exit();
}

$conn->set_charset("utf8mb4");

// =====================================
// GET LOGIN DATA
// =====================================

$data = json_decode(
    file_get_contents("php://input"),
    true
);

if (!is_array($data)) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Invalid request data"
    ]);

    exit();
}

$adminUsername = trim($data["username"] ?? "");
$adminPassword = $data["password"] ?? "";

// =====================================
// VALIDATE INPUT
// =====================================

if ($adminUsername === "" || $adminPassword === "") {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Please enter username and password"
    ]);

    exit();
}

// =====================================
// CHECK ADMIN ACCOUNT
// =====================================

$stmt = $conn->prepare(
    "SELECT id, username, password
     FROM admin_users
     WHERE username = ?
     LIMIT 1"
);

$stmt->bind_param("s", $adminUsername);
$stmt->execute();

$result = $stmt->get_result();

// =====================================
// VERIFY PASSWORD
// =====================================

if ($result->num_rows === 1) {

    $admin = $result->fetch_assoc();

    if (password_verify(
        $adminPassword,
        $admin["password"]
    )) {

        // Regenerate session ID
        session_regenerate_id(true);

        // Store admin session
        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_username"] = $admin["username"];

        echo json_encode([
            "success" => true,
            "message" => "Login successful",
            "username" => $admin["username"]
        ]);

    } else {

        http_response_code(401);

        echo json_encode([
            "success" => false,
            "message" => "Invalid username or password"
        ]);
    }

} else {

    http_response_code(401);

    echo json_encode([
        "success" => false,
        "message" => "Invalid username or password"
    ]);
}

// =====================================
// CLOSE CONNECTION
// =====================================

$stmt->close();
$conn->close();

?>
