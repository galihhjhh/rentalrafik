<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Mobil - Booking Mobil</title>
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
        .btn-success {
            background: #28a745;
            color: white;
        }
        .btn-success:hover {
            background: #218838;
        }
        nav {
            background: white;
            border-bottom: 3px solid #28a745;
        }
        nav a {
            color: #28a745;
            text-decoration: none;
        }
        nav a:hover {
            color: #218838;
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
        .card h2, .card h3 {
            color: #28a745;
        }
        input[type="text"], input[type="number"], textarea {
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
        small {
            color: #28a745;
        }
    </style>
</head>
<body>
    <?php
    session_start();

    // Check if user is logged in (user or admin)
    if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true){
        $redirect_url = "sewa.php";
        if(isset($_GET['nopol'])) {
            $redirect_url .= "?nopol=" . urlencode($_GET['nopol']);
            if(isset($_GET['action'])) {
                $redirect_url .= "&action=" . urlencode($_GET['action']);
            }
        }
        header("Location: login.php?redirect=" . urlencode($redirect_url));
        exit;
    }
    ?>

    <nav>
        <div class="container">
            <a href="index.php">Beranda</a>
            <a href="moibl.php">Kelola Mobil</a>
            <a href="laporan.php">Laporan</a>
            <a href="logout.php" style="margin-left: auto;">Logout (<?= $_SESSION['user_nama'] ?>)</a>
        </div>
    </nav>

    <div class="container">
        <?php
        include 'koneksi.php';

        // Fetch user data if logged in
        $user_data = null;
        if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
            $stmt = $conn->prepare("SELECT nama, no_hp, alamat FROM users WHERE id = ?");
            $stmt->bind_param("i", $_SESSION['user_id']);
            $stmt->execute();
            $user_data = $stmt->get_result()->fetch_assoc();
        }

        if(isset($_GET['nopol'])){
            $nopol = $_GET['nopol'];
            $mobil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM t_mobil WHERE nopol='$nopol'"));
        } else {
            echo '<div class="error">Mobil tidak ditemukan!</div>';
            exit;
        }
        ?>

        <div class="card">
            <h2>🚗 Booking Mobil: <?= $mobil['merek'].' '.$mobil['warna'] ?></h2>

            <form method="post" action="proses_sewa.php">
                <input type="hidden" name="nopol" value="<?= $mobil['nopol'] ?>">
                <input type="hidden" name="action" id="action" value="<?= $_GET['action'] ?? 'booking' ?>">

                <h3>👤 Data Penyewa</h3>

                <?php if($user_data): ?>
                    <div style="background: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 2px solid #28a745;">
                        <p style="margin: 0; font-weight: 600; color: #28a745;">✅ Data Anda sudah terisi otomatis</p>
                    </div>
                <?php endif; ?>

                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" value="<?= $user_data ? htmlspecialchars($user_data['nama']) : '' ?>" required <?= $user_data ? 'readonly style="background: #FFFFFF;"' : '' ?>>

                <label for="no_hp">Nomor HP</label>
                <input type="text" id="no_hp" name="no_hp" value="<?= $user_data ? htmlspecialchars($user_data['no_hp']) : '' ?>" required <?= $user_data ? 'readonly style="background: #FFFFFF;"' : '' ?>>

                <label for="alamat">Alamat Pengiriman</label>
                <textarea id="alamat" name="alamat" required placeholder="Masukkan alamat pengiriman mobil"><?= $user_data ? htmlspecialchars($user_data['alamat']) : '' ?></textarea>
                <?php if($user_data): ?>
                    <small style="color: #28a745; font-size: 0.9em;">* Alamat pengiriman dapat berbeda dari alamat terdaftar</small>
                <?php endif; ?>

                <h3>📅 Detail Sewa</h3>
                <label for="lama_sewa">Lama Sewa (hari)</label>
                <input type="number" id="lama_sewa" name="lama_sewa" min="1" required>

                <?php
                // Calculate and show total
                $harga_per_hari = $mobil['sewa'];
                echo "<div id='total-display' style='margin-top: 15px; padding: 15px; background: white; border-radius: 8px; border: 2px solid #28a745;'>";
                echo "<p><strong>Harga per Hari:</strong> Rp " . number_format($harga_per_hari, 0, ',', '.') . "</p>";
                echo "<p><strong>Total Bayar: <span id='total-amount' style='color: #28a745; font-size: 1.2em;'>Rp 0</span></strong></p>";
                echo "</div>";
                ?>

                <script>
                document.getElementById('lama_sewa').addEventListener('input', function() {
                    var hari = parseInt(this.value) || 0;
                    var harga = <?= $harga_per_hari ?>;
                    var total = hari * harga;
                    document.getElementById('total-amount').textContent = 'Rp ' + total.toLocaleString('id-ID');
                });

                function setAction(actionType) {
                    document.getElementById('action').value = actionType;
                }
                </script>

                <div style="display: flex; gap: 10px; justify-content: center;">
                    <button type="submit" class="btn" onclick="setAction('booking')">📅 Booking</button>
                    <button type="submit" class="btn btn-success" onclick="setAction('sewa')">Sewa Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
