<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'smart_agri');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if($stmt->num_rows > 0){
        echo json_encode(['status'=>'error','msg'=>'You are already registered.']);
        exit;
    }
    $stmt->close();

    // Insert new user (plain text password)
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $password);

    if($stmt->execute()){
        echo json_encode(['status'=>'success','msg'=>'Signup successful! Redirecting to login...']);
    } else {
        echo json_encode(['status'=>'error','msg'=>'Database error. Please try again.']);
    }

    $stmt->close();
    $conn->close();
}
?>
