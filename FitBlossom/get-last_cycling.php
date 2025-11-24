<?php
header('Content-Type: application/json; charset=utf-8');
include 'dbconnection.php'; 


$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
$username = isset($_GET['username']) ? trim($_GET['username']) : '';


if ($user_id <= 0 && $username !== '') {
    $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'DB prepare failed', 'error' => $mysqli->error]);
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


$stmt = $mysqli->prepare("SELECT * FROM cycling_workouts WHERE user_id = ? ORDER BY created_at DESC");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'DB prepare failed', 'error' => $mysqli->error]);
    exit;
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

$stmt->close();
$mysqli->close();


if (!empty($data)) {
    echo json_encode(['success' => true, 'history' => $data]);
} else {
    echo json_encode(['success' => false, 'message' => 'No cycling data found for this user']);
}
?>
