<?php
// save_running.php
header('Content-Type: application/json; charset=utf-8');

include 'dbconnection.php';


$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$start_lat = isset($_POST['start_lat']) ? floatval($_POST['start_lat']) : 0.0;
$start_lng = isset($_POST['start_lng']) ? floatval($_POST['start_lng']) : 0.0;
$end_lat = isset($_POST['end_lat']) ? floatval($_POST['end_lat']) : 0.0;
$end_lng = isset($_POST['end_lng']) ? floatval($_POST['end_lng']) : 0.0;
$distance_km = isset($_POST['distance_km']) ? floatval($_POST['distance_km']) : 0.0;
$duration_seconds = isset($_POST['duration_seconds']) ? intval($_POST['duration_seconds']) : 0;
$calories = isset($_POST['calories']) ? intval($_POST['calories']) : 0;


if ($user_id <= 0 && $username === '') {
    echo json_encode(["status" => "error", "message" => "Missing user_id or username"]);
    $mysqli->close();
    exit;
}

try {
   
    if ($user_id <= 0 && $username !== '') {
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $user_id = intval($row['id']);
        } else {
            
            $user_id = 0;
        }
        $stmt->close();
    }

 
    $stmt = $mysqli->prepare("INSERT INTO running (user_id, username, start_lat, start_lng, end_lat, end_lng, distance_km, duration_seconds, calories, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $mysqli->error);
    }
    $stmt->bind_param("isssddiii",
        $user_id,
        $username,
        $start_lat,
        $start_lng,
        $end_lat,
        $end_lng,
        $distance_km,
        $duration_seconds,
        $calories
    );

   
    $stmt->close();
    $stmt = $mysqli->prepare("INSERT INTO running (user_id, username, start_lat, start_lng, end_lat, end_lng, distance_km, duration_seconds, calories, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("isssddiii",
        $user_id,
        $username,
        $start_lat,
        $start_lng,
        $end_lat,
        $end_lng,
        $distance_km,
        $duration_seconds,
        $calories
    );

    if (!$stmt->execute()) {
        echo json_encode(["status" => "error", "message" => "DB insert failed: " . $stmt->error]);
        $stmt->close();
        $mysqli->close();
        exit;
    }

    $insertId = $stmt->insert_id;
    $stmt->close();

    echo json_encode(["status" => "success", "message" => "Run saved", "id" => $insertId, "user_id" => $user_id]);

} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}

$mysqli->close();
?>
