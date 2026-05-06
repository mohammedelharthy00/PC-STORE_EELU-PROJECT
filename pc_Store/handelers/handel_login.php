<?php
session_start();
include "../core/conn.php";
include "../core/Validation.php";
include "../core/helpers.php";
include "../core/sessions.php";
if (postMethod()) {
    $errors = [];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    if (required($email) || required($password)) {
        $errors[] = 'fields_empty';
        header("Location: ../auth/login.php");
        exit();
    }
    if (emailInput($email)) {
        $errors[] = 'invalid_email';
        header("Location: ../auth/login.php");
        exit();
    }
    if (!empty($errors)) {
        $_SESSION['error'] = $errors;
        header("Location: ../auth/login.php");
        exit();
    }
    $stmt = $conn->prepare("SELECT id, name, password ,role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    if ($user && password_verify($password, $user['password'])) {
        sessionStor('user', [
            'id'    => $user['id'],
            'name' => $user['name'],
            'email' => $email,
            'role' => $user['role']
        ]);
        if ($user['role'] === 'admin') {
            header("Location: ../products/view.php");
        } else {
            header("Location: ../front_end/index.php");
        }
        exit;
    } else {
        $_SESSION['error'] = ['invalid_credentials'];
        header("Location: ../auth/login.php");
        exit();
    }
}
