<?php
header('Content-Type: application/json; charset=utf-8');
include 'dbconnection.php';

$user_id = intval($_GET['user_id'] ?? 0);
$username = trim($_GET['username'] ?? '');


if ($user_id <= 0 && $username !== '') {
    $stmt = $mysqli->prepare("SELECT id FROM users WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) $user_id = intval($row['id']);
    $stmt->close();
}

if ($user_id <= 0) {
    echo json_encode(['success'=>false,'message'=>'Invalid user']);
    exit;
}


$tables = [
    "yoga" => ["pose_name","duration_minutes","estimated_calories","created_at"],
    "running" => ["distance_km","duration_seconds","calories","created_at"],
    "cycling_workouts" => ["distance_km","duration_seconds","calories","created_at"],
    "rowing_workouts" => ["distance_m","planned_duration_min","actual_duration_sec","estimated_calories","created_at"],
    "meditation" => ["session_label","duration_minutes","created_at"],
    "strength_workouts" => ["exercise_name","weight","sets","reps","duration_minutes","estimated_calories","created_at"],
    "weightlifting" => ["exercise_name","weight","sets","reps","duration_minutes","estimated_calories","created_at"]
];

$response = ["success"=>true, "latest"=>[]];

// Fetch latest row per table
foreach($tables as $table => $columns){
    $cols = implode(",", $columns);
    $stmt = $mysqli->prepare("SELECT $cols FROM $table WHERE user_id=? ORDER BY created_at DESC LIMIT 1");
    $stmt->bind_param("i",$user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if($row = $res->fetch_assoc()){
        $response["latest"][$table] = $row;
    } else {
        $response["latest"][$table] = null;
    }
    $stmt->close();
}

echo json_encode($response);
$mysqli->close();
?>
