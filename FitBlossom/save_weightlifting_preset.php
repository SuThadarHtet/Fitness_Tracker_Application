<?php
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");

$response = ["success" => false, "message" => "Unknown error"];

// include database connection
include 'dbconnection.php';

$data = json_decode(file_get_contents("php://input"), true);
if (!$data) {
    $response["message"] = "Invalid JSON payload";
    echo json_encode($response);
    exit;
}

$user_id = isset($data['user_id']) ? intval($data['user_id']) : 0;
$username = isset($data['username']) ? trim($data['username']) : "";

if ($user_id <= 0 && empty($username)) {
    $response["message"] = "Missing user_id or username";
    echo json_encode($response);
    exit;
}


if ($user_id <= 0 && !empty($username)) {
    $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {
        $user_id = $row['id'];
    } else {
        $stmt = $mysqli->prepare("INSERT INTO users (username) VALUES (?)");
        $stmt->bind_param("s", $username);
        if ($stmt->execute()) {
            $user_id = $stmt->insert_id;
        } else {
            $response["message"] = "Failed to create user";
            echo json_encode($response);
            exit;
        }
    }
}

// insert preset
$query = "INSERT INTO weightlifting 
(user_id, exercise_name, weight, unit, sets, reps, rest_sec, tempo, warmup, duration_minutes, estimated_calories, preset_type, created_at)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

$stmt = $mysqli->prepare($query);
if (!$stmt) {
    $response["message"] = "Prepare failed: " . $mysqli->error;
    echo json_encode($response);
    exit;
}

$stmt->bind_param(
    "issssssissss",
    $user_id,
    $data['exercise_name'],
    $data['weight'],
    $data['unit'],
    $data['sets'],
    $data['reps'],
    $data['rest_sec'],
    $data['tempo'],
    $data['warmup'],
    $data['duration_minutes'],
    $data['estimated_calories'],
    $data['preset_type']
);

if ($stmt->execute()) {
    $response["success"] = true;
    $response["message"] = "Preset saved successfully";
} else {
    $response["message"] = "Failed to save preset: " . $stmt->error;
}

echo json_encode($response);
$stmt->close();
$mysqli->close();
