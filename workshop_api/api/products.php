<?php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ✅ แก้ตรงนี้
require_once __DIR__ . "/../config/database.php";

$method = $_SERVER['REQUEST_METHOD'];

try {

    switch ($method) {

        // =========================
        // GET : อ่านข้อมูลทั้งหมด
        // =========================
        case 'GET':

            $sql = "SELECT * FROM products ORDER BY id DESC";
            $result = $conn->query($sql);

            $products = [];
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }

            echo json_encode($products);
            break;


        // =========================
        // POST : เพิ่มข้อมูล
        // =========================
        case 'POST':

            $data = json_decode(file_get_contents("php://input"), true);

            if (!isset($data['product_name'], $data['price'])) {
                http_response_code(400);
                echo json_encode(["message" => "Missing data"]);
                exit;
            }

            $stmt = $conn->prepare(
                "INSERT INTO products (product_name, price) VALUES (?, ?)"
            );
            $stmt->bind_param("sd", $data['product_name'], $data['price']);
            $stmt->execute();

            echo json_encode([
                "message" => "Product created",
                "id" => $stmt->insert_id
            ]);
            break;


        // =========================
        // PUT : แก้ไขข้อมูล
        // =========================
        case 'PUT':

            $data = json_decode(file_get_contents("php://input"), true);

            if (!isset($data['id'], $data['product_name'], $data['price'])) {
                http_response_code(400);
                echo json_encode(["message" => "Missing data"]);
                exit;
            }

            $stmt = $conn->prepare(
                "UPDATE products SET product_name=?, price=? WHERE id=?"
            );
            $stmt->bind_param("sdi", $data['product_name'], $data['price'], $data['id']);
            $stmt->execute();

            echo json_encode(["message" => "Product updated"]);
            break;


        // =========================
        // DELETE : ลบข้อมูล
        // =========================
        case 'DELETE':

            $data = json_decode(file_get_contents("php://input"), true);

            if (!isset($data['id'])) {
                http_response_code(400);
                echo json_encode(["message" => "Missing id"]);
                exit;
            }

            $stmt = $conn->prepare(
                "DELETE FROM products WHERE id=?"
            );
            $stmt->bind_param("i", $data['id']);
            $stmt->execute();

            echo json_encode(["message" => "Product deleted"]);
            break;


        default:
            http_response_code(405);
            echo json_encode(["message" => "Method not allowed"]);
    }

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        "message" => "Server error",
        "error" => $e->getMessage()
    ]);
}
