<?php
/**
 * Jalankan SEKALI (buka lewat browser) bila database lama masih berisi
 * password plaintext. Setelah selesai, HAPUS file ini dari server.
 */
include 'koneksi.php';

$res = mysqli_query($conn, "SELECT id_user, password FROM users");
$jumlah = 0;

while ($u = mysqli_fetch_assoc($res)) {
    // Lewati jika sudah berupa hash bcrypt ($2y$...)
    if (strpos($u['password'], '$2y$') === 0) continue;

    $hash = password_hash($u['password'], PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id_user = ?");
    mysqli_stmt_bind_param($stmt, "si", $hash, $u['id_user']);
    mysqli_stmt_execute($stmt);
    $jumlah++;
}
echo "Selesai. $jumlah password berhasil di-hash. Hapus file ini sekarang!";
