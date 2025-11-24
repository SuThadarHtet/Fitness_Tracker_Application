<?php
header('Content-Type: application/json');
include 'dbconnect.php'; 

$user_id = $_GET['user_id'];
$username = $_GET['username'];

$sql = "SELECT pose_name, duration_minutes, estimated_calories, created_at 
        FROM yoga
        WHERE user_id = ? 
        ORDER BY created_at DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        "success" => true,
        "preset" => $row
    ]);
} else {
    echo json_encode(["success" => false, "message" => "No yoga data found"]);
}
?>
