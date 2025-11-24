<?php
header('Content-Type: application/json; charset=utf-8');
include 'dbconnection.php';
$conn = $mysqli;

$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
$username = isset($_GET['username']) ? trim($_GET['username']) : '';


if ($user_id <= 0 && $username !== '') {
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'DB prepare failed', 'debug' => $conn->error]);
        exit;
    }
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $user_id = intval($row['id']);
    }
    $stmt->close();
}


if ($user_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid user_id or username']);
    exit;
}


$stmt = $conn->prepare("SELECT id, user_id, username, pose_name, duration_minutes, estimated_calories, created_at FROM yoga WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'DB prepare failed', 'debug' => $conn->error]);
    exit;
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();

if ($row = $res->fetch_assoc()) {
    echo json_encode(['success' => true, 'preset' => $row]);
} else {
    echo json_encode(['success' => false, 'message' => 'No yoga data found for this user']);
}

$stmt->close();
$conn->close();
?>
