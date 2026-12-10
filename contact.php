<?php

header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    exit();
}

$host = "localhost";
$dbname = "dharma_fin_solution";
$username = "root";
$password = "";

try {

    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $conn->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $data = json_decode(
        file_get_contents("php://input"),
        true
    );

    $sql = "INSERT INTO contact
            (name, email, phone, service, message)
            VALUES
            (:name, :email, :phone, :service, :message)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":name" => $data["name"],
        ":email" => $data["email"],
        ":phone" => $data["phone"],
        ":service" => $data["service"],
        ":message" => $data["message"]
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Contact saved successfully"
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    error_log($e->getMessage());

    echo json_encode([
        "success" => false,
        "message" => "Database connection or insert failed"
    ]);
}
?>