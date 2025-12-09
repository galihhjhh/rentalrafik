<?php
/**
 * Script untuk menambahkan status 'gagal' ke enum status di t_transaksi
 * Jalankan sekali untuk update database
 */

include 'koneksi.php';

echo "<h2>Update Database - Menambahkan Status Gagal</h2>";

// Alter table untuk menambahkan 'gagal' ke enum status
$sql = "ALTER TABLE t_transaksi MODIFY COLUMN status ENUM('booking','sewa','selesai','gagal') NOT NULL DEFAULT 'booking'";

if(mysqli_query($conn, $sql)) {
    echo "<p style='color: green;'>✅ Berhasil menambahkan status 'gagal' ke enum!</p>";
    echo "<p>Enum status sekarang: booking, sewa, selesai, gagal</p>";
} else {
    echo "<p style='color: red;'>❌ Gagal: " . mysqli_error($conn) . "</p>";
}

echo "<br><a href='laporan.php'>Kembali ke Laporan</a>";

mysqli_close($conn);
?>
