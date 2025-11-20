<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku</title>
    <style>
        body{ font-family: Arial, Helvetica, sans-serif; margin: 24px; background: #f7f7f7;} h1{ color: #333;} .table-wrap{ background: #fff; padding: 16px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);} table{ width: 100%; border-collapse: collapse;} th, td{ padding: 10px 12px; border: 1px solid #e0e0e0; text-align: left;} th{ background: #fafafa; color: #222;} .actions button{ margin-right: 6px; padding: 6px 10px; border: none; border-radius: 4px; cursor: pointer;} .btn-detail{ background: #2196F3; color: #fff;} .btn-edit{ background: #4caf50; color: #fff;} .btn-delete{ background: #f44336; color: #fff;} .empty{ color: #666; font-style: italic;} .top-links{ margin-bottom: 12px;} .top-links a{ display: inline-block; margin-right: 10px; padding: 8px 12px; background: #1976d2; color: #fff; text-decoration: none; border-radius: 6px;} .top-links a.alt{ background: #4caf50;} .top-links a.warn{ background: #f57c00;}</style>
</head>

<body>
    <h1>Daftar Buku</h1>
    <p>Halaman daftar buku sederhana</p>
    <div class="table-wrap">
        <div class="top-links">
            <a href="x1/add.php">Tambah Buku</a>
            <a href="x1/pengarang_add.php" class="alt">Tambah Pengarang</a>
            <a href="x1/penerbit_add.php" class="warn">Tambah Penerbit</a>
            <a href="x1/kategori_add.php">Tambah Kategori</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ISBN</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Penerbit</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Memuat file konfigurasi dan membuat koneksi
                require_once __DIR__ . '/config.php';// Memuat config.php [cite: 323]
                $conn = db_connect();// Membuat koneksi [cite: 324]
                
                // Query untuk mengambil data buku beserta informasi pengarang, penerbit, dan kategori
                $sql = "SELECT b.buku_isbn, b.buku_judul, p.penerbit_nama, b.buku_harga,
                GROUP_CONCAT(DISTINCT pg.pengarang_nama SEPARATOR ', ') AS pengarang,
                GROUP_CONCAT(DISTINCT k.kategori_nama SEPARATOR ', ') AS kategori
                FROM tbl_buku b
                LEFT JOIN tbl_penerbit p ON b.penerbit_id = p.penerbit_id
                LEFT JOIN link_buku_pengarang lbp ON b.buku_isbn = lbp.buku_isbn
                LEFT JOIN tbl_pengarang pg ON lbp.pengarang_id = pg.pengarang_id
                LEFT JOIN link_buku_kategori lbk ON b.buku_isbn = lbk.buku_isbn
                LEFT JOIN tbl_kategori k ON lbk.kategori_id = k.kategori_id
                GROUP BY b.buku_isbn
                ORDER BY b.buku_judul"; // Query SQL [cite: 325, 326, 327]
                
                $result = mysqli_query($conn, $sql); // Menjalankan query [cite: 328]
                
                if (!$result) {
                    // Menangani error query
                    echo '<tr><td colspan="7" class="empty">Query error: ' .
                        htmlspecialchars(mysqli_error($conn)) . '</td></tr>'; // Menampilkan error query [cite: 329, 330, 331]
                } elseif (mysqli_num_rows($result) === 0) {
                    // Jika tidak ada data
                    echo '<tr><td colspan="7" class="empty">Belum ada data buku.</td></tr>'; // Pesan jika tidak ada data [cite: 332, 333]
                } else {
                    // Menampilkan data buku dalam tabel
                    while ($row = mysqli_fetch_assoc($result)) { // Looping data [cite: 334]
                        echo '<tr>'; // Baris tabel [cite: 335]
                        echo '<td>' . htmlspecialchars($row['buku_isbn']) . '</td>'; // ISBN [cite: 336]
                        echo '<td>' . htmlspecialchars($row['buku_judul']) . '</td>'; // Judul [cite: 337]
                        echo '<td>' . htmlspecialchars($row['pengarang']) . '</td>'; // Pengarang [cite: 338, 342]
                        echo '<td>' . htmlspecialchars($row['penerbit_nama']) . '</td>'; // Penerbit [cite: 339, 342]
                        echo '<td>' . htmlspecialchars($row['kategori']) . '</td>'; // Kategori [cite: 340, 342]
                        echo '<td>Rp.' .
                            number_format($row['buku_harga'], 0, ',', '.') .
                            '</td>'; // Harga (difomat) [cite: 341, 343, 344]
                        echo '<td class="actions">';
                        // Tombol Aksi (Detail, Edit, Hapus)
                        echo '<a href="x1/index.php?isbn=' . urlencode($row['buku_isbn']) .
                            '"><button class="btn-detail">Detail</button></a>'; // Tombol Detail [cite: 345, 346, 347]
                        echo '<a href="x1/edit.php?isbn=' . urlencode($row['buku_isbn']) .
                            '"><button class="btn-edit">Edit</button></a>'; // Tombol Edit [cite: 347, 349]
                        echo '<a href="x1/delete.php?isbn=' . urlencode($row['buku_isbn']) . '"' .
                            ' onclick="return confirm(\'Hapus buku ini?\')"><button class="btn-delete">Hapus</button></a>'; // Tombol Hapus dengan konfirmasi [cite: 348, 350]
                        echo '</td>';
                        echo '</tr>'; // Penutup baris tabel [cite: 352]
                    }
                }
                db_close($conn); // Menutup koneksi [cite: 355]
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>