<?php
header('Content-Type: application/json; charset=utf-8');
include 'dbconnection.php';

$user_id = intval($_GET['user_id'] ?? 0);
$username = trim($_GET['username'] ?? '');

try {
    if ($user_id > 0) {
        $stmt = $mysqli->prepare("SELECT * FROM running WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
        if (!$stmt) throw new Exception($mysqli->error);
        $stmt->bind_param("i",$user_id);
    } elseif ($username !== '') {
        $stmt = $mysqli->prepare("SELECT * FROM running WHERE username = ? ORDER BY created_at DESC LIMIT 1");
        if (!$stmt) throw new Exception($mysqli->error);
        $stmt->bind_param("s",$username);
    } else {
        echo json_encode(['success'=>false,'message'=>'No identifier provided']); exit;
    }

    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        echo json_encode(['success'=>true,'preset'=>$row]);
    } else {
        echo json_encode(['success'=>false,'message'=>'No run found']);
    }
} catch (Exception $e) {
    echo json_encode(['success'=>false,'message'=>'Exception: '.$e->getMessage()]);
}
?>
