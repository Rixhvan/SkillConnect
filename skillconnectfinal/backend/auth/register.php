<?php
include '../db_connect.php';

// Get the posted JSON data
$data = json_decode(file_get_contents("php://input"));

// Check for required fields
if (
    !isset($data->name) || !isset($data->email) || !isset($data->username) ||
    !isset($data->password) || !isset($data->role)
) {
    http_response_code(400);
    echo json_encode(["error" => "Missing required fields"]);
    exit();
}

// Sanitize data
$name = $conn->real_escape_string($data->name);
$email = $conn->real_escape_string($data->email);
$username = $conn->real_escape_string($data->username);
$role = $conn->real_escape_string($data->role);

// **--- THIS IS THE FIX ---**
// We must convert the interests array into a JSON string to store it
$interests = isset($data->interests) ? json_encode($data->interests) : null;
// **--- END OF FIX ---**

$level = isset($data->level) ? $conn->real_escape_string($data->level) : null;

// **SECURITY: Hash the password**
$password_hash = password_hash($data->password, PASSWORD_BCRYPT);

// Use prepared statements to prevent SQL injection
$stmt = $conn->prepare(
    "INSERT INTO users (name, email, username, password, role, interests, level) 
     VALUES (?, ?, ?, ?, ?, ?, ?)"
);

// Note: The bind_param for interests is still 's' because JSON is stored as a string
$stmt->bind_param("sssssss", $name, $email, $username, $password_hash, $role, $interests, $level);

if ($stmt->execute()) {
    $user_id = $stmt->insert_id;
    http_response_code(201);
    echo json_encode(["message" => "User registered successfully", "user_id" => $user_id]);
} else {
    // Check for duplicate entry
    if ($conn->errno == 1062) {
        http_response_code(409); // 409 Conflict
        echo json_encode(["error" => "Email or username already exists"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Registration failed", "message" => $stmt->error]);
    }
}

$stmt->close();
$conn->close();
?>