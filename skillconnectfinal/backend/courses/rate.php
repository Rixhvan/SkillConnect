<?php
include '../db_connect.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->userId) || !isset($data->courseId) || !isset($data->rating)) {
    http_response_code(400);
    echo json_encode(["error" => "User ID, Course ID, and Rating are required"]);
    exit();
}

$user_id = intval($data->userId);
$course_id = intval($data->courseId);
$rating = intval($data->rating);
$review_text = $conn->real_escape_string($data->review_text ?? '');

// Insert or update rating (UPSERT)
$stmt = $conn->prepare(
    "INSERT INTO ratings (user_id, course_id, rating, review_text) 
     VALUES (?, ?, ?, ?) 
     ON DUPLICATE KEY UPDATE rating = VALUES(rating), review_text = VALUES(review_text)"
);
$stmt->bind_param("iiis", $user_id, $course_id, $rating, $review_text);

if ($stmt->execute()) {
    
    // Now, let's auto-update the main course's average rating
    $stmt_avg = $conn->prepare(
        "UPDATE courses SET rating = (
            SELECT AVG(rating) FROM ratings WHERE course_id = ?
        ) WHERE id = ?"
    );
    $stmt_avg->bind_param("ii", $course_id, $course_id);
    $stmt_avg->execute();
    $stmt_avg->close();

    http_response_code(201);
    echo json_encode(["message" => "Rating submitted successfully"]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Failed to submit rating", "message" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>