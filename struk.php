<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Sewa Mobil</title>
    <link rel="stylesheet" href="style.css?v=2.0">
    <style>
        .btn {
            background: white;
            color: black;
            border: 1px solid #28a745;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            background: #F0F0F0;
        }
        .btn-secondary {
            background: white;
            color: black;
            border: 1px solid #28a745;
        }
        .btn-secondary:hover {
            background: #F0F0F0;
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
        @media print {
            nav, .btn { display: none; }
            body { background: white; margin: 0; }
            .struk { box-shadow: none; border: 2px solid #333; max-width: 400px; margin: 0 auto; }
            .struk-header { background: #28a745 !important; color: white !important; }
        }

        .struk {
            max-width: 400px;
            margin: 20px auto;
            background: white;
            border: 2px solid #28a745;
            border-radius: 10px;
            overflow: hidden;
        }

        .struk-header {
            background: #28a745;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 1.5em;
            font-weight: bold;
        }

        .struk-body {
            padding: 20px;
            color: #28a745;
        }

        .struk-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 5px 0;
            border-bottom: 1px dotted #28a745;
        }

        .struk-row:last-child {
            border-bottom: 2px solid #28a745;
            font-weight: bold;
            font-size: 1.1em;
            margin-top: 15px;
        }

        .struk-footer {
            text-align: center;
            padding: 15px;
            background: white;
            font-size: 0.9em;
            color: #28a745;
            border-top: 1px solid #28a745;
        }

        .struk-id {
            background: white;
            border: 1px solid #28a745;
            padding: 10px;
            text-align: center;
            margin-bottom: 15px;
            border-radius: 5px;
            color: #28a745;
        }
        .status-sewa { color: #28a745; }
        .status-selesai { color: #28a745; }
        .status-kembali { color: #28a745; }
    </style>
</head>
<body>
    <?php
    session_start();

    // Check if user is logged in (any role)
    if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true){
        header("Location: login.php?redirect=struk.php" . (isset($_GET['id']) ? "?id=" . urlencode($_GET['id']) : ""));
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

        if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
            echo '<div class="error">ID transaksi tidak valid!</div>';
            exit;
        }

        $id_transaksi = $_GET['id'];

        $query = "SELECT t_transaksi.*,
                         COALESCE(users.nama, t_penyewa.nama) AS nama,
                         COALESCE(users.no_hp, t_penyewa.no_hp) AS no_hp,
                         COALESCE(users.alamat, t_penyewa.alamat) AS alamat,
                         t_mobil.merek, t_mobil.warna, t_mobil.sewa
                  FROM t_transaksi
                  LEFT JOIN users ON t_transaksi.id_penyewa = users.id
                  LEFT JOIN t_penyewa ON t_transaksi.id_penyewa = t_penyewa.id AND users.id IS NULL
                  JOIN t_mobil ON t_transaksi.nopol = t_mobil.nopol
                  WHERE t_transaksi.id_transaksi = ?";

        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $id_transaksi);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows == 0){
            echo '<div class="error">Transaksi tidak ditemukan!</div>';
            exit;
        }

        $data = $result->fetch_assoc();

        // Security check: regular users can only view their own receipts
        if($_SESSION['user_role'] !== 'admin' && $data['id_penyewa'] !== $_SESSION['user_id']) {
            echo '<div class="error">Anda tidak memiliki akses ke struk ini!</div>';
            exit;
        }

        $lama_sewa = (strtotime($data['waktu_kembali']) - strtotime($data['waktu_sewa'])) / (60*60*24) + 1;
        ?>

        <div class="struk">
            <div class="struk-header">
                🏢 RENTAL MOBIL<br>
                <small>Struk Pembayaran</small>
            </div>

            <div class="struk-body">
                <div class="struk-id">
                    <strong>ID Transaksi: #<?= str_pad($data['id_transaksi'], 6, '0', STR_PAD_LEFT) ?></strong>
                </div>

                <div class="struk-row">
                    <span>Tanggal Sewa:</span>
                    <span><strong>Tanggal:</strong> <?= date('d/m/Y', strtotime($data['waktu_sewa'])) ?> | <strong>Jam:</strong> <?= date('H:i', strtotime($data['waktu_sewa'])) ?> WIB</span>
                </div>

                <div class="struk-row">
                    <span>Tanggal Kembali:</span>
                    <span><strong>Tanggal:</strong> <?= date('d/m/Y', strtotime($data['waktu_kembali'])) ?> | <strong>Jam:</strong> <?= date('H:i', strtotime($data['waktu_kembali'])) ?> WIB</span>
                </div>

                <div class="struk-row">
                    <span>Penyewa:</span>
                    <span><?= $data['nama'] ?></span>
                </div>

                <div class="struk-row">
                    <span>No. HP:</span>
                    <span><?= $data['no_hp'] ?></span>
                </div>

                <div class="struk-row">
                    <span>Mobil:</span>
                    <span><?= $data['merek'].' '.$data['warna'] ?></span>
                </div>

                <div class="struk-row">
                    <span>Nopol:</span>
                    <span><?= $data['nopol'] ?></span>
                </div>

                <div class="struk-row">
                    <span>Lama Sewa:</span>
                    <span><?= $lama_sewa ?> hari</span>
                </div>

                <div class="struk-row">
                    <span>Harga/Hari:</span>
                    <span>Rp <?= number_format($data['sewa'],0,',','.') ?></span>
                </div>

                <div class="struk-row">
                    <span>Bayar:</span>
                    <span><em>1 x 24 jam</em></span>
                </div>

                <div class="struk-row">
                    <span><strong>TOTAL BAYAR:</strong></span>
                    <span><strong>Rp <?= number_format($data['total'],0,',','.') ?></strong></span>
                </div>
            </div>

            <div class="struk-footer">
                Terima kasih atas kunjungan Anda<br>
                Status: <strong class="status-<?= $data['status'] ?>"><?= ucfirst($data['status']) ?></strong>
            </div>
        </div>

        <div style="text-align: center; margin-top: 20px;">
            <button onclick="window.print()" class="btn">🖨 Cetak Struk</button>
            <a href="laporan.php" class="btn btn-secondary">Kembali ke Laporan</a>
        </div>
    </div>

    <style>
        .status-sewa { color: #28a745; }
        .status-selesai { color: #28a745; }
        .status-kembali { color: #28a745; }
    </style>
</body>
</html>
