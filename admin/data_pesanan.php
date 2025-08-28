<?php
include '../config/koneksi.php';

// Query untuk ambil data pesanan + harga layanan
$query = "
    SELECT 
        o.id, 
        u.nama AS nama_user, 
        s.service_name, 
        s.price AS price_per_kg, 
        o.berat, 
        (o.berat * s.price) AS total_harga,
        o.tanggal_pesan, 
        o.status
    FROM tb_order o
    JOIN tb_user u ON o.user_id = u.id
    JOIN tb_service s ON o.service_id = s.id
    ORDER BY o.id DESC
";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pesanan Laundry</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        a {
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
        }
        .edit {
            background-color: #4CAF50;
            color: white;
        }
        .hapus {
            background-color: #f44336;
            color: white;
        }
    </style>
</head>
<body>

<h2>Data Pesanan Laundry</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Nama Pelanggan</th>
        <th>Layanan</th>
        <th>Berat (Kg)</th>
        <th>Total Harga</th>
        <th>Status</th>
        <th>Tanggal</th>
        <th>Aksi</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['nama_user'] ?></td>
            <td><?= $row['service_name'] ?></td>
            <td><?= $row['berat'] ?></td>
            <td>Rp<?= number_format($row['total_harga'], 0, ',', '.') ?></td>
            <td><?= $row['status'] ?></td>
            <td><?= $row['tanggal_pesan'] ?></td>
            <td>
                <a href="edit_pesanan.php?id=<?= $row['id'] ?>">Edit</a> |
                <a href="hapus_pesanan.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
            </td>
        </tr>
    <?php } ?>
</table>
