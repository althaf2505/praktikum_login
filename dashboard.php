<?php
session_start();

// Validasi session: Cegah akses jika belum login
if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit();
}

// Include koneksi database
include 'koneksi.php';

// Logika penghapusan data (hanya bisa dieksekusi jika session adalah "admin")
if (isset($_GET['hapus']) && $_SESSION['nama'] === 'admin') {
    $id = intval($_GET['hapus']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</h2>

    <a href="logout.php"><button>Logout</button></a>

    <?php if ($_SESSION['nama'] === 'admin'): ?>

        <h3>Menu Admin: Kelola Pengguna</h3>
        <?php
            $result = $conn->query("SELECT id, nama FROM users");
        ?>
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['id']; ?>"><button>Edit</button></a>
                        <a href="dashboard.php?hapus=<?php echo $row['id']; ?>"
                           onclick="return confirm('Yakin hapus pengguna ini?')"><button>Hapus</button></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    <?php endif; ?>
</body>
</html>