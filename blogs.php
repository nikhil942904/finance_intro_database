
<?php

// =====================================
// CORS SETTINGS
// =====================================

header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit();
}

// =====================================
// DATABASE CONNECTION
// =====================================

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

    // =====================================
    // GET BLOGS
    // =====================================

    if ($_SERVER["REQUEST_METHOD"] === "GET") {

        $sql = "SELECT
                    blog_id AS id,
                    title,
                    category,
                    image,
                    `date`,
                    description,
                    content
                FROM blogs
                WHERE status = 'Published'
                ORDER BY `date` DESC";

        $stmt = $conn->prepare($sql);
        $stmt->execute();

        $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            "success" => true,
            "blogs" => $blogs
        ]);

        exit();
    }

    // =====================================
    // ADD NEW BLOG
    // =====================================

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        if (!is_array($data)) {
            http_response_code(400);

            echo json_encode([
                "success" => false,
                "message" => "Invalid JSON data."
            ]);

            exit();
        }

        $title = trim($data["title"] ?? "");
        $category = trim($data["category"] ?? "");
        $image = trim($data["image"] ?? "");
        $description = trim($data["description"] ?? "");

        if (
            $title === "" ||
            $category === "" ||
            $description === ""
        ) {
            http_response_code(400);

            echo json_encode([
                "success" => false,
                "message" => "Title, category, and description are required."
            ]);

            exit();
        }

        $content = $description;
        $date = date("Y-m-d");
        $status = "Published";

        $sql = "INSERT INTO blogs
                    (title, category, image, `date`,
                     description, content, status)
                VALUES
                    (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            $title,
            $category,
            $image,
            $date,
            $description,
            $content,
            $status
        ]);

        echo json_encode([
            "success" => true,
            "message" => "Blog added successfully."
        ]);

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

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Database error. Please check your blogs table columns."
    ]);

}

?>
