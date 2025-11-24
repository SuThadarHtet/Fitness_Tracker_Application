<?php
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");

$response = ["success" => false, "message" => "Unknown error"];

// include database connection
include 'dbconnection.php';

$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

if ($user_id <= 0) {
    $response["message"] = "Missing or invalid user_id";
    echo json_encode($response);
    exit;
}

$query = "SELECT * FROM weightlifting WHERE user_id = ? ORDER BY id DESC LIMIT 1";
$stmt = $mysqli->prepare($query);
if (!$stmt) {
    $response["message"] = "Prepare failed: " . $mysqli->error;
    echo json_encode($response);
    exit;
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$preset = $result->fetch_assoc();

if ($preset) {
    $response["success"] = true;
    $response["preset"] = $preset;
} else {
    $response["message"] = "No preset found";
}

echo json_encode($response);
$stmt->close();
$mysqli->close();
