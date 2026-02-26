<?php
include '../db_connect.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->userId) || !isset($data->courseId) || !isset($data->score) || !isset($data->max_score)) {
    http_response_code(400);
    echo json_encode(["error" => "Missing required score data"]);
    exit();
}

$user_id = intval($data->userId);
$course_id = intval($data->courseId);
$score = intval($data->score);
$max_score = intval($data->max_score);

// Insert the score into the database
$stmt = $conn->prepare(
    "INSERT INTO quiz_scores (user_id, course_id, score, max_score) VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("iiii", $user_id, $course_id, $score, $max_score);

if ($stmt->execute()) {
    
    // Also update the student's progress in that course to 100
    // We assume finishing the quiz means 100% completion
    $stmt_progress = $conn->prepare(
        "UPDATE enrollments SET progress_percent = 100 
         WHERE student_id = ? AND course_id = ?"
    );
    $stmt_progress->bind_param("ii", $user_id, $course_id);
    $stmt_progress->execute();
    $stmt_progress->close();

    http_response_code(201);
    echo json_encode(["message" => "Score saved and progress updated!"]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Failed to save score", "message" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>