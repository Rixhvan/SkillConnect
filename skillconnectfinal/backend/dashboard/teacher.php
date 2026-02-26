<?php
include '../db_connect.php';

// **THE FIX: We now use userId, which is reliable**
if (!isset($_GET['userId'])) {
    http_response_code(400);
    echo json_encode(["error" => "Teacher User ID is required"]);
    exit();
}

$teacher_id = intval($_GET['userId']); // Use the ID

// 1. Get Teacher Info
$stmt_user = $conn->prepare("SELECT id, name FROM users WHERE id = ? AND role = 'teacher'");
$stmt_user->bind_param("i", $teacher_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();

if ($result_user->num_rows == 0) {
    http_response_code(404);
    echo json_encode(["error" => "Teacher not found"]);
    exit();
}
$teacher = $result_user->fetch_assoc();
$teacher_name = $teacher['name'];
$stmt_user->close();

$dashboard_data = [
    "name" => $teacher_name,
    "totalStudents" => 0,
    "averageRating" => 0,
    "monthlyEarnings" => 0,
    "messages" => [] // We will fill this now
];

// 2. Get Total Students
$stmt_students = $conn->prepare("SELECT COUNT(DISTINCT student_id) AS student_count FROM enrollments e JOIN courses c ON e.course_id = c.id WHERE c.teacher_id = ?");
$stmt_students->bind_param("i", $teacher_id);
$stmt_students->execute();
$dashboard_data['totalStudents'] = (int)$stmt_students->get_result()->fetch_assoc()['student_count'];
$stmt_students->close();

// 3. Get Average Rating
$stmt_rating = $conn->prepare("SELECT AVG(r.rating) AS avg_rating FROM ratings r JOIN courses c ON r.course_id = c.id WHERE c.teacher_id = ?");
$stmt_rating->bind_param("i", $teacher_id);
$stmt_rating->execute();
$dashboard_data['averageRating'] = round((float)$stmt_rating->get_result()->fetch_assoc()['avg_rating'], 1);
$stmt_rating->close();

// 4. Get Total Earnings
$stmt_earnings = $conn->prepare("SELECT SUM(c.price) AS total_earnings FROM enrollments e JOIN courses c ON e.course_id = c.id WHERE c.teacher_id = ?");
$stmt_earnings->bind_param("i", $teacher_id);
$stmt_earnings->execute();
$dashboard_data['monthlyEarnings'] = (float)$stmt_earnings->get_result()->fetch_assoc()['total_earnings'];
$stmt_earnings->close();

// 5. ** NEW: Get recent messages with sender's name and ID **
$sql_msg = "SELECT u.id as sender_id, u.name as sender_name, m.message 
            FROM messages m
            JOIN users u ON m.sender_id = u.id
            WHERE m.receiver_id = ? 
            ORDER BY m.created_at DESC 
            LIMIT 3"; // Get the 3 most recent
$stmt_msg = $conn->prepare($sql_msg);
$stmt_msg->bind_param("i", $teacher_id);
$stmt_msg->execute();
$result_msg = $stmt_msg->get_result();
while ($row = $result_msg->fetch_assoc()) {
    $dashboard_data['messages'][] = $row;
}
$stmt_msg->close();


http_response_code(200);
echo json_encode($dashboard_data);
$conn->close();
?>