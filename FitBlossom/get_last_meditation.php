<?php
header('Content-Type: application/json; charset=utf-8');
include 'dbconnection.php';

// Prefer user_id; fall back to username query param
$user_id = intval($_GET['user_id'] ?? 0);
$username = trim($_GET['username'] ?? '');

try {
    if ($user_id > 0) {
        $stmt = $mysqli->prepare("SELECT * FROM meditation WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
        $stmt->bind_param("i", $user_id);
    } elseif ($username !== '') {
        $stmt = $mysqli->prepare("SELECT * FROM meditation WHERE username = ? ORDER BY created_at DESC LIMIT 1");
        $stmt->bind_param("s", $username);
    } else {
        echo json_encode(['success' => false, 'message' => 'No identifier provided']);
        exit;
    }

    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        echo json_encode(['success' => true, 'preset' => $row]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No preset found']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Exception: '.$e->getMessage()]);
}
?>
