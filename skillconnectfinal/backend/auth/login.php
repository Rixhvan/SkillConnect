<?php
include '../db_connect.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->identifier) || !isset($data->password) || !isset($data->role)) {
    http_response_code(400);
    echo json_encode(["error" => "Missing login fields"]);
    exit();
}

$identifier = $conn->real_escape_string($data->identifier);
$password = $data->password;
$role = $conn->real_escape_string($data->role);

// Prepare statement to find user by email OR username, and role
$stmt = $conn->prepare(
    "SELECT * FROM users WHERE (email = ? OR username = ?) AND role = ?"
);
$stmt->bind_param("sss", $identifier, $identifier, $role);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $user = $result->fetch_assoc();
    
    // **SECURITY: Verify password hash**
    if (password_verify($password, $user['password'])) {
        // Password is correct
        
        // Don't send the password hash back to the client
        unset($user['password']); 
        
        http_response_code(200);
        echo json_encode([
            "message" => "Login successful",
            "user" => $user // Send user data to be stored in localStorage
        ]);
    } else {
        // Invalid password
        http_response_code(401);
        echo json_encode(["error" => "Invalid credentials"]);
    }
} else {
    // User not found
    http_response_code(404);
    echo json_encode(["error" => "User not found with that role"]);
}

$stmt->close();
$conn->close();
?>