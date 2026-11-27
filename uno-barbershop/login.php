<?php
session_start();
include 'koneksi.php';

/* =====================================================
   REGISTER  -> password di-HASH (bcrypt) sebelum disimpan
   ===================================================== */
if (isset($_POST['register'])) {
    $nama     = trim($_POST['nama']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // Cek email sudah terdaftar atau belum (prepared statement)
    $cek = mysqli_prepare($conn, "SELECT id_user FROM users WHERE email = ?");
    mysqli_stmt_bind_param($cek, "s", $email);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);

    if (mysqli_stmt_num_rows($cek) > 0) {
        echo "<script>alert('Email / No. HP sudah terdaftar!'); window.location='login.php';</script>";
        exit;
    }

    // HASHING: password_hash() memakai bcrypt + salt acak otomatis
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($conn, "INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'pelanggan')");
    mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $password_hash);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Pendaftaran berhasil! Silakan login.'); window.location='login.php';</script>";
        exit;
    }
}

/* =====================================================
   LOGIN -> verifikasi hash dengan password_verify()
   ===================================================== */
if (isset($_POST['login'])) {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $role     = $_POST['role'];

    // Ambil user berdasarkan email + role SAJA (password tidak dibandingkan di SQL)
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ? AND role = ?");
    mysqli_stmt_bind_param($stmt, "ss", $email, $role);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data   = mysqli_fetch_assoc($result);

    if ($data && password_verify($password, $data['password'])) {

        // Upgrade hash otomatis jika algoritma/cost default PHP sudah berubah
        if (password_needs_rehash($data['password'], PASSWORD_DEFAULT)) {
            $new_hash = password_hash($password, PASSWORD_DEFAULT);
            $up = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id_user = ?");
            mysqli_stmt_bind_param($up, "si", $new_hash, $data['id_user']);
            mysqli_stmt_execute($up);
        }

        session_regenerate_id(true); // cegah session fixation
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama']    = $data['nama'];
        $_SESSION['role']    = $data['role'];

        if ($role == 'admin') header("Location: admin.php");
        else if ($role == 'barber') header("Location: barber.php");
        else header("Location: index.php");
        exit;
    } else {
        echo "<script>alert('Akun tidak ditemukan, password salah, atau Role salah!'); window.location='login.php';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Uno Barbershop</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; }
        body { background: #EFE6DE; display: flex; justify-content: center; align-items: center; height: 100vh; color: #2b1414; }
        .auth-container { background: #fff; width: 400px; border-radius: 8px; box-shadow: 0 4px 15px rgba(154,0,2,0.15); overflow: hidden; border: 1px solid #e1d3c5; }
        .auth-tabs { display: flex; background: #2b1414; }
        .tab-btn { flex: 1; padding: 1rem; border: none; background: transparent; color: #e1d3c5; cursor: pointer; font-weight: bold; font-size: 1rem; transition: 0.3s; }
        .tab-btn.active { background: #9A0002; color: #EFE6DE; }
        .auth-form { padding: 2.5rem 2rem; display: none; }
        .auth-form.active { display: block; }
        .auth-form h2 { margin-bottom: 1.5rem; text-align: center; color: #9A0002; }
        .form-group { margin-bottom: 1.2rem; }
        label { display: block; margin-bottom: 0.4rem; font-weight: bold; font-size: 0.9rem; color: #2b1414; }
        input, select { width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 4px; background-color: #fcfaf7; font-size: 1rem; color: #2b1414; }
        input:focus, select:focus { outline: 2px solid #9A0002; }
        button { width: 100%; padding: 0.75rem; background: #9A0002; color: #EFE6DE; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; font-size: 1rem; margin-top: 1rem; transition: background 0.2s; }
        button:hover { background: #730001; }
    </style>
</head>
<body>
<div class="auth-container">
    <div class="auth-tabs">
        <button class="tab-btn active" onclick="switchTab('login')">Masuk</button>
        <button class="tab-btn" onclick="switchTab('register')">Daftar</button>
    </div>

    <div id="login" class="auth-form active">
        <h2>Login Sistem</h2>
        <form method="POST">
            <div class="form-group">
                <label>Masuk Sebagai</label>
                <select name="role" required>
                    <option value="pelanggan">Pelanggan</option>
                    <option value="barber">Barber (Kapster)</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="form-group">
                <label>Email / No. HP</label>
                <input type="text" name="email" placeholder="Masukkan Email/HP" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan Password" required>
            </div>
            <button type="submit" name="login">Masuk ke Antrean</button>
        </form>
    </div>

    <div id="register" class="auth-form">
        <h2>Buat Akun Pelanggan</h2>
        <form method="POST">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Nama Anda" required>
            </div>
            <div class="form-group">
                <label>Email / No. HP</label>
                <input type="text" name="email" placeholder="Email atau HP aktif" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Buat Password" required>
            </div>
            <button type="submit" name="register">Daftar Sekarang</button>
        </form>
    </div>
</div>

<script>
    function switchTab(id) {
        document.querySelectorAll('.auth-form').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
        document.getElementById(id).classList.add('active');
        event.target.classList.add('active');
    }
</script>
</body>
</html>