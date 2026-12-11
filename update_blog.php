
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
    $title = trim($data["title"] ?? "");
    $category = trim($data["category"] ?? "");
    $image = trim($data["image"] ?? "");
    $description = trim($data["description"] ?? "");

    if (
        $id === "" ||
        $title === "" ||
        $category === "" ||
        $description === ""
    ) {
        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Please fill all required fields."
        ]);

        exit();
    }

    $sql = "UPDATE blogs
            SET title = ?,
                category = ?,
                image = ?,
                description = ?,
                content = ?
            WHERE blog_id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $title,
        $category,
        $image,
        $description,
        $description,
        $id
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Blog updated successfully."
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to update blog."
    ]);

}

?>
