<?php
header('Content-Type: application/json; charset=utf-8');

include 'dbconnection.php';

session_start();
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    // user is logged in
}


$username = isset($_GET['username']) ? trim($_GET['username']) : '';

if (empty($username)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing username parameter"]);
    $conn->close();
    exit();
}

$select_cols = "id, first_name, last_name, username, email, age, gender, height, weight, created_at";

$stmt = $conn->prepare("SELECT $select_cols FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $user["avatar_url"] = "http://10.0.2.2/FitBlossom/images/default_avatar.png";
    echo json_encode(["status" => "success", "user" => $user]);
} else {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "User not found"]);
}

$stmt->close();
$conn->close();
?>
