<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Mobil - Kelola Mobil</title>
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
            background: white;
            color: black;
            border: 1px solid #28a745;
        }
        .btn-secondary:hover {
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
        input[type="text"], input[type="number"], input[type="file"] {
            border: 1px solid #28a745;
            border-radius: 5px;
            padding: 10px;
            width: 100%;
            margin-bottom: 10px;
            color: #28a745;
        }
        label {
            color: #28a745 !important;
            font-weight: bold;
        }
        .success {
            color: #28a745;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <?php
    session_start();

    // Check if admin is logged in
    if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['user_role'] !== 'admin'){
        header("Location: login.php?redirect=moibl.php");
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

        // Function to handle file upload
        function uploadFoto($file) {
            if($file['error'] == 0) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                $filename = $file['name'];
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

                if(in_array($ext, $allowed)) {
                    $new_filename = uniqid() . '.' . $ext;
                    $destination = 'uploads/' . $new_filename;

                    if(move_uploaded_file($file['tmp_name'], $destination)) {
                        return $new_filename;
                    }
                }
            }
            return null;
        }

        // Tambah Mobil
        if(isset($_POST['tambah'])){
            $nopol = $_POST['nopol'];
            $merek = $_POST['merek'];
            $warna = $_POST['warna'];
            $tahun = $_POST['tahun'];
            $sewa  = $_POST['sewa'];

            // Handle photo upload
            $foto = null;
            if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
                $foto = uploadFoto($_FILES['foto']);
            }

            $query = "INSERT INTO t_mobil (nopol,merek,warna,tahun,sewa,foto)
                      VALUES ('$nopol','$merek','$warna','$tahun','$sewa','" . ($foto ? $foto : '') . "')";
            mysqli_query($conn, $query);
            echo '<div class="success">✅ Mobil berhasil ditambahkan!</div>';
        }

        // Edit Mobil
        if(isset($_POST['update'])){
            $nopol = $_POST['nopol'];
            $merek = $_POST['merek'];
            $warna = $_POST['warna'];
            $tahun = $_POST['tahun'];
            $sewa  = $_POST['sewa'];

            // Handle photo upload
            $foto_update = '';
            if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
                $new_foto = uploadFoto($_FILES['foto']);
                if($new_foto) {
                    $foto_update = ", foto='$new_foto'";
                }
            }

            $query = "UPDATE t_mobil SET merek='$merek',warna='$warna',tahun='$tahun',sewa='$sewa' $foto_update
                      WHERE nopol='$nopol'";
            mysqli_query($conn, $query);
            echo '<div class="success">✅ Mobil berhasil diupdate!</div>';
        }

        // Hapus Mobil
        if(isset($_GET['hapus'])){
            $nopol = $_GET['hapus'];
            mysqli_query($conn,"DELETE FROM t_mobil WHERE nopol='$nopol'");
            echo '<div class="success">✅ Mobil berhasil dihapus!</div>';
        }

        // Ambil data untuk edit
        if(isset($_GET['edit'])){
            $nopol = $_GET['edit'];
            $edit = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM t_mobil WHERE nopol='$nopol'"));
        }

        // Tampilkan semua mobil
        $result = mysqli_query($conn,"SELECT * FROM t_mobil");
        ?>

        <div class="card">
            <h2>🚗 Kelola Data Mobil</h2>
            <table>
                <tr>
                    <th>No</th>
                    <th>Nopol</th>
                    <th>Merek</th>
                    <th>Warna</th>
                    <th>Tahun</th>
                    <th>Harga/Hari</th>
                    <th>Aksi</th>
                </tr>
                <?php $no=1; while($row=mysqli_fetch_assoc($result)){ ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['nopol'] ?></td>
                    <td><?= $row['merek'] ?></td>
                    <td><?= $row['warna'] ?></td>
                    <td><?= $row['tahun'] ?></td>
                    <td>Rp <?= number_format($row['sewa'],0,',','.') ?></td>
                    <td>
                        <a href="?edit=<?= $row['nopol'] ?>" class="btn btn-secondary">Edit</a>
                        <a href="?hapus=<?= $row['nopol'] ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus mobil ini?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>

        <div class="card">
            <h3>📝 <?= isset($edit) ? 'Edit' : 'Tambah' ?> Mobil</h3>
            <form method="post" enctype="multipart/form-data">
                <label for="nopol">Nomor Polisi</label>
                <input type="text" id="nopol" name="nopol" value="<?= @$edit['nopol'] ?>" required <?= isset($edit)?'readonly':'' ?>>

                <label for="merek">Merek Mobil</label>
                <input type="text" id="merek" name="merek" value="<?= @$edit['merek'] ?>" required>

                <label for="warna">Warna</label>
                <input type="text" id="warna" name="warna" value="<?= @$edit['warna'] ?>" required>

                <label for="tahun">Tahun</label>
                <input type="number" id="tahun" name="tahun" value="<?= @$edit['tahun'] ?>" required>

                <label for="sewa">Harga Sewa per Hari</label>
                <input type="number" id="sewa" name="sewa" value="<?= @$edit['sewa'] ?>" required>

                <label for="foto">Foto Mobil</label>
                <input type="file" id="foto" name="foto" accept="image/*">
                <?php if(isset($edit) && !empty($edit['foto'])): ?>
                    <div style="margin-top: 10px;">
                        <img src="uploads/<?= $edit['foto'] ?>" style="max-width: 200px; max-height: 150px; border: 1px solid #ddd; border-radius: 5px;">
                        <p style="font-size: 0.9em; color: #28a745; margin-top: 5px;">Foto saat ini - upload foto baru untuk mengganti</p>
                    </div>
                <?php endif; ?>

                <button type="submit" name="<?= isset($edit)?'update':'tambah' ?>" class="btn">
                    <?= isset($edit)?'Update Mobil':'Tambah Mobil' ?>
                </button>
                <?php if(isset($edit)): ?>
                    <a href="moibl.php" class="btn btn-secondary">Batal Edit</a>
                <?php endif; ?>
            </form>
        </div>
    </div>
</body>
</html>
