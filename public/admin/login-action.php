<?php
// File: public/admin/login-action.php

// Sesi sudah dimulai oleh bootstrap.php
require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../app/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

$username = $_POST['username'];
$password = $_POST['password'];

if (empty($username) || empty($password)) {
    $_SESSION['error_message'] = "Username dan password wajib diisi.";
    header('Location: login.php');
    exit();
}

try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_OBJ);

    if ($user && password_verify($password, $user->password)) {
        // Login berhasil
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_full_name'] = $user->full_name;

        header('Location: index.php'); // Arahkan ke dashboard
        exit();
    } else {
        // Login gagal
        $_SESSION['error_message'] = "Username atau password salah.";
        header('Location: login.php');
        exit();
    }
} catch (PDOException $e) {
    $_SESSION['error_message'] = "Terjadi masalah dengan database.";
    header('Location: login.php');
    exit();
}