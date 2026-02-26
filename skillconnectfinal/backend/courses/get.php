<?php
include '../db_connect.php';

// Get course ID from URL query parameter
if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(["error" => "Course ID is required"]);
    exit();
}

$course_id = intval($_GET['id']);

$stmt = $conn->prepare(
    "SELECT 
        c.*, 
        u.name AS instructorName 
    FROM courses c 
    JOIN users u ON c.teacher_id = u.id 
    WHERE c.id = ?"
);
$stmt->bind_param("i", $course_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $course = $result->fetch_assoc();
    http_response_code(200);
    echo json_encode($course);
} else {
    http_response_code(404);
    echo json_encode(["error" => "Course not found"]);
}

$stmt->close();
$conn->close();
?>