<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - Laundry Nasywa</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(135deg, #e7a6ac, #fefddb);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
        }

        .dashboard-container {
            max-width: 900px;
            width: 100%;
            margin: 40px auto;
            background: #fefddb;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }

        .dashboard-container h2 {
            font-size: 26px;
            margin-bottom: 10px;
            color: #333;
        }

        .slogan {
            font-size: 18px;
            font-weight: 600;
            color: #555;
            margin-bottom: 30px;
        }

        .menu {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 40px;
        }

        .menu a {
            display: inline-block;
            padding: 15px 25px;
            background: #e7707a;
            color: white;
            border-radius: 12px;
            font-weight: bold;
            text-decoration: none;
            font-size: 18px;
            transition: 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .menu a:hover {
            background: #e7707a;
            transform: scale(1.05);
        }

        .pricelist {
            margin-top: 30px;
        }

        .pricelist h3 {
            margin-bottom: 15px;
            color: #333;
        }

        .pricelist .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .pricelist .card {
            background: #ffb9de;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .pricelist .card:hover {
            transform: translateY(-5px);
        }

        .logout-btn {
            margin-top: 30px;
            padding: 12px 25px;
            background: #ef5350;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: #d32f2f;
        }

        /* Modal */
        #logoutModal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            justify-content: center;
            align-items: center;
            animation: fadeIn 0.3s ease;
        }

        #logoutModal .modal-content {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            width: 300px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
            animation: scaleIn 0.3s ease;
        }

        #logoutModal button {
            margin: 10px;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        #logoutModal .yes {
            background: #4caf50;
            color: white;
        }

        #logoutModal .yes:hover {
            background: #388e3c;
        }

        #logoutModal .cancel {
            background: #ccc;
        }

        #logoutModal .cancel:hover {
            background: #aaa;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes scaleIn {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body>

    <div class="dashboard-container">
        <h2>Selamat datang, <?= $_SESSION['nama']; ?> 👋</h2>
        <p class="slogan">Laundry bersih, wangi, dan rapi setiap saat ✨</p>

        <div class="menu">
            <a href="pesan.php">🧺 Pesan Sekarang!</a>
            <a href="status.php">📋 Lihat Status Pesanan</a>
        </div>

        <div class="pricelist">
            <h3>Daftar Harga Layanan</h3>
            <div class="cards">
                <div class="card">
                    <h4>Cuci Kering</h4>
                    <p>Rp 5.000 / kg</p>
                </div>
                <div class="card">
                    <h4>Cuci Setrika</h4>
                    <p>Rp 8.000 / kg</p>
                </div>
                <div class="card">
                    <h4>Setrika Saja</h4>
                    <p>Rp 6.000 / kg</p>
                </div>
            </div>
        </div>

        <button class="logout-btn" onclick="showLogoutModal()">Logout</button>
    </div>

    <!-- Modal Logout -->
    <div id="logoutModal">
        <div class="modal-content">
            <p>Yakin mau logout?</p>
            <button class="yes" onclick="window.location.href='../logout.php'">Ya</button>
            <button class="cancel" onclick="closeLogoutModal()">Batal</button>
        </div>
    </div>

<script>
function showLogoutModal() {
    document.getElementById('logoutModal').style.display = 'flex';
}
function closeLogoutModal() {
    document.getElementById('logoutModal').style.display = 'none';
}
</script>

</body>
</html>
