<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Mobil - Beranda</title>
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
        .btn-secondary {
            background: #28a745;
            color: white;
        }
        .btn-secondary:hover {
            background: #218838;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .btn-danger:hover {
            background: #c82333;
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
        .card div {
            color: #28a745;
        }
        .card strong {
            color: #218838;
        }
        .card h2 {
            color: #28a745;
        }
    </style>
</head>
<body>
    <?php
    session_start();
    include 'koneksi.php';

    $is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    $user_role = $is_logged_in ? $_SESSION['user_role'] : null;

    // Handle car deletion
    if(isset($_GET['delete']) && $is_logged_in && $user_role === 'admin') {
        $nopol = $_GET['delete'];

        // Check if car has any active rental transactions (status = 'sewa' or 'booking')
        $check_query = "SELECT COUNT(*) as active_rentals FROM t_transaksi WHERE nopol = ? AND status IN ('sewa', 'booking')";
        $check_stmt = $conn->prepare($check_query);
        $check_stmt->bind_param("s", $nopol);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        $check_row = $check_result->fetch_assoc();

        if($check_row['active_rentals'] > 0) {
            echo "<script>alert('Mobil tidak dapat dihapus karena sedang disewa/dibooking oleh {$check_row['active_rentals']} pelanggan!');</script>";
        } else {
            // Start transaction for safe deletion
            $conn->begin_transaction();

            try {
                // First delete all completed transactions for this car
                $delete_transactions = $conn->prepare("DELETE FROM t_transaksi WHERE nopol = ? AND status NOT IN ('sewa', 'booking')");
                $delete_transactions->bind_param("s", $nopol);
                $delete_transactions->execute();

                // Then delete the car
                $delete_car = $conn->prepare("DELETE FROM t_mobil WHERE nopol = ?");
                $delete_car->bind_param("s", $nopol);
                $delete_car->execute();

                // Commit transaction
                $conn->commit();

                echo "<script>alert('Mobil berhasil dihapus!'); window.location.href='index.php';</script>";
            } catch (Exception $e) {
                // Rollback on error
                $conn->rollback();
                echo "<script>alert('Gagal menghapus mobil! Error: " . $e->getMessage() . "');</script>";
            }
        }
    }
    ?>

    <nav>
        <div class="container">
            <a href="index.php">Beranda</a>

            <?php if($is_logged_in): ?>
                <a href="laporan.php">Riwayat Sewa</a>
                <?php if($user_role === 'admin'): ?>
                    <a href="moibl.php">Kelola Mobil</a>
                <?php endif; ?>
            <?php endif; ?>

            <div style="margin-left: auto; display: flex; gap: 15px; align-items: center;">
                <?php if(!$is_logged_in): ?>
                    <a href="register.php">Daftar</a>
                    <a href="login.php">Login</a>
                <?php else: ?>
                    <span style="color: #28a745; font-weight: 600;">Selamat datang, <?= $_SESSION['user_nama'] ?>!</span>
                    <a href="logout.php">Logout</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1 style="text-align: center; color: #28a745; margin-bottom: 20px; font-size: 2em;">Selamat Datang Di Rental Mobil</h1>
        <div class="card">
            <h2>🚗 Daftar Mobil Tersedia</h2>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px; margin-top: 20px;">
                <?php
                $query = "SELECT * FROM t_mobil";
                $result = mysqli_query($conn, $query);

                while($row = mysqli_fetch_assoc($result)) {
                    // Check car status: booking or sewa
                    $status_check = $conn->prepare("SELECT status FROM t_transaksi WHERE nopol = ? AND status IN ('sewa', 'booking') ORDER BY waktu_sewa DESC LIMIT 1");
                    $status_check->bind_param("s", $row['nopol']);
                    $status_check->execute();
                    $status_result = $status_check->get_result();
                    $car_status = $status_result->fetch_assoc()['status'] ?? null;
                    $is_rented = $car_status !== null;

                    $foto_url = !empty($row['foto']) ? 'uploads/' . $row['foto'] : 'https://via.placeholder.com/400x300/FFFFFF/28a745?text=No+Photo';

                    // Determine status message and color
                    $status_message = 'TERSEDIA';
                    $status_color = '#28a745'; // green
                    $status_bg = '#28a745'; // green

                    if($car_status === 'booking') {
                        $status_message = 'DIBOOKING';
                        $status_color = '#218838'; // dark green
                        $status_bg = '#218838'; // dark green
                    } elseif($car_status === 'sewa') {
                        $status_message = 'SUDAH DISEWA';
                        $status_color = '#155724'; // darker green
                        $status_bg = '#155724'; // darker green
                    }

                    echo "
                    <div style='background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(40,167,69,0.1); overflow: hidden; transition: transform 0.3s ease; " . ($is_rented ? "opacity: 0.8;" : "") . "'>
                        <div style='height: 250px; overflow: hidden; position: relative;'>
                            <img src='$foto_url' alt='{$row['merek']} {$row['warna']}' style='width: 100%; height: 100%; object-fit: cover;'>
                            <div style='position: absolute; top: 10px; right: 10px; background: {$status_bg}; color: white; padding: 5px 10px; border-radius: 15px; font-size: 0.8em; font-weight: bold;'>{$status_message}</div>
                        </div>
                        <div style='padding: 20px;'>
                            <h3 style='margin: 0 0 10px 0; color: #28a745;'>{$row['merek']} {$row['warna']}</h3>
                            <div style='display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 15px;'>
                                <div><strong>Nopol:</strong> {$row['nopol']}</div>
                                <div><strong>Tahun:</strong> {$row['tahun']}</div>
                            </div>
                            <div style='font-size: 1.2em; font-weight: bold; color: #28a745; margin-bottom: 15px;'>
                                Rp " . number_format($row['sewa'],0,',','.') . "/hari
                            </div>";

                    // Show buttons only if car is not currently rented
                    if(!$is_rented) {
                        // Show different buttons based on user role
                        if($is_logged_in && $user_role === 'admin') {
                            echo "
                                <div style='display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px;'>
                                    <a href='moibl.php?edit={$row['nopol']}' class='btn btn-secondary' style='text-align: center;'>Edit</a>
                                    <a href='?delete={$row['nopol']}' class='btn btn-danger' style='text-align: center;' onclick='return confirm(\"Yakin hapus mobil {$row['merek']} {$row['warna']}?\")'>Hapus</a>
                                </div>
                                <a href='sewa.php?nopol={$row['nopol']}' class='btn' style='display: block; margin: 0 auto; text-align: center;'>📅 Booking</a>";
                        } elseif($is_logged_in && $user_role === 'user') {
                            echo "<div style='display: flex; gap: 10px; justify-content: center; margin-top: 15px;'>
                                <button onclick=\"window.location.href='sewa.php?nopol={$row['nopol']}&action=booking'\" class='btn'>📅 Booking</button>
                                <button onclick=\"window.location.href='sewa.php?nopol={$row['nopol']}&action=sewa'\" class='btn btn-success'>Sewa</button>
                            </div>";
                        } else {
                            echo "<div style='display: flex; gap: 10px; justify-content: center; margin-top: 15px;'>
                                <button onclick=\"window.location.href='login.php?redirect=sewa.php?nopol={$row['nopol']}&action=booking'\" class='btn'>📅 Booking</button>
                                <button onclick=\"window.location.href='login.php?redirect=sewa.php?nopol={$row['nopol']}&action=sewa'\" class='btn btn-success'>Sewa</button>
                            </div>";
                        }
                    } else {
                        // Show admin buttons even for rented/booked cars
                        if($is_logged_in && $user_role === 'admin') {
                            echo "
                                <div style='display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px;'>
                                    <a href='moibl.php?edit={$row['nopol']}' class='btn btn-secondary' style='text-align: center;'>Edit</a>
                                    <a href='?delete={$row['nopol']}' class='btn btn-danger' style='text-align: center;' onclick='return confirm(\"Yakin hapus mobil {$row['merek']} {$row['warna']}?\")'>Hapus</a>
                                </div>
                                <a href='sewa.php?nopol={$row['nopol']}' class='btn' style='display: block; margin: 0 auto; text-align: center;'>📅 Booking</a>";
                        }
                    }

                    echo "
                        </div>
                    </div>";
                }
                ?>
            </div>

            <?php
            if(mysqli_num_rows($result) == 0) {
                echo "<div style='text-align: center; padding: 50px; color: #28a745; font-size: 1.1em;'>Belum ada mobil tersedia saat ini.</div>";
            }
            ?>
        </div>
    </div>
</body>
</html>
