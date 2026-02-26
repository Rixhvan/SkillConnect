<?php
include '../db_connect.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    // --- FETCH MESSAGES ---
    if (!isset($_GET['user1']) || !isset($_GET['user2'])) {
        http_response_code(400);
        echo json_encode(["error" => "user1 and user2 IDs are required"]);
        exit();
    }
    
    $user1_id = intval($_GET['user1']);
    $user2_id = intval($_GET['user2']);

    $stmt = $conn->prepare(
        "SELECT * FROM messages 
         WHERE (sender_id = ? AND receiver_id = ?) 
            OR (sender_id = ? AND receiver_id = ?) 
         ORDER BY created_at ASC"
    );
    $stmt->bind_param("iiii", $user1_id, $user2_id, $user2_id, $user1_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $messages = $result->fetch_all(MYSQLI_ASSOC);
    http_response_code(200);
    echo json_encode($messages);
    
    $stmt->close();

} elseif ($method == 'POST') {
    // --- SEND A NEW MESSAGE ---
    $data = json_decode(file_get_contents("php://input"));

    if (!isset($data->sender_id) || !isset($data->receiver_id) || !isset($data->message)) {
        http_response_code(400);
        echo json_encode(["error" => "sender_id, receiver_id, and message are required"]);
        exit();
    }

    $sender_id = intval($data->sender_id);
    $receiver_id = intval($data->receiver_id);
    $message = $conn->real_escape_string($data->message);

    $stmt = $conn->prepare(
        "INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("iis", $sender_id, $receiver_id, $message);

    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(["message" => "Message sent", "message_id" => $stmt->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Failed to send message", "details" => $stmt->error]);
    }
    $stmt->close();
}

$conn->close();
?>