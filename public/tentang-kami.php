<?php
// File: public/tentang-kami.php
// Controller untuk halaman "Tentang Kami".

// Langkah 1: Muat semua file aplikasi inti
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/database.php';

// Langkah 2: Ambil data yang dibutuhkan oleh halaman (jika ada)
// Untuk halaman "Tentang Kami", biasanya kontennya statis,
// jadi kita tidak perlu query ke database untuk saat ini.


// Langkah 3: Siapkan semua variabel yang dibutuhkan oleh template.
$pageTitle = 'Tentang Kami - Cerita di Balik yourhijab';
$metaDescription = 'Kenali lebih dekat cerita, visi, dan tim di balik yourhijab. Kami berkomitmen untuk memberikan produk fashion muslim terbaik.';
$metaKeywords = 'tentang kami, cerita, visi, misi, tim, yourhijab';

// Variabel ini memberitahu navbar link mana yang harus diberi class 'active'.
$currentPage = 'tentang-kami';

// Variabel ini memberitahu layout utama, file konten mana yang harus dimuat.
$contentView = 'main/pages/tentang-kami-content.php';

// Langkah 4: Panggil kerangka utama untuk menampilkan halaman.
include __DIR__ . '/../templates/main/layouts/main-layout.php';