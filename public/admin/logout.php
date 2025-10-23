<?php
// File: public/admin/logout.php

// Panggil bootstrap untuk memulai sesi
require_once __DIR__ . '/../../app/bootstrap.php';

// Hapus semua variabel sesi
$_SESSION = array();

// Hancurkan sesi
session_destroy();

// Arahkan pengguna kembali ke halaman login
header("Location: login.php");
exit();