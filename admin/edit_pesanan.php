<?php
include '../config/koneksi.php';

// kalau tombol simpan ditekan
if (isset($_POST['simpan'])) {
    $id = $_POST['id'];
    $berat = $_POST['berat'];
    $status = $_POST['status'];

    $query = "UPDATE tb_order SET berat='$berat', status='$status' WHERE id=$id";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>alert('Pesanan berhasil diupdate'); window.location='data_pesanan.php';</script>";
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}

// ambil data pesanan berdasarkan id
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "
        SELECT o.*, s.service_name 
        FROM tb_order o 
        JOIN tb_service s ON o.service_id = s.id 
        WHERE o.id = $id
    ";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pesanan</title>
</head>
<body>
    <h2>Edit Pesanan</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <p>Nama Layanan: <b><?= $row['service_name'] ?></b></p>
        <p>Berat (Kg): <input type="number" name="berat" value="<?= $row['berat'] ?>" required></p>
        <p>Status: 
            <select name="status">
                <option value="Menunggu" <?= $row['status']=='Menunggu'?'selected':'' ?>>Menunggu</option>
                <option value="Diproses" <?= $row['status']=='Diproses'?'selected':'' ?>>Diproses</option>
                <option value="Selesai" <?= $row['status']=='Selesai'?'selected':'' ?>>Selesai</option>
            </select>
        </p>
        <button type="submit" name="simpan">Simpan</button>
    </form>
</body>
</html>
