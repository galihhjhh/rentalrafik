<?php
include 'koneksi.php';

// Create users table
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    no_hp VARCHAR(20),
    alamat TEXT,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if(mysqli_query($conn, $sql_users)){
    echo "✅ Tabel users berhasil dibuat<br>";
} else {
    echo "❌ Error membuat tabel users: " . mysqli_error($conn) . "<br>";
}

// Create admin user if not exists
$admin_check = mysqli_query($conn, "SELECT id FROM users WHERE username = 'admin'");
if(mysqli_num_rows($admin_check) == 0){
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $insert_admin = "INSERT INTO users (nama, username, password, role) VALUES ('Administrator', 'admin', '$admin_password', 'admin')";

    if(mysqli_query($conn, $insert_admin)){
        echo "✅ Admin user berhasil dibuat<br>";
        echo "Username: admin<br>";
        echo "Password: admin123<br>";
    } else {
        echo "❌ Error membuat admin user: " . mysqli_error($conn) . "<br>";
    }
} else {
    echo "✅ Admin user sudah ada<br>";
}

// Create test user if not exists
$user_check = mysqli_query($conn, "SELECT id FROM users WHERE username = 'user'");
if(mysqli_num_rows($user_check) == 0){
    $user_password = password_hash('user123', PASSWORD_DEFAULT);
    $insert_user = "INSERT INTO users (nama, username, password, role, no_hp, alamat) VALUES ('User Test', 'user', '$user_password', 'user', '08123456789', 'Jl. Test No. 123')";

    if(mysqli_query($conn, $insert_user)){
        echo "✅ Test user berhasil dibuat<br>";
        echo "Username: user<br>";
        echo "Password: user123<br>";
    } else {
        echo "❌ Error membuat test user: " . mysqli_error($conn) . "<br>";
    }
} else {
    echo "✅ Test user sudah ada<br>";
}

// Check existing tables
$tables = ['t_mobil', 't_penyewa', 't_transaksi'];
foreach($tables as $table){
    $result = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if(mysqli_num_rows($result) > 0){
        echo "✅ Tabel $table sudah ada<br>";
    } else {
        echo "❌ Tabel $table tidak ditemukan<br>";
    }
}

echo "<br><strong>Setup selesai!</strong><br>";
echo "<a href='index.php'>Kembali ke Beranda</a>";
?>
