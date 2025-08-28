<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fefddb; /* soft cream */
            margin: 0;
            padding: 0;
            color: #333;
            animation: fadeIn 1s ease-in-out;
        }
        header {
            background-color: #e7707a;
            padding: 20px;
            text-align: center;
            color: white;
            border-bottom: 4px solid #e7a6ac;
        }
        h1 {
            margin: 0;
            font-size: 28px;
        }
        .container {
            max-width: 700px;
            margin: 40px auto;
            padding: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
            text-align: center;
            animation: slideUp 1s ease;
        }
        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .menu a, .menu button {
            display: block;
            background: #e7a6ac;
            color: white;
            text-decoration: none;
            padding: 20px;
            border-radius: 15px;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        .menu a:hover, .menu button:hover {
            background: #e7707a;
            transform: scale(1.05);
            box-shadow: 0 6px 12px rgba(0,0,0,0.2);
        }
        footer {
    text-align: center;
    padding: 12px;
    background: #e7a6ac;
    color: white;
    border-top: 4px solid #e7707a;
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
}

        

        /* Modal Logout */
        #logoutModal {
            display: none; 
            position: fixed; 
            top:0; left:0; 
            width:100%; height:100%; 
            background: rgba(0,0,0,0.5); 
            justify-content:center; 
            align-items:center;
            animation: fadeIn 0.5s ease;
        }
        #logoutModal .modal-content {
            background:white; 
            padding:20px; 
            border-radius:10px; 
            text-align:center;
            animation: scaleUp 0.3s ease;
        }
        #logoutModal button {
            margin: 10px;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }
        #logoutModal .confirm {
            background: #e7707a;
            color: white;
        }
        #logoutModal .cancel {
            background: #ccc;
        }

        /* Animasi */
        @keyframes fadeIn {
            from {opacity: 0;}
            to {opacity: 1;}
        }
        @keyframes slideUp {
            from {transform: translateY(30px); opacity: 0;}
            to {transform: translateY(0); opacity: 1;}
        }
        @keyframes scaleUp {
            from {transform: scale(0.8);}
            to {transform: scale(1);}
        }
    </style>
</head>
<body>

    <header>
        <h1>Dashboard Admin</h1>
        <p>Selamat datang, <?= $_SESSION['nama']; ?> (Admin)</p>
    </header>

    <div class="container">
        <h2>Menu Utama</h2>
        <div class="menu">
            <a href="edit_pesanan.php">Edit Pesanan</a>
            <button onclick="showLogoutModal()">Logout</button>
        </div>
    </div>

    <!-- Modal Logout -->
    <div id="logoutModal">
        <div class="modal-content">
            <p>Yakin mau logout?</p>
            <button class="confirm" onclick="window.location.href='../logout.php'">Ya</button>
            <button class="cancel" onclick="closeLogoutModal()">Batal</button>
        </div>
    </div>

    <footer>
        <p>Admin Panel - Laundry App</p>
    </footer>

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
