<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: GET, PUT");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include_once __DIR__ . "/../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $student_id = $_GET['id'] ?? 0;
    
    $stmt = $conn->prepare("SELECT id, name, email, role, interests, level FROM users WHERE id = ? AND role = 'student'");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();
    
    if (!$student) {
        http_response_code(404);
        echo json_encode(["error" => "Student not found"]);
        exit;
    }

    echo json_encode($student);
    exit;
}
