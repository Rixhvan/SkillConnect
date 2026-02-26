<?php
include '../db_connect.php';

if (!isset($_GET['userId'])) {
    http_response_code(400);
    echo json_encode(["error" => "Student User ID is required"]);
    exit();
}

$student_id = intval($_GET['userId']);

// 1. Get Student Info
$stmt_user = $conn->prepare("SELECT id, name FROM users WHERE id = ? AND role = 'student'");
$stmt_user->bind_param("i", $student_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
if ($result_user->num_rows == 0) { http_response_code(404); echo json_encode(["error" => "Student not found"]); exit(); }
$student = $result_user->fetch_assoc();
$stmt_user->close();

$dashboard_data = [
    "name" => $student['name'],
    "enrolledCourses" => [], // **This will hold ALL courses for the list**
    "activeCoursesCount" => 0, // **This is the new simple count**
    "averageScore" => 0,
    "messages" => []
];

// 2. **THE FIX: Get ALL Enrolled Courses and their COUNT**
$sql_courses = "SELECT c.id, c.title, u.name as instructorName, e.progress_percent
                FROM courses c 
                JOIN enrollments e ON c.id = e.course_id 
                JOIN users u ON c.teacher_id = u.id
                WHERE e.student_id = ?";
$stmt_courses = $conn->prepare($sql_courses);
$stmt_courses->bind_param("i", $student_id);
$stmt_courses->execute();
$result = $stmt_courses->get_result();
$dashboard_data['enrolledCourses'] = $result->fetch_all(MYSQLI_ASSOC);
$dashboard_data['activeCoursesCount'] = $result->num_rows; // **The count is just the total**
$stmt_courses->close();

// 3. Get Average Score (This logic is fine)
$stmt_score = $conn->prepare("SELECT AVG(score / max_score) * 100 AS avg_score FROM quiz_scores WHERE user_id = ?");
$stmt_score->bind_param("i", $student_id);
$stmt_score->execute();
$dashboard_data['averageScore'] = round((float)$stmt_score->get_result()->fetch_assoc()['avg_score'], 1);
$stmt_score->close();

// 4. Get recent messages (This logic is fine)
$sql_msg = "SELECT u.id as sender_id, u.name as sender_name, m.message 
            FROM messages m
            JOIN users u ON m.sender_id = u.id
            WHERE m.receiver_id = ? 
            ORDER BY m.created_at DESC 
            LIMIT 3";
$stmt_msg = $conn->prepare($sql_msg);
$stmt_msg->bind_param("i", $student_id);
$stmt_msg->execute();
$dashboard_data['messages'] = $stmt_msg->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_msg->close();

// We removed the 'completed' logic
$dashboard_data['completedCourses'] = 0; // We are not using this anymore

http_response_code(200);
echo json_encode($dashboard_data);
$conn->close();
?>