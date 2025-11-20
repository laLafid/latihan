<?php
// Database credentials
define('DB_HOST', 'localhost'); // Host database [cite: 243]
define('DB_USER', 'root');     // Username database [cite: 244]
define('DB_PASS', '');         // Password database (kosong) [cite: 245]
define('DB_NAME', 'db_buku');  // Nama database [cite: 246]

function db_connect()
{
    // Membuat koneksi ke database [cite: 249]
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME); 
    
    // Cek koneksi [cite: 250]
    if (!$conn) {
        die('Database connection failed: ' . mysqli_connect_error()); // Menampilkan error jika gagal [cite: 251]
    }
    return $conn; // Mengembalikan objek koneksi [cite: 253]
}

// Optional helper to close connection
function db_close($conn)
{
    if ($conn) {
        mysqli_close($conn); // Menutup koneksi [cite: 258, 261]
    }
}
?>