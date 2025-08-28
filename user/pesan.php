<?php 
session_start();
include '../config/koneksi.php';

// Pastikan hanya user biasa yang bisa akses
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}

$errors = [];
$sukses = "";

// Ambil data layanan dari tb_service
$layanan = mysqli_query($conn, "SELECT * FROM tb_service");
if (!$layanan) {
    die("Query error: " . mysqli_error($conn));
}

if (isset($_POST['submit'])) {
    $user_id   = $_SESSION['user_id']; // konsisten
    $service_id = $_POST['service_id'];
    $berat      = $_POST['berat'];
    $tanggal    = date('Y-m-d');

    if (empty($service_id) || empty($berat)) {
        $errors[] = "Semua field wajib diisi!";
    } elseif (!is_numeric($berat) || $berat <= 0) {
        $errors[] = "Berat harus berupa angka lebih dari 0";
    } else {
        $query = "INSERT INTO tb_order (user_id, service_id, berat, tanggal_pesan, status) 
                  VALUES ('$user_id', '$service_id', '$berat', '$tanggal', 'proses')";
        if (mysqli_query($conn, $query)) {
            $sukses = "Pesanan berhasil dibuat!";
        } else {
            $errors[] = "Gagal menyimpan pesanan: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesan Laundry</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e7a6ac, #e7a6ac);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: #fefddb;
            padding: 30px 40px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            max-width: 450px;
            width: 100%;
            animation: fadeIn 0.8s ease-in-out;
        }

        h2 {
            text-align: center;
            color: #d16b86;
            margin-bottom: 20px;
        }

        label {
            font-weight: 600;
            color: #555;
            display: block;
            margin-bottom: 6px;
        }

        select, input {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            border: 1px solid #ddd;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        select:focus, input:focus {
            border-color: #f3a4b5;
            box-shadow: 0 0 8px rgba(243, 164, 181, 0.4);
            outline: none;
            transform: scale(1.02);
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: #e7707a;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #d16b86;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(209,107,134,0.3);
        }

        .message {
            text-align: center;
            margin-bottom: 15px;
            font-size: 14px;
            padding: 10px;
            border-radius: 10px;
            animation: fadeIn 0.5s ease-in-out;
        }

        .error { background: #ffd6da; color: #a94442; }
        .success { background: #d4edda; color: #155724; }

        p a {
            text-decoration: none;
            color: #d16b86;
            font-weight: bold;
            transition: 0.3s;
        }
        p a:hover { color: #a94465; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Form Pesan Laundry</h2>

        <?php if (!empty($errors)): ?>
            <div class="message error">
                <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
            </div>
        <?php endif; ?>

        <?php if ($sukses): ?>
            <div class="message success">
                <p><?= $sukses; ?></p>
            </div>
        <?php endif; ?>

        <form action="" method="post">
            <label>Layanan:</label>
            <select name="service_id" required>
                <option value="">-- Pilih Layanan --</option>
                <?php while ($row = mysqli_fetch_assoc($layanan)) : ?>
                    <option value="<?= $row['id']; ?>">
                        <?= $row['service_name']; ?> - Rp<?= number_format($row['price_per_kg'], 0, ',', '.'); ?>/kg
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Berat (kg):</label>
            <input type="number" name="berat" step="0.1" min="0.1" required>

            <button type="submit" name="submit">Kirim Pesanan</button>
        </form>

        <p style="text-align:center; margin-top:15px;">
            <a href="dashboard.php">← Kembali ke Dashboard</a>
        </p>
    </div>
</body>
</html>
