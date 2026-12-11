
<?php

header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    exit(0);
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

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "SELECT blog_id, id, title, category, image,
                   date, description, content
            FROM blogs
            WHERE status = 'Published'
            ORDER BY date DESC";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($blogs);

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        "error" => "Database connection failed"
    ]);
}
?>
