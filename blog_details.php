
<?php

header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    exit;
}

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "dharma_fin_solution"
);

if ($conn->connect_error) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Database connection failed"
    ]);

    exit;
}

$conn->set_charset("utf8mb4");

$blogId = $_GET["id"] ?? "";

if ($blogId === "") {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Blog ID is required"
    ]);

    exit;
}

// Search using numeric blog_id
$stmt = $conn->prepare(
    "SELECT blog_id, id, title, category, image,
            date, description, content
     FROM blogs
     WHERE blog_id = ?
     AND status = 'Published'
     LIMIT 1"
);

$stmt->bind_param("i", $blogId);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $blog = $result->fetch_assoc();

    echo json_encode([
        "success" => true,
        "blog" => $blog
    ]);

} else {

    http_response_code(404);

    echo json_encode([
        "success" => false,
        "message" => "Blog not found"
    ]);
}

$stmt->close();
$conn->close();

?>
