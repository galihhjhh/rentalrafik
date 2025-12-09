<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Mobil - Laporan Transaksi</title>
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
        .btn-success {
            background: white;
            color: black;
            border: 1px solid #28a745;
        }
        .btn-success:hover {
            background: #F0F0F0;
        }
        .btn-danger {
            background: white;
            color: black;
            border: 1px solid #28a745;
        }
        .btn-danger:hover {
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
        .card div, .card p {
            color: #28a745;
        }
        .card a {
            color: #28a745;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #FFFFFF;
            padding: 10px;
            text-align: left;
            color: black;
        }
        th {
            background: #28a745;
            color: white;
        }
        input[type="text"], input[type="date"] {
            border: 1px solid #28a745;
            border-radius: 5px;
            padding: 10px;
            width: 100%;
            color: #28a745;
        }
        label {
            color: #28a745 !important;
            font-weight: bold;
        }
        .status-booking { color: #28a745; font-weight: bold; }
        .status-sewa { color: #28a745; font-weight: bold; }
        .status-selesai { color: #28a745; font-weight: bold; }
        .status-kembali { color: #28a745; font-weight: bold; }
        .status-gagal { color: #28a745; font-weight: bold; }
        @media print {
            nav, .btn { display: none; }
            body { background: white; }
            .card { box-shadow: none; border: 1px solid #ddd; }
        }
    </style>
</head>
<body>
    <?php
    session_start();

    // Set timezone to Jakarta
    date_default_timezone_set('Asia/Jakarta');

    // Check if user is logged in (any role)
    if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true){
        header("Location: login.php?redirect=laporan.php");
        exit;
    }
    ?>

    <nav>
        <div class="container">
            <a href="index.php">Beranda</a>
            <a href="laporan.php">Riwayat Sewa</a>
            <?php if($_SESSION['user_role'] === 'admin'): ?>
                <a href="moibl.php">Kelola Mobil</a>
            <?php endif; ?>
            <a href="logout.php" style="margin-left: auto;">Logout (<?= $_SESSION['user_nama'] ?>)</a>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <?php if($_SESSION['user_role'] === 'admin'): ?>
                <h2>📊 Laporan Semua Transaksi Sewa Mobil</h2>
            <?php else: ?>
                <h2>📋 Riwayat Sewa Mobil Saya</h2>
            <?php endif; ?>

            <?php
            include 'koneksi.php';

            // Calculate statistics
            if($_SESSION['user_role'] === 'admin') {
                // Admin statistics - all transactions
                $stats_query = "SELECT
                    COUNT(*) as total_transaksi,
                    SUM(total) as total_omset,
                    SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as transaksi_selesai,
                    SUM(CASE WHEN status IN ('sewa', 'booking') THEN 1 ELSE 0 END) as transaksi_aktif
                    FROM t_transaksi";
            } else {
                // User statistics - only their transactions
                $stats_query = "SELECT
                    COUNT(*) as total_transaksi,
                    SUM(total) as total_omset,
                    SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as transaksi_selesai,
                    SUM(CASE WHEN status IN ('sewa', 'booking') THEN 1 ELSE 0 END) as transaksi_aktif
                    FROM t_transaksi WHERE id_penyewa = ?";
            }

            if($_SESSION['user_role'] === 'admin') {
                $stats_result = mysqli_query($conn, $stats_query);
            } else {
                $stats_stmt = $conn->prepare($stats_query);
                $stats_stmt->bind_param("i", $_SESSION['user_id']);
                $stats_stmt->execute();
                $stats_result = $stats_stmt->get_result();
            }

            $stats = mysqli_fetch_assoc($stats_result);
            ?>

            <!-- Statistics Summary -->
            <div style="background: white; padding: 25px; border-radius: 15px; margin-bottom: 25px; border: 2px solid #28a745; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                <div style="text-align: center;">
                    <div style="font-size: 2.5em; font-weight: bold; color: #28a745;">💰</div>
                    <div style="font-size: 1.8em; font-weight: bold; color: #28a745;">Rp <?= number_format($stats['total_omset'] ?? 0, 0, ',', '.') ?></div>
                    <div style="color: #28a745; font-weight: 600; margin-top: 5px;">Total Omset</div>
                </div>

                <div style="text-align: center;">
                    <div style="font-size: 2.5em; font-weight: bold; color: #28a745;">📊</div>
                    <div style="font-size: 1.8em; font-weight: bold; color: #28a745;"><?= number_format($stats['total_transaksi'] ?? 0) ?></div>
                    <div style="color: #28a745; font-weight: 600; margin-top: 5px;">Jumlah Transaksi</div>
                </div>

                <div style="text-align: center;">
                    <div style="font-size: 2.5em; font-weight: bold; color: #28a745;">✅</div>
                    <div style="font-size: 1.8em; font-weight: bold; color: #28a745;"><?= number_format($stats['transaksi_selesai'] ?? 0) ?></div>
                    <div style="color: #28a745; font-weight: 600; margin-top: 5px;">Transaksi Selesai</div>
                </div>

                <div style="text-align: center;">
                    <div style="font-size: 2.5em; font-weight: bold; color: #28a745;">🔄</div>
                    <div style="font-size: 1.8em; font-weight: bold; color: #28a745;"><?= number_format($stats['transaksi_aktif'] ?? 0) ?></div>
                    <div style="color: #28a745; font-weight: 600; margin-top: 5px;">Transaksi Aktif</div>
                </div>
            </div>

            <!-- Search Form -->
            <div style="background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; border: 2px solid #28a745;">
                <h3 style="margin-top: 0; color: #28a745;">🔍 Pencarian Transaksi</h3>
                <form method="GET" style="display: flex; flex-wrap: wrap; gap: 15px; align-items: end;">
                    <div style="flex: 1; min-width: 200px;">
                        <label for="search_query" style="display: block; margin-bottom: 5px; font-weight: 600;">Cari Umum</label>
                        <input type="text" id="search_query" name="q" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" placeholder="Cari nama, mobil, nopol, status..." style="width: 100%; padding: 12px; border: 1px solid #28a745; border-radius: 5px; font-size: 14px; color: #28a745;">
                    </div>

                    <div style="flex: 1; min-width: 150px;">
                        <label for="tanggal_sewa" style="display: block; margin-bottom: 5px; font-weight: 600;">Tanggal Sewa</label>
                        <input type="date" id="tanggal_sewa" name="tanggal_sewa" value="<?= htmlspecialchars($_GET['tanggal_sewa'] ?? '') ?>" style="width: 100%; padding: 12px; border: 1px solid #28a745; border-radius: 5px; font-size: 14px; color: #28a745;">
                    </div>

                    <div style="flex: 1; min-width: 150px;">
                        <label for="tanggal_kembali" style="display: block; margin-bottom: 5px; font-weight: 600;">Tanggal Kembali</label>
                        <input type="date" id="tanggal_kembali" name="tanggal_kembali" value="<?= htmlspecialchars($_GET['tanggal_kembali'] ?? '') ?>" style="width: 100%; padding: 12px; border: 1px solid #28a745; border-radius: 5px; font-size: 14px; color: #28a745;">
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="btn">🔍 Cari</button>
                        <a href="laporan.php" class="btn btn-secondary" style="text-decoration: none; text-align: center;">🔄 Reset</a>
                    </div>
                </form>

                <?php
                // Show active search
                $search_info = [];
                if(!empty(trim($_GET['q'] ?? ''))) {
                    $search_info[] = "Umum: \"" . htmlspecialchars(trim($_GET['q'])) . "\"";
                }
                if(!empty($_GET['tanggal_sewa'] ?? '')) {
                    $search_info[] = "Tanggal Sewa: " . htmlspecialchars($_GET['tanggal_sewa']);
                }
                if(!empty($_GET['tanggal_kembali'] ?? '')) {
                    $search_info[] = "Tanggal Kembali: " . htmlspecialchars($_GET['tanggal_kembali']);
                }
                if(!empty($search_info)) {
                    echo "<div style='margin-top: 10px; font-size: 0.9em; color: #28a745;'>";
                    echo "<strong>Pencarian:</strong> " . implode(", ", $search_info);
                    echo "</div>";
                }
                ?>
            </div>

            <table>
                <tr>
                    <th>No</th>
                    <th>Penyewa</th>
                    <th>Mobil</th>
                    <th>Nopol</th>
                    <th>Tanggal Sewa</th>
                    <th>Tanggal Kembali</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
                <?php
                include 'koneksi.php';

                // Build query with all conditions
                $where_conditions = [];
                $params = [];
                $types = "";

                // Always include user filter for non-admin
                if($_SESSION['user_role'] !== 'admin') {
                    $where_conditions[] = "t_transaksi.id_penyewa = ?";
                    $params[] = $_SESSION['user_id'];
                    $types .= "i";
                }

                // Add search conditions
                if(!empty(trim($_GET['q'] ?? ''))) {
                    $search_term = trim($_GET['q']);
                    $where_conditions[] = "(COALESCE(users.nama, t_penyewa.nama) LIKE ? OR
                                          t_mobil.merek LIKE ? OR
                                          t_mobil.nopol LIKE ? OR
                                          t_transaksi.status LIKE ?)";
                    $params[] = "%" . $search_term . "%";
                    $params[] = "%" . $search_term . "%";
                    $params[] = "%" . $search_term . "%";
                    $params[] = "%" . $search_term . "%";
                    $types .= "ssss";
                }

                if(!empty($_GET['tanggal_sewa'] ?? '')) {
                    $where_conditions[] = "DATE(t_transaksi.waktu_sewa) = ?";
                    $params[] = $_GET['tanggal_sewa'];
                    $types .= "s";
                }

                if(!empty($_GET['tanggal_kembali'] ?? '')) {
                    $where_conditions[] = "DATE(t_transaksi.waktu_kembali) = ?";
                    $params[] = $_GET['tanggal_kembali'];
                    $types .= "s";
                }

                // Build the complete query
                $where_clause = !empty($where_conditions) ? " WHERE " . implode(" AND ", $where_conditions) : "";

                $base_query = "FROM t_transaksi
                              LEFT JOIN users ON t_transaksi.id_penyewa = users.id
                              LEFT JOIN t_penyewa ON t_transaksi.id_penyewa = t_penyewa.id
                              JOIN t_mobil ON t_transaksi.nopol = t_mobil.nopol
                              $where_clause";

                // Final query
                $query = "SELECT t_transaksi.id_transaksi,
                                 COALESCE(users.nama, t_penyewa.nama) AS penyewa,
                                 t_mobil.merek AS mobil, t_mobil.nopol,
                                 t_transaksi.waktu_sewa, t_transaksi.waktu_kembali,
                                 t_transaksi.total, t_transaksi.status
                          $base_query
                          ORDER BY t_transaksi.waktu_sewa DESC";

                // Handle car return action (admin only)
                if(isset($_GET['kembalikan']) && is_numeric($_GET['kembalikan']) && $_SESSION['user_role'] === 'admin') {
                    $id_transaksi = $_GET['kembalikan'];
                    $update_stmt = $conn->prepare("UPDATE t_transaksi SET status = 'selesai' WHERE id_transaksi = ? AND status = 'sewa'");
                    $update_stmt->bind_param("i", $id_transaksi);
                    if($update_stmt->execute()) {
                        echo "<script>alert('Mobil berhasil dikembalikan!'); window.location.href='laporan.php';</script>";
                        exit;
                    } else {
                        echo "<script>alert('Gagal mengupdate status mobil!');</script>";
                    }
                }

                // Handle booking action (admin only)
                if(isset($_GET['booking']) && is_numeric($_GET['booking']) && $_SESSION['user_role'] === 'admin') {
                    $id_transaksi = $_GET['booking'];
                    $update_stmt = $conn->prepare("UPDATE t_transaksi SET status = 'sewa' WHERE id_transaksi = ? AND status = 'booking'");
                    $update_stmt->bind_param("i", $id_transaksi);
                    if($update_stmt->execute()) {
                        echo "<script>alert('Status berhasil diubah menjadi sewa!'); window.location.href='laporan.php';</script>";
                        exit;
                    } else {
                        echo "<script>alert('Gagal mengupdate status mobil!');</script>";
                    }
                }

                // Handle gagal/batal action (admin only)
                if(isset($_GET['gagal']) && is_numeric($_GET['gagal']) && $_SESSION['user_role'] === 'admin') {
                    $id_transaksi = $_GET['gagal'];
                    $update_stmt = $conn->prepare("UPDATE t_transaksi SET status = 'gagal' WHERE id_transaksi = ? AND status = 'booking'");
                    $update_stmt->bind_param("i", $id_transaksi);
                    if($update_stmt->execute()) {
                        echo "<script>alert('Status berhasil diubah menjadi gagal!'); window.location.href='laporan.php';</script>";
                        exit;
                    } else {
                        echo "<script>alert('Gagal mengupdate status transaksi!');</script>";
                    }
                }

                // Execute query with parameters
                if(!empty($params)) {
                    $stmt = $conn->prepare($query);
                    $stmt->bind_param($types, ...$params);
                    $stmt->execute();
                    $result = $stmt->get_result();
                } else {
                    $result = mysqli_query($conn, $query);
                }

                $no=1;
                while($row = mysqli_fetch_assoc($result)){
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['penyewa'] ?></td>
                    <td><?= $row['mobil'] ?></td>
                    <td><?= $row['nopol'] ?></td>
                    <td><strong>Tanggal:</strong> <?= date('d/m/Y', strtotime($row['waktu_sewa'])) ?><br><strong>Jam:</strong> <?= date('H:i', strtotime($row['waktu_sewa'])) ?> WIB</td>
                    <td><strong>Tanggal:</strong> <?= date('d/m/Y', strtotime($row['waktu_kembali'])) ?><br><strong>Jam:</strong> <?= date('H:i', strtotime($row['waktu_kembali'])) ?> WIB</td>
                    <td>Rp <?= number_format($row['total'],0,',','.') ?></td>
                    <td><span class="status-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
                    <td>
                        <a href="struk.php?id=<?= $row['id_transaksi'] ?>" class="btn" target="_blank" title="Cetak Struk Pembayaran">🖨 Cetak Struk</a>
                        <?php if($_SESSION['user_role'] === 'admin' && $row['status'] === 'booking'): ?>
                            <br><a href="?booking=<?= $row['id_transaksi'] ?>" class="btn btn-success" onclick="return confirm('Penyewa sudah bayar? Ubah status menjadi sewa?')" style="margin-top: 5px;" title="Ubah status menjadi sewa (sudah bayar)">Bayar</a>
                            <br><a href="?gagal=<?= $row['id_transaksi'] ?>" class="btn btn-danger" onclick="return confirm('Penyewa tidak jadi bayar? Batalkan booking ini?')" style="margin-top: 5px;" title="Batalkan booking (tidak bayar)">Gagal</a>
                        <?php elseif($_SESSION['user_role'] === 'admin' && $row['status'] === 'sewa'): ?>
                            <br><a href="?kembalikan=<?= $row['id_transaksi'] ?>" class="btn btn-secondary" onclick="return confirm('Apakah mobil <?= $row['mobil'] ?> sudah dikembalikan?')" style="margin-top: 5px;" title="Tandai mobil sudah dikembalikan">✅ Kembalikan</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php } ?>
            </table>

            <?php
            if(mysqli_num_rows($result) == 0) {
                if($_SESSION['user_role'] === 'admin') {
                    echo "<div style='text-align: center; padding: 50px; color: #28a745; font-size: 1.1em;'>Belum ada transaksi sewa.</div>";
                } else {
                    echo "<div style='text-align: center; padding: 50px; color: #28a745; font-size: 1.1em;'>Anda belum pernah menyewa mobil.</div>";
                }
            }
            ?>
        </div>
    </div>

    <style>
        .status-booking { color: #28a745; font-weight: bold; }
        .status-sewa { color: #28a745; font-weight: bold; }
        .status-selesai { color: #28a745; font-weight: bold; }
        .status-kembali { color: #28a745; font-weight: bold; }
        .status-gagal { color: #28a745; font-weight: bold; }
    </style>
</body>
</html>
