<?php
header('Content-Type: application/json; charset=utf-8');
include 'dbconnection.php'; 


$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$distance_m = isset($_POST['distance_m']) ? intval($_POST['distance_m']) : null;
$planned_duration_min = isset($_POST['planned_duration_min']) ? intval($_POST['planned_duration_min']) : null;
$actual_duration_sec = isset($_POST['actual_duration_sec']) ? intval($_POST['actual_duration_sec']) : null;
$spm = isset($_POST['spm']) ? intval($_POST['spm']) : null;
$estimated_calories = isset($_POST['estimated_calories']) ? floatval($_POST['estimated_calories']) : null;
$actual_calories = isset($_POST['actual_calories']) ? floatval($_POST['actual_calories']) : null;


if ($user_id <= 0 && $username !== '') {
    $query = $mysqli->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    $query->bind_param("s", $username);
    $query->execute();
    $result = $query->get_result();
    if ($row = $result->fetch_assoc()) {
        $user_id = intval($row['id']);
    }
    $query->close();
}


if ($user_id <= 0) {
    echo json_encode(["status" => "error", "message" => "Missing user_id or username not found"]);
    exit;
}


if ($actual_duration_sec === null || $actual_duration_sec <= 0) {
    echo json_encode(["status" => "error", "message" => "Missing or invalid actual_duration_sec"]);
    exit;
}


$stmt = $mysqli->prepare("
    INSERT INTO rowing_workouts
    (user_id, distance_m, planned_duration_min, actual_duration_sec, spm, estimated_calories, actual_calories, created_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
");

$stmt->bind_param(
    "iiiiidd",
    $user_id,
    $distance_m,
    $planned_duration_min,
    $actual_duration_sec,
    $spm,
    $estimated_calories,
    $actual_calories
);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Rowing workout saved successfully",
        "workout_id" => $stmt->insert_id,
        "user_id" => $user_id
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Database insert failed: " . $stmt->error]);
}

$stmt->close();
$mysqli->close();
?>
