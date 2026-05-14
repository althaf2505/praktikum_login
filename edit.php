<?php
session_start();
include 'koneksi.php';

// Proteksi halaman: tolak akses jika bukan admin atau ID tidak ada
if (!isset($_SESSION['nama']) || $_SESSION['nama'] !== 'admin' || !isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = intval($_GET['id']);

// Ambil data pengguna berdasarkan ID
$stmt = $conn->prepare("SELECT id, nama FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Jika ID tidak ditemukan, kembalikan ke dashboard
if (!$user) {
    header("Location: dashboard.php");
    exit();
}

// Logika pembaruan data saat formulir dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_baru     = trim($_POST['nama']);
    $password_baru = trim($_POST['password']);

    // Enkripsi password baru sebelum disimpan ke database
    $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);

    $update = $conn->prepare("UPDATE users SET nama = ?, password = ? WHERE id = ?");
    $update->bind_param("ssi", $nama_baru, $password_hash, $id);
    $update->execute();
    $update->close();

    // Redirect ke dashboard setelah berhasil update
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pengguna</title>
</head>
<body>
    <h2>Edit Pengguna</h2>

    <form method="POST" action="edit.php?id=<?php echo $user['id']; ?>">
        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?php echo htmlspecialchars($user['nama']); ?>"><br><br>

        <label>Password Baru:</label><br>
        <input type="password" name="password"><br><br>

        <button type="submit">Simpan</button>
        <a href="dashboard.php"><button type="button">Batal</button></a>
    </form>
</body>
</html>