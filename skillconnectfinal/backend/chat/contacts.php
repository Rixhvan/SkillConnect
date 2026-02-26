<?php
include '../db_connect.php';

if (!isset($_GET['userId']) || !isset($_GET['role'])) {
    http_response_code(400);
    echo json_encode(["error" => "User ID and role are required"]);
    exit();
}

$user_id = intval($_GET['userId']);
$role = $_GET['role'];
$contacts = [];

if ($role == 'student') {
    // A student can chat with teachers of courses they are enrolled in
    $stmt = $conn->prepare(
        "SELECT DISTINCT u.id, u.name 
         FROM users u
         JOIN courses c ON u.id = c.teacher_id
         JOIN enrollments e ON c.id = e.course_id
         WHERE e.student_id = ?"
    );
} else if ($role == 'teacher') {
    // A teacher can chat with students enrolled in their courses
    $stmt = $conn->prepare(
        "SELECT DISTINCT u.id, u.name
         FROM users u
         JOIN enrollments e ON u.id = e.student_id
         JOIN courses c ON e.course_id = c.id
         WHERE c.teacher_id = ?"
    );
} else {
    http_response_code(400);
    echo json_encode(["error" => "Invalid role"]);
    exit();
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $contacts[] = $row;
}

http_response_code(200);
echo json_encode($contacts);

$stmt->close();
$conn->close();
?>