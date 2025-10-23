<?php
// File: app/config.php
// Pusat konfigurasi untuk seluruh aplikasi.

// =================================================================
// PENGATURAN DASAR APLIKASI
// =================================================================

// URL Dasar dari website. PENTING: Jangan ada garis miring (/) di akhir.
define('BASE_URL', 'http://localhost/nibrahouse/public');
define('BASE_URL_UPLOAD', 'http://localhost/nibrahouse/uploads');
// URL Dasar untuk aset admin.
define('BASE_URL_ADMIN', 'http://localhost/nibrahouse/public/assets-admin');

define('BASE_URL_LOGIN', 'http://localhost/nibrahouse/public/assets-login');

// Nama Situs
$siteName = 'Nibra House';


// =================================================================
// KREDENSIAL DATABASE (untuk nanti jika sudah terhubung)
// =================================================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Biasanya kosong di Laragon/XAMPP
define('DB_NAME', 'nibrahouse');


// =================================================================
// INFORMASI KONTAK & SOSIAL MEDIA (digunakan di navbar & footer)
// =================================================================

// Alamat
$contactAddress = [
    'street' => 'A108 Adam Street',
    'city' => 'New York, NY 535022'
];

// Info Kontak
$contactInfo = [
    'phone' => '+1 5589 55488 55',
    'email' => 'contact@example.com'
];

// Link Sosial Media
$socialLinks = [
    'twitter'   => 'https://twitter.com/example',
    'facebook'  => 'https://facebook.com/example',
    'instagram' => 'https://instagram.com/example',
    'linkedin'  => 'https://linkedin.com/in/example'
];