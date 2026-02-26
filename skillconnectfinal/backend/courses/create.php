<?php
include '../db_connect.php';

$data = json_decode(file_get_contents("php://input"));

// ** THIS IS THE FIX **
// We now expect 'teacherId' instead of 'instructorUsername'
if (!isset($data->teacherId) || !isset($data->title)) {
    http_response_code(400);
    echo json_encode(["error" => "Teacher ID and title are required"]);
    exit();
}

// 1. We already have the teacher's ID, so no need to search for them!
$teacher_id = intval($data->teacherId);

// 2. Insert the course
$stmt_course = $conn->prepare(
    "INSERT INTO courses (teacher_id, title, description, level, duration_weeks, price, category, image) 
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
);

// Sanitize and set defaults
$title = $conn->real_escape_string($data->title);
$desc = $conn->real_escape_string($data->description ?? '');
$level = $conn->real_escape_string($data->level ?? 'Beginner');
$duration = intval($data->durationWeeks ?? 0);
$price = floatval($data->price ?? 0.0);
$category = $conn->real_escape_string($data->category ?? 'Other');
$image = $conn->real_escape_string($data->image ?? null);


$stmt_course->bind_param(
    "isssisss",
    $teacher_id,
    $title,
    $desc,
    $level,
    $duration,
    $price,
    $category,
    $image
);

if ($stmt_course->execute()) {
    http_response_code(201);
    echo json_encode(["message" => "Course created successfully", "course_id" => $stmt_course->insert_id]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Failed to create course", "message" => $stmt_course->error]);
}

$stmt_course->close();
$conn->close();
?>