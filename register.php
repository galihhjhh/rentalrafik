<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Rental Mobil</title>
    <link rel="stylesheet" href="style.css?v=2.0">
    <style>
        .btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            background: #218838;
        }
        body {
            background: #FFFFFF;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            border: 2px solid #28a745;
        }
        .card h2 {
            color: #28a745;
        }
        .card div {
            color: #28a745;
        }
        .card a {
            color: #28a745;
        }
        .card p {
            color: #28a745;
        }
        input[type="text"], input[type="password"], textarea {
            border: 1px solid #28a745;
            border-radius: 5px;
            padding: 10px;
            width: 100%;
            margin-bottom: 10px;
            color: #28a745;
        }
        textarea {
            resize: vertical;
            min-height: 80px;
        }
        label {
            color: #28a745 !important;
            font-weight: bold;
        }
        input::placeholder, textarea::placeholder {
            color: #28a745;
            opacity: 0.7;
        }
        .error {
            color: #28a745;
            font-weight: bold;
        }
        .success {
            color: #28a745;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card" style="max-width: 400px; margin: 50px auto;">
            <h2 style="text-align: center;">📝 Daftar Akun Customer</h2>

            <?php
            session_start();
            include 'koneksi.php';

            if(isset($_POST['register'])){
                $nama = trim($_POST['nama']);
                $username = trim($_POST['username']);
                $password = trim($_POST['password']);
                $confirm_password = trim($_POST['confirm_password']);
                $no_hp = trim($_POST['no_hp']);
                $alamat = trim($_POST['alamat']);

                // Validasi
                if(empty($nama) || empty($username) || empty($password) || empty($no_hp) || empty($alamat)){
                    echo '<div class="error">Semua field harus diisi!</div>';
                } elseif($password !== $confirm_password){
                    echo '<div class="error">Password tidak cocok!</div>';
                } elseif(strlen($password) < 6){
                    echo '<div class="error">Password minimal 6 karakter!</div>';
                } else {
                    // Cek username sudah ada
                    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
                    $stmt->bind_param("s", $username);
                    $stmt->execute();
                    if($stmt->get_result()->num_rows > 0){
                        echo '<div class="error">Username sudah digunakan!</div>';
                    } else {
                        // Hash password
                        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                        // Insert user baru
                        $stmt = $conn->prepare("INSERT INTO users (nama, username, password, no_hp, alamat, role) VALUES (?, ?, ?, ?, ?, 'user')");
                        $stmt->bind_param("sssss", $nama, $username, $hashed_password, $no_hp, $alamat);

                        if($stmt->execute()){
                            echo '<div class="success">✅ Akun berhasil dibuat! Silakan <a href="login.php">login</a>.</div>';
                        } else {
                            echo '<div class="error">Gagal membuat akun!</div>';
                        }
                    }
                }
            }
            ?>

            <form method="post">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" required>

                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>

                <label for="no_hp">Nomor HP</label>
                <input type="text" id="no_hp" name="no_hp" required placeholder="Contoh: 08123456789">

                <label for="alamat">Alamat Lengkap</label>
                <textarea id="alamat" name="alamat" required placeholder="Masukkan alamat lengkap Anda"></textarea>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>

                <label for="confirm_password">Konfirmasi Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>

                <button type="submit" name="register" class="btn" style="width: 100%;">Daftar</button>
            </form>

            <div style="text-align: center; margin-top: 20px;">
                <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
            </div>
        </div>
    </div>
</body>
</html>
