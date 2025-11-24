<?php
header('Content-Type: application/json; charset=utf-8');
include 'dbconnection.php'; // defines $mysqli

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'No JSON body received']);
    exit;
}

$user_id = intval($data['user_id'] ?? 0);
$username = trim($data['username'] ?? '');
$session_label = trim($data['session_label'] ?? 'Meditation');
$duration = floatval($data['duration_minutes'] ?? 0.0);


if ($user_id <= 0 && $username !== '') {
    $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->bind_result($found_id);
    if ($stmt->fetch()) {
        $user_id = $found_id;
    }
    $stmt->close();
}

if ($user_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid user_id or username not found']);
    exit;
}

$stmt = $mysqli->prepare("INSERT INTO meditation (user_id, username, session_label, duration_minutes) VALUES (?, ?, ?, ?)");
$stmt->bind_param("issd", $user_id, $username, $session_label, $duration);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Meditation saved successfully',
        'id' => $stmt->insert_id,
        'user_id' => $user_id
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'DB error: ' . $stmt->error]);
}

$stmt->close();
$mysqli->close();
?>
