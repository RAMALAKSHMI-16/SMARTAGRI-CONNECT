<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'smart_agri');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Check user
    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 0) {
        echo json_encode(['status' => 'error', 'msg' => 'Email not registered. Please signup first.']);
        exit;
    }

    $stmt->bind_result($id, $name, $dbPassword);
    $stmt->fetch();

    // Plain-text password comparison
    if ($password === $dbPassword) {
        $_SESSION['user_id'] = $id;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        echo json_encode(['status' => 'success', 'msg' => 'Login successful. Redirecting...']);
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Incorrect password.']);
    }

    $stmt->close();
    $conn->close();
}
?>
