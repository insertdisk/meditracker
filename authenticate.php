<?php
session_start();
header('Content-Type: application/json');

include('db_connection.php');

if (!isset($conn) || $conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error. Please try again later.'
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid credentials.'
        ]);
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ? LIMIT 1");
    if (!$stmt) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Server error. Please try again later.'
        ]);
        exit;
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    $conn->close();

    $isValid = false;
    if ($user) {
        $storedPass = $user['password'] ?? ($user['pass'] ?? '');
        if ($storedPass !== '' && (password_verify($password, $storedPass) || hash_equals($storedPass, $password))) {
            $isValid = true;
        }
    }

    if ($isValid) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'] ?? ($user['admin_id'] ?? 1);
        $_SESSION['username'] = $user['username'];

        echo json_encode([
            'success' => true,
            'redirect' => 'inventory.php'
        ]);
        exit;
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid credentials.'
        ]);
        exit;
    }
}
?>