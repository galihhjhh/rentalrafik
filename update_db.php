<?php
include 'koneksi.php';

// Add foto column to t_mobil table
$sql = "ALTER TABLE t_mobil ADD COLUMN foto VARCHAR(255) DEFAULT NULL";

if(mysqli_query($conn, $sql)){
    echo "✅ Kolom foto berhasil ditambahkan ke tabel t_mobil<br>";
} else {
    echo "❌ Error menambahkan kolom foto: " . mysqli_error($conn) . "<br>";
}

// Create uploads directory if it doesn't exist
$upload_dir = 'uploads/';
if(!is_dir($upload_dir)){
    if(mkdir($upload_dir, 0755, true)){
        echo "✅ Folder uploads berhasil dibuat<br>";
    } else {
        echo "❌ Error membuat folder uploads<br>";
    }
} else {
    echo "✅ Folder uploads sudah ada<br>";
}

echo "<br><a href='index.php'>Kembali ke Beranda</a>";
?>
