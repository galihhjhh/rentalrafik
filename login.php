<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rental Mobil</title>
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
        input[type="text"], input[type="password"] {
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
        input::placeholder {
            color: #28a745;
            opacity: 0.7;
        }
        .error {
            color: #28a745;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card" style="max-width: 400px; margin: 100px auto;">
            <h2 style="text-align: center;">🔐 Login</h2>

            <?php
            session_start();
            include 'koneksi.php';

            if(isset($_POST['login'])){
                $username = trim($_POST['username']);
                $password = trim($_POST['password']);

                // Check user in database
                $stmt = $conn->prepare("SELECT id, nama, password, role FROM users WHERE username = ?");
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();

                if($result->num_rows == 1){
                    $user = $result->fetch_assoc();

                    // Verify password
                    if(password_verify($password, $user['password'])){
                        // Set session based on role
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_nama'] = $user['nama'];
                        $_SESSION['user_role'] = $user['role'];
                        $_SESSION['logged_in'] = true;

                        // Redirect to intended page or index
                        $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';
                        header("Location: $redirect");
                        exit;
                    } else {
                        echo '<div class="error" style="margin-bottom: 20px;">Password salah!</div>';
                    }
                } else {
                    echo '<div class="error" style="margin-bottom: 20px;">Username tidak ditemukan!</div>';
                }
            }
            ?>

            <form method="post">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>

                <button type="submit" name="login" class="btn" style="width: 100%;">Login</button>
            </form>

            <div style="text-align: center; margin-top: 20px; color: #28a745; font-size: 0.9em;">
                Belum punya akun? <a href="register.php">Daftar sekarang</a>
            </div>
        </div>
    </div>
</body>
</html>
