<?php
include 'config.php';

// Ambil semua data buket
$sql = "SELECT * FROM buket ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buket Shizaya - Manajemen Produk</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f8f0f5;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        header {
            background: linear-gradient(135deg, #d8a7b1, #e6c7d0);
            color: white;
            padding: 30px 0;
            text-align: center;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .btn {
            display: inline-block;
            background-color: #d8a7b1;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 16px;
            transition: background-color 0.3s;
            margin: 5px;
        }

        .btn:hover {
            background-color: #c895a1;
        }

        .btn-danger {
            background-color: #e6a4b4;
        }

        .btn-danger:hover {
            background-color: #d893a3;
        }

        .btn-edit {
            background-color: #e6c7d0;
            color: #333;
        }

        .btn-edit:hover {
            background-color: #d8b6c0;
        }

        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-icon {
            height: 120px;
            background: linear-gradient(135deg, #f5e6ea, #e6c7d0);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #d8a7b1;
            font-size: 3.5rem;
        }

        .card-content {
            padding: 20px;
        }

        .card-title {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: #d8a7b1;
        }

        .card-price {
            font-size: 1.2rem;
            font-weight: bold;
            color: #e6a4b4;
            margin-bottom: 10px;
        }

        .card-stock {
            display: inline-block;
            padding: 5px 10px;
            background-color: #f5e6ea;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .card-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .empty-state h2 {
            color: #d8a7b1;
            margin-bottom: 15px;
        }

        .notification {
            padding: 15px;
            background-color: #e6c7d0;
            color: #333;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Buket Shizaya</h1>
        </header>

        <?php
        // Tampilkan notifikasi jika ada
        if (isset($_GET['status'])) {
            $status = $_GET['status'];
            $message = '';
            
            if ($status == 'created') {
                $message = 'Buket berhasil ditambahkan!';
            } elseif ($status == 'updated') {
                $message = 'Buket berhasil diperbarui!';
            } elseif ($status == 'deleted') {
                $message = 'Buket berhasil dihapus!';
            }
            
            if ($message) {
                echo '<div class="notification">' . $message . '</div>';
            }
        }
        ?>

        <div style="text-align: center; margin-bottom: 20px;">
            <a href="create.php" class="btn">Tambah Buket Baru</a>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <div class="card-container">
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="card">
                        <div class="card-icon">
                            🌹
                        </div>
                        <div class="card-content">
                            <h3 class="card-title"><?php echo htmlspecialchars($row['nama']); ?></h3>
                            <p><?php echo htmlspecialchars($row['deskripsi']); ?></p>
                            <div class="card-price">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></div>
                            <div class="card-stock">Stok: <?php echo $row['stok']; ?></div>
                            <div class="card-actions">
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">Edit</a>
                                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus buket ini?')">Hapus</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h2>Belum ada buket</h2>
                <p>Mulai dengan menambahkan buket pertama Anda.</p>
                <a href="create.php" class="btn">Tambah Buket</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

<?php $conn->close(); ?>