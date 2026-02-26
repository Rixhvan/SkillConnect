<?php
include '../db_connect.php';

if (!isset($_GET['courseId'])) {
    http_response_code(400);
    echo json_encode(["error" => "Course ID is required"]);
    exit();
}

$course_id = intval($_GET['courseId']);

// Get all students (id and name) enrolled in this specific course
$stmt = $conn->prepare(
    "SELECT u.id, u.name 
     FROM users u
     JOIN enrollments e ON u.id = e.student_id
     WHERE e.course_id = ? AND u.role = 'student'"
);

$stmt->bind_param("i", $course_id);
$stmt->execute();
$result = $stmt->get_result();
$students = $result->fetch_all(MYSQLI_ASSOC);

http_response_code(200);
echo json_encode($students);

$stmt->close();
$conn->close();
?>