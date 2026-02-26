<?php
include '../db_connect.php';

// ** THE FIX: Use userId **
if (!isset($_GET['userId'])) {
    http_response_code(400);
    echo json_encode(["error" => "Teacher User ID is required"]);
    exit();
}

$teacher_id = intval($_GET['userId']); // Use the ID

// Get all courses taught by this specific teacher ID
$stmt = $conn->prepare(
    "SELECT * FROM courses WHERE teacher_id = ?"
);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result) {
    $courses = $result->fetch_all(MYSQLI_ASSOC);
    http_response_code(200);
    echo json_encode($courses);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Failed to fetch teacher courses", "message" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>