<?php
header('Content-Type: application/json; charset=utf-8');
include 'dbconnection.php';


$conn = $mysqli;

// read JSON body
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    echo json_encode(['success' => false, 'message' => 'No JSON body received', 'debug' => $raw]);
    exit;
}

$user_id = intval($data['user_id'] ?? 0);
$username = trim($data['username'] ?? '');
$pose_name = trim($data['pose_name'] ?? 'Yoga Pose');
$duration = floatval($data['duration_minutes'] ?? 0);
$calories = floatval($data['estimated_calories'] ?? 0);


if ($user_id <= 0 && $username !== '') {
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'DB prepare failed (lookup)', 'debug' => $conn->error]);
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
    echo json_encode(['success' => false, 'message' => 'Cannot save preset: invalid user']);
    exit;
}


if ($username === '') {
    $stmt = $conn->prepare("SELECT username FROM users WHERE id = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $r = $stmt->get_result();
        if ($rr = $r->fetch_assoc()) $username = $rr['username'];
        $stmt->close();
    }
}


try {
    $stmt = $conn->prepare("INSERT INTO yoga (user_id, username, pose_name, duration_minutes, estimated_calories) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'DB prepare failed (insert)', 'debug' => $conn->error]);
        exit;
    }
    $stmt->bind_param("issdd", $user_id, $username, $pose_name, $duration, $calories);
    $ok = $stmt->execute();
    if (!$ok) {
        echo json_encode(['success' => false, 'message' => 'Insert failed', 'debug' => $stmt->error]);
        $stmt->close();
        exit;
    }
    $insert_id = $stmt->insert_id;
    $stmt->close();

    echo json_encode(['success' => true, 'message' => 'Yoga preset saved', 'id' => $insert_id, 'user_id' => $user_id]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Exception: ' . $e->getMessage()]);
    exit;
}
?>
