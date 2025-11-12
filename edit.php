<?php
include('config.php');
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM data_penjualan WHERE id=$id"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">Edit Data Penjualan</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Alamat</label>
                    <input type="text" name="alamat" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Barang</label>
                    <select name="barang" class="form-control" required>
                        <option value="">-- Pilih Barang --</option>
                        <option value="Beras (Karung 25 kg)">Beras (Karung 25 kg)</option>
                        <option value="Beras (Karung 50 kg)">Beras (Karung 50 kg)</option>
                        <option value="Minyak Goreng (Karton isi 12 botol 1L)">Minyak Goreng (Karton isi 12 botol 1L)</option>
                        <option value="Minyak Goreng (Karton isi 24 botol 1L)">Minyak Goreng (Karton isi 24 botol 1L)</option>
                        <option value="Gula Pasir (Karung 25 kg)">Gula Pasir (Karung 25 kg)</option>
                        <option value="Gula Pasir (Karung 50 kg)">Gula Pasir (Karung 50 kg)</option>
                        <option value="Tepung Terigu (Karung 25 kg)">Tepung Terigu (Karung 25 kg)</option>
                        <option value="Garam (Karton isi 24 bungkus 1kg)">Garam (Karton isi 24 bungkus 1kg)</option>
                        <option value="Telur (Tray isi 30 butir)">Telur (Tray isi 30 butir)</option>
                        <option value="Bawang Merah (Karung 5 kg)">Bawang Merah (Karung 5 kg)</option>
                        <option value="Bawang Putih (Karung 5 kg)">Bawang Putih (Karung 5 kg)</option>
                        <option value="Bawang Bombay (Karung 10 kg)">Bawang Bombay (Karung 10 kg)</option>
                        <option value="Cabai Merah (Karton 5 kg)">Cabai Merah (Karton 5 kg)</option>
                        <option value="Kecap Manis (Karton isi 12 botol)">Kecap Manis (Karton isi 12 botol)</option>
                        <option value="Saus Sambal (Karton isi 24 botol)">Saus Sambal (Karton isi 24 botol)</option>
                        <option value="Bumbu Instant Rendang (Karton isi 40 bungkus)">Bumbu Instant Rendang (Karton isi 40 bungkus)</option>
                        <option value="Mie Instan (Karton isi 40 bungkus)">Mie Instan (Karton isi 40 bungkus)</option>
                        <option value="Susu Kental Manis (Karton isi 48 kaleng)">Susu Kental Manis (Karton isi 48 kaleng)</option>
                        <option value="Sarden Kaleng (Karton isi 48 kaleng)">Sarden Kaleng (Karton isi 48 kaleng)</option>
                        <option value="Kornet Kaleng (Karton isi 24 kaleng)">Kornet Kaleng (Karton isi 24 kaleng)</option>
                        <option value="Susu UHT (Karton isi 24 kotak 1L)">Susu UHT (Karton isi 24 kotak 1L)</option>
                        <option value="Kopi Sachet (Karton isi 50 sachet)">Kopi Sachet (Karton isi 50 sachet)</option>
                        <option value="Teh Celup (Karton isi 100 bag)">Teh Celup (Karton isi 100 bag)</option>
                        <option value="Sirup (Karton isi 12 botol)">Sirup (Karton isi 12 botol)</option>
                        <option value="Air Mineral (Karton isi 24 botol 1.5L)">Air Mineral (Karton isi 24 botol 1.5L)</option>
                        <option value="Mentega (Karton isi 40 kotak)">Mentega (Karton isi 40 kotak)</option>
                        <option value="Keju Olahan (Karton isi 48 kotak)">Keju Olahan (Karton isi 48 kotak)</option>
                        <option value="Sabun Cuci Piring (Karton isi 12 botol)">Sabun Cuci Piring (Karton isi 12 botol)</option>
                        <option value="Sabun Mandi (Karton isi 72 batang)">Sabun Mandi (Karton isi 72 batang)</option>
                        <option value="Pasta Gigi (Karton isi 48 tube)">Pasta Gigi (Karton isi 48 tube)</option>
                        <option value="Shampoo (Karton isi 24 sachet)">Shampoo (Karton isi 24 sachet)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Revenue</label>
                    <input type="text" name="revenue" class="form-control" required>
                </div>
                <button type="submit" name="update" class="btn btn-primary">Update</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>

            <?php
            if (isset($_POST['update'])) {
                $nama = $_POST['nama'];
                $alamat = $_POST['alamat'];
                $barang = $_POST['barang'];
                $revenue = $_POST['revenue'];

                $update = "UPDATE data_penjualan SET nama='$nama', alamat='$alamat', barang='$barang', revenue='$revenue' WHERE id=$id";
                mysqli_query($conn, $update);

                echo "<script>alert('Data berhasil diperbarui');window.location='index.php';</script>";
            }
            ?>
        </div>
    </div>
</div>

</body>
</html>
