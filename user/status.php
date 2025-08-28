<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data pesanan user
$query = "
    SELECT o.id, s.service_name, o.berat, s.price_per_kg, o.tanggal_pesan, o.status
    FROM tb_order o
    JOIN tb_service s ON o.service_id = s.id
    WHERE o.user_id = '$user_id'
    ORDER BY o.tanggal_pesan DESC
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Pesanan</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-color: #ffefdb;
            margin: 0;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #e7707a;
            margin-bottom: 20px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin: auto;
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
        }

        th {
            background: linear-gradient(135deg, #e7a6ac, #e7707a);
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #fff5f5;
        }

        tr:hover {
            background-color: #ffe4e9;
            transform: scale(1.01);
            transition: 0.3s ease-in-out;
        }

        .btn-back {
            display: block;
            width: fit-content;
            margin: 20px auto;
            padding: 10px 20px;
            text-decoration: none;
            background-color: #e7707a;
            color: white;
            border-radius: 25px;
            font-weight: bold;
            transition: 0.3s ease;
        }

        .btn-back:hover {
            background-color: #e7a6ac;
            transform: translateY(-3px);
        }

        p {
            text-align: center;
            color: #555;
        }
    </style>
</head>
<body>
    <h2>Status Pesanan Laundry</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <tr>
                <th>No</th>
                <th>Layanan</th>
                <th>Berat (kg)</th>
                <th>Harga/kg</th>
                <th>Total Harga</th>
                <th>Tanggal Pesan</th>
                <th>Status</th>
            </tr>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['service_name']); ?></td>
                    <td><?= $row['berat']; ?></td>
                    <td>Rp<?= number_format($row['price_per_kg'], 0, ',', '.'); ?></td>
                    <td><b>Rp<?= number_format($row['berat'] * $row['price_per_kg'], 0, ',', '.'); ?></b></td>
                    <td><?= $row['tanggal_pesan']; ?></td>
                    <td><?= ucfirst($row['status']); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Belum ada pesanan.</p>
    <?php endif; ?>

    <a href="dashboard.php" class="btn-back">⬅ Kembali ke Dashboard</a>
</body>
</html>
