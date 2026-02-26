<?php
include '../db_connect.php';

// This SQL JOINs courses and users to get the instructor's name
$sql = "SELECT 
            c.id, 
            c.title, 
            c.description, 
            c.price, 
            c.category, 
            c.image, 
            c.rating,
            c.level,
            c.duration_weeks,
            u.name AS instructorName 
        FROM courses c 
        JOIN users u ON c.teacher_id = u.id
        WHERE u.role = 'teacher'";

$result = $conn->query($sql);

if ($result) {
    $courses = $result->fetch_all(MYSQLI_ASSOC);
    http_response_code(200);
    echo json_encode($courses);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Failed to fetch courses", "message" => $conn->error]);
}

$conn->close();
?>