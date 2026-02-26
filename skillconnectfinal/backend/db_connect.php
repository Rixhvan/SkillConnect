<?php
// --- CORS HEADERS ---
// Allow access from any origin (you can restrict this to your domain in production)
header("Access-Control-Allow-Origin: *");
// Allow specific HTTP methods
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
// Allow specific headers
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
// Set content type to JSON
header("Content-Type: application/json; charset=UTF-8");

// Handle preflight OPTIONS request (sent by browsers to check CORS)
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}
// --- END CORS HEADERS ---


// --- DATABASE CONNECTION ---
$servername = "localhost";
$username = "root";       // Default XAMPP username
$password = "";           // Default XAMPP password
$dbname = "skillconnect"; // The database you created

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // Send a JSON error response
    http_response_code(500);
    echo json_encode(
        [
            "error" => "Database connection failed",
            "message" => $conn->connect_error
        ]
    );
    exit();
}

// Set character set to utf8mb4 (matches your SQL file)
$conn->set_charset("utf8mb4");

?>