<?php


session_start();
session_unset();
session_destroy();

require_once 'dbconnection.php';


header('Content-Type: application/json; charset=utf-8');


function send_json_and_exit(array $payload) {
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

// Default safe response
$response = [
    "success" => false,
    "message" => "Server error"
];

try {
   
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $response['message'] = 'Invalid request method';
        send_json_and_exit($response);
    }

   
    $username_email = trim((string)($_POST['username_email'] ?? ''));
    $password = trim((string)($_POST['password'] ?? ''));

    if ($username_email === '' || $password === '') {
        send_json_and_exit([
            "success" => false,
            "message" => "Please fill all fields"
        ]);
    }

    
    if (!isset($mysqli) || !($mysqli instanceof mysqli)) {
        error_log("login.php: \$mysqli is not available or not a mysqli instance.");
        send_json_and_exit([
            "success" => false,
            "message" => "Server database error"
        ]);
    }

    // Prepare statement
    $sql = "SELECT id, username, password FROM users WHERE username = ? OR email = ? LIMIT 1";
    $stmt = $mysqli->prepare($sql);
    if ($stmt === false) {
        error_log("login.php prepare failed: " . $mysqli->error);
        send_json_and_exit($response);
    }

    $stmt->bind_param("ss", $username_email, $username_email);

    if (!$stmt->execute()) {
        error_log("login.php execute failed: " . $stmt->error);
        send_json_and_exit($response);
    }

    
    $result = null;
    if (method_exists($stmt, 'get_result')) {
        $result = $stmt->get_result();
        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();
        } else {
            $user = null;
        }
    } else {
        // fallback
        $stmt->store_result();
        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $usernameDb, $passwordDb);
            $stmt->fetch();
            $user = [
                "id" => $id,
                "username" => $usernameDb,
                "password" => $passwordDb
            ];
        } else {
            $user = null;
        }
    }

    if ($user === null) {
        send_json_and_exit([
            "success" => false,
            "message" => "User not found"
        ]);
    }

    $stored = (string)$user['password'];
    $loginOk = false;

    if (
        is_string($stored) &&
        (strpos($stored, '$2y$') === 0 || strpos($stored, '$2a$') === 0 || strpos($stored, '$argon2') === 0)
    ) {
        if (password_verify($password, $stored)) {
            $loginOk = true;
        }
    } else {
        
        if ($password === $stored) {
            $loginOk = true;
        }
    }

    if ($loginOk) {
        // Optionally start session
        if (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        send_json_and_exit([
            "success" => true,
            "message" => "Login successful",
            "user_id" => intval($user['id']),
            "username" => $user['username']
        ]);
    } else {
        send_json_and_exit([
            "success" => false,
            "message" => "Invalid password"
        ]);
    }

} catch (Throwable $t) {
    
    error_log("Unhandled exception in login.php: " . $t->getMessage() . "\n" . $t->getTraceAsString());
    send_json_and_exit($response);
}
