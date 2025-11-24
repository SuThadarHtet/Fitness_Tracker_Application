<?php
header('Content-Type: application/json; charset=utf-8');
include 'dbconnection.php';

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'No JSON payload received']);
    exit;
}

$user_id = intval($data['user_id'] ?? 0);
$username = trim($data['username'] ?? '');
$exercise_name = trim($data['exercise_name'] ?? 'Strength');
$weight = $data['weight'] ?? '';
$unit = $data['unit'] ?? 'kg';
$sets = intval($data['sets'] ?? 0);
$reps = intval($data['reps'] ?? 0);
$rest_sec = floatval($data['rest_sec'] ?? 0);
$tempo = $data['tempo'] ?? '';
$duration = floatval($data['duration_minutes'] ?? 0);
$estimated_calories = floatval($data['estimated_calories'] ?? 0);
$preset_type = $data['preset_type'] ?? 'Custom';

if ($user_id <= 0 && $username === '') {
    echo json_encode(['success' => false, 'message' => 'Missing user identification']);
    exit;
}

try {
    $stmt = $mysqli->prepare("INSERT INTO strength_workouts (user_id, username, exercise_name, weight, unit, sets, reps, rest_sec, tempo, duration_minutes, estimated_calories, preset_type)
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) throw new Exception($mysqli->error);

    $stmt->bind_param("issssiidddss", $user_id, $username, $exercise_name, $weight, $unit, $sets, $reps, $rest_sec, $tempo, $duration, $estimated_calories, $preset_type);

    if (!$stmt->execute()) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $stmt->error]);
        exit;
    }

    echo json_encode(['success' => true, 'message' => 'Workout saved successfully!', 'insert_id' => $stmt->insert_id]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Exception: ' . $e->getMessage()]);
}
?>
