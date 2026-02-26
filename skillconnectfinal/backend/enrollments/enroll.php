<?php
include '../db_connect.php';

$data = json_decode(file_get_contents("php://input"));

// ** THIS IS THE FIX **
// We now expect 'studentId'
if (!isset($data->studentId) || !isset($data->courseId)) {
    http_response_code(400);
    echo json_encode(["error" => "Student ID and Course ID are required"]);
    exit();
}

// We get the ID directly, no search needed
$student_id = intval($data->studentId);
$course_id = intval($data->courseId);
// ** END OF FIX **


// 2. Insert the enrollment
$stmt_enroll = $conn->prepare(
    "INSERT INTO enrollments (student_id, course_id, status) VALUES (?, ?, 'enrolled')"
);
$stmt_enroll->bind_param("ii", $student_id, $course_id);

if ($stmt_enroll->execute()) {
    http_response_code(201);
    echo json_encode(["message" => "Enrolled successfully"]);
} else {
    // Check for duplicate enrollment (based on your SQL unique key)
    if ($conn->errno == 1062) {
        http_response_code(409); // Conflict
        echo json_encode(["error" => "You are already enrolled in this course"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Enrollment failed", "message" => $stmt_enroll->error]);
    }
}

$stmt_enroll->close();
$conn->close();
?>