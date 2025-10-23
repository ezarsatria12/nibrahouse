<?php
// File: tools/seed_admin.php
// Skrip untuk membuat user admin pertama secara otomatis.
// Jalankan melalui Command Line (Terminal): php tools/seed_admin.php

echo "===================================\n";
echo "    yourhijab Admin User Seeder    \n";
echo "===================================\n";

// Muat file koneksi database.
$databaseFile = __DIR__ . '/../app/database.php';
if (!file_exists($databaseFile)) {
    die("ERROR: File database.php tidak ditemukan. Pastikan path sudah benar.\n");
}
require_once $databaseFile;

// --- Data untuk User Admin ---
$adminData = [
    'full_name' => 'Admin yourhijab',
    'username'  => 'admin',
    'password'  => 'password123' // Ganti password ini jika perlu
];

try {
    // 1. Cek apakah user dengan username tersebut sudah ada
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM `users` WHERE username = ?");
    $stmt->execute([$adminData['username']]);
    $userExists = $stmt->fetchColumn();

    if ($userExists) {
        echo "INFO: User dengan username '" . $adminData['username'] . "' sudah ada. Proses seeding dibatalkan.\n";
        exit(); // Hentikan skrip
    }

    // 2. Jika belum ada, buat hash password
    $hashedPassword = password_hash($adminData['password'], PASSWORD_DEFAULT);
    echo "Password plain text: '" . $adminData['password'] . "'\n";
    echo "Password di-hash menjadi: '" . $hashedPassword . "'\n";

    // 3. Masukkan user baru ke database
    $stmt = $pdo->prepare(
        "INSERT INTO `users` (full_name, username, password, created_at) VALUES (?, ?, ?, NOW())"
    );
    $stmt->execute([
        $adminData['full_name'],
        $adminData['username'],
        $hashedPassword
    ]);

    echo "===================================\n";
    echo "SUCCESS: User admin '" . $adminData['username'] . "' berhasil dibuat!\n";
    echo "===================================\n";
} catch (PDOException $e) {
    // Tangani jika ada error koneksi atau query database
    die("ERROR: Gagal menjalankan seeder. Pesan: " . $e->getMessage() . "\n");
}