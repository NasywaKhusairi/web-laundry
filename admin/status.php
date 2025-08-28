<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Update status pesanan jika admin mengubah
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status   = $_POST['status'];

    $update = mysqli_query($conn, "UPDATE tb_order SET status='$status' WHERE id='$order_id'");
    if ($update) {
        $pesan = "Status pesanan berhasil diperbarui.";
    } else {
        $pesan = "Gagal memperbarui status: " . mysqli_error($conn);
    }
}

// Ambil semua pesanan dari semua user
$query = "
    SELECT o.id, u.username, s.service_name, o.berat, s.price_per_kg, 
           o.tanggal_pesan, o.status
    FROM tb_order o
    JOIN tb_service s ON o.service_id = s.id
    JOIN tb_user u ON o.user_id = u.id
    ORDER BY o.tanggal_pesan DESC
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Pesanan</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        form {
            margin: 0;
        }
    </style>
</head>
<body>
    <h2>Kelola Pesanan Laundry</h2>

    <?php if (isset($pesan)) echo "<p style='color:green;'>$pesan</p>"; ?>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <tr>
                <th>No</th>
                <th>Nama User</th>
                <th>Layanan</th>
                <th>Berat (kg)</th>
                <th>Harga/kg</th>
                <th>Total Harga</th>
                <th>Tanggal Pesan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['username']); ?></td>
                    <td><?= htmlspecialchars($row['service_name']); ?></td>
                    <td><?= $row['berat']; ?></td>
                    <td>Rp<?= number_format($row['price_per_kg'], 0, ',', '.'); ?></td>
                    <td>Rp<?= number_format($row['berat'] * $row['price_per_kg'], 0, ',', '.'); ?></td>
                    <td><?= $row['tanggal_pesan']; ?></td>
                    <td><?= ucfirst($row['status']); ?></td>
                    <td>
                        <form action="" method="post">
                            <input type="hidden" name="order_id" value="<?= $row['id']; ?>">
                            <select name="status">
                                <option value="proses" <?= ($row['status'] == 'proses') ? 'selected' : ''; ?>>Proses</option>
                                <option value="selesai" <?= ($row['status'] == 'selesai') ? 'selected' : ''; ?>>Selesai</option>
                                <option value="diambil" <?= ($row['status'] == 'diambil') ? 'selected' : ''; ?>>Diambil</option>
                            </select>
                            <button type="submit" name="update_status">Update</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Tidak ada pesanan.</p>
    <?php endif; ?>

    <p><a href="dashboard.php">Kembali ke Dashboard Admin</a></p>
</body>
</html>
