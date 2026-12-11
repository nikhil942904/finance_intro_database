
<?php

header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Method not allowed."
    ]);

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

    $id = $data["id"] ?? "";

    if ($id === "") {

        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Blog ID is required."
        ]);

        exit();
    }

    $sql = "DELETE FROM blogs WHERE blog_id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {

        echo json_encode([
            "success" => true,
            "message" => "Blog deleted successfully."
        ]);

    } else {

        echo json_encode([
            "success" => false,
            "message" => "Blog not found."
        ]);

    }

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to delete blog."
    ]);

}

?>
