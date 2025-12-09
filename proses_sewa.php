<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Mobil - Konfirmasi Booking</title>
    <link rel="stylesheet" href="style.css?v=2.0">
</head>
<body>
    <?php
    session_start();

    // Set timezone to Jakarta
    date_default_timezone_set('Asia/Jakarta');

    // Check if user is logged in
    if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true){
        header("Location: login.php");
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

    // Ambil data dari POST
        $nopol         = $_POST['nopol'];
        $nama          = trim($_POST['nama']);
        $no_hp         = trim($_POST['no_hp']);
        $alamat        = trim($_POST['alamat']);
        $lama_sewa     = (int)$_POST['lama_sewa'];
        $action        = $_POST['action'] ?? 'booking'; // Default to booking if not set

        // Validasi lama sewa
        if($lama_sewa < 1){
            echo '<div class="error">❌ Lama sewa minimal 1 hari.</div>';
            exit;
        }

        // Hitung tanggal sewa dan kembali dengan waktu saat ini
        $waktu_sewa = date('Y-m-d H:i:s');
        $waktu_kembali = date('Y-m-d H:i:s', strtotime("+$lama_sewa days"));

        // 1️⃣ Untuk user yang login, gunakan data dari user profile
        if(isset($_SESSION['user_id'])) {
            $id_penyewa = $_SESSION['user_id'];
            // Update alamat di user profile jika berbeda
            $stmt = $conn->prepare("UPDATE users SET alamat = ? WHERE id = ?");
            $stmt->bind_param("si", $alamat, $_SESSION['user_id']);
            $stmt->execute();
        } else {
            // Untuk guest (tidak login), buat record penyewa baru
            $stmt = $conn->prepare("INSERT INTO t_penyewa (nama,no_hp,alamat) VALUES (?,?,?)");
            $stmt->bind_param("sss", $nama, $no_hp, $alamat);
            $stmt->execute();
            $id_penyewa = $stmt->insert_id;
        }

        // 2️⃣ Ambil data mobil
        $stmt = $conn->prepare("SELECT merek, warna, sewa FROM t_mobil WHERE nopol=?");
        $stmt->bind_param("s", $nopol);
        $stmt->execute();
        $mobil = $stmt->get_result()->fetch_assoc();

        // 3️⃣ Hitung total biaya
        $start = new DateTime($waktu_sewa);
        $end = new DateTime($waktu_kembali);
        $diff = $start->diff($end)->days + 1;
        $total = $mobil['sewa'] * $diff;

        // 4️⃣ Simpan transaksi
        $status = ($action === 'sewa') ? 'sewa' : 'booking';
        $stmt = $conn->prepare("INSERT INTO t_transaksi (nopol,id_penyewa,waktu_sewa,waktu_kembali,total,status)
                                VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("sissds", $nopol, $id_penyewa, $waktu_sewa, $waktu_kembali, $total, $status);
        $stmt->execute();
        ?>

        <?php
        $action_title = ($action === 'sewa') ? 'Sewa' : 'Booking';
        $action_message = ($action === 'sewa') ? 'Sewa telah tercatat dalam sistem.' : 'Booking telah tercatat dalam sistem dan menunggu konfirmasi admin.';
        ?>

        <div class="card">
            <h2>✅ <?= $action_title ?> Mobil Berhasil!</h2>
            <div class="success">
                <p><strong>👤 Nama Penyewa:</strong> <?= $nama ?></p>
                <p><strong>🚗 Mobil:</strong> <?= $mobil['merek'].' '.$mobil['warna'] ?></p>
                <p><strong>📅 Lama Sewa:</strong> <?= $diff ?> hari</p>
                <p><strong>💰 Total Bayar:</strong> Rp <?= number_format($total,0,',','.') ?></p>
            </div>

            <p><?= $action_message ?></p>
            <br>
            <a href="laporan.php" class="btn">Lihat Laporan Transaksi</a>
            <a href="index.php" class="btn btn-secondary">Kembali ke Beranda</a>
        </div>

        <script>
            window.location.href='index.php';
        </script>
    </div>
</body>
</html>
