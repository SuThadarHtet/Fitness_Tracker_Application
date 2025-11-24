a<?php
header('Content-Type: application/json');

require_once 'dbconnection.php'; 


function post($key) {
    return isset($_POST[$key]) ? trim($_POST[$key]) : '';
}

// Collect inputs
$first_name = post('first_name');
$last_name  = post('last_name');
$username   = post('username');
$email      = post('email');
$age        = post('age');
$gender     = post('gender');
$height     = post('height');
$weight     = post('weight');
$password   = post('password');


if (empty($username) || empty($password) || empty($email) || empty($first_name) || empty($last_name)) {
    echo json_encode(["status" => "error", "message" => "Required fields are missing."]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["status" => "error", "message" => "Invalid email address."]);
    exit;
}

if ($age !== '' && !is_numeric($age)) {
    echo json_encode(["status" => "error", "message" => "Age must be numeric."]);
    exit;
}
if ($height !== '' && !is_numeric($height)) {
    echo json_encode(["status" => "error", "message" => "Height must be numeric."]);
    exit;
}
if ($weight !== '' && !is_numeric($weight)) {
    echo json_encode(["status" => "error", "message" => "Weight must be numeric."]);
    exit;
}


$stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Username already exists."]);
    $stmt->close();
    exit;
}
$stmt->close();


$stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Email already registered."]);
    $stmt->close();
    exit;
}
$stmt->close();

// Hash password
$hashed = password_hash($password, PASSWORD_BCRYPT);

// Insert user
$stmt = $mysqli->prepare("INSERT INTO users (first_name, last_name, username, email, age, gender, height, weight, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Prepare failed: " . $mysqli->error]);
    exit;
}
$stmt->bind_param("ssssisdds", $first_name, $last_name, $username, $email, $age, $gender, $height, $weight, $hashed);


if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Registration complete."]);
} else {
    echo json_encode(["status" => "error", "message" => "Insert error: " . $stmt->error]);
}
$stmt->close();
$mysqli->close();
?>
