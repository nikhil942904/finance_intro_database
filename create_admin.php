
<?php
header("Content-Type: application/json; charset=UTF-8");

// =========================================
// DATABASE CONNECTION
// =========================================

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

// Check database connection
if ($conn->connect_error) {
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed."
    ]);
    exit;
}

$conn->set_charset("utf8mb4");

// =========================================
// ADMIN ACCOUNT DETAILS
// =========================================

$adminUsername = "dharma";
$adminPassword = "dharma@123";

// =========================================
// HASH PASSWORD
// =========================================

$hashedPassword = password_hash(
    $adminPassword,
    PASSWORD_DEFAULT
);

// =========================================
// CREATE OR UPDATE ADMIN ACCOUNT
// =========================================

$stmt = $conn->prepare(
    "INSERT INTO admin_users (username, password)
     VALUES (?, ?)
     ON DUPLICATE KEY UPDATE password = VALUES(password)"
);

$stmt->bind_param(
    "ss",
    $adminUsername,
    $hashedPassword
);

// =========================================
// EXECUTE QUERY
// =========================================

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Admin account created or updated successfully.",
        "username" => $adminUsername
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error creating admin account."
    ]);
}

// =========================================
// CLOSE CONNECTION
// =========================================

$stmt->close();
$conn->close();

?>
