
<?php

// Allow React frontend to access the API
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// Handle preflight request
if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    exit;
}

// Database connection
$host = "localhost";
$dbname = "dharma_fin_solution";
$username = "root";
$password = "";

try {

    // Connect to MySQL database
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $conn->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    // Check blog ID
    if (!isset($_GET["id"]) || empty($_GET["id"])) {

        http_response_code(400);

        echo json_encode([
            "error" => "Blog ID is required"
        ]);

        exit;
    }

    // Get blog ID from URL
    $id = $_GET["id"];

    // Fetch blog details
    $sql = "SELECT
                blog_id,
                id,
                title,
                category,
                image,
                date,
                description,
                content
            FROM blogs
            WHERE id = :id
            AND status = 'Published'
            LIMIT 1";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":id" => $id
    ]);

    // Fetch one blog
    $blog = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check blog exists
    if ($blog) {

        echo json_encode($blog);

    } else {

        http_response_code(404);

        echo json_encode([
            "error" => "Blog not found"
        ]);

    }

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "error" => "Database connection failed"
    ]);

}

?>
