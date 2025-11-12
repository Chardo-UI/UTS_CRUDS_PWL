<?php include('config.php'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Summary Per Tanggal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Summary Per Tanggal</h4>
        </div>

        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
                <form class="d-flex align-items-center" method="GET">
                    <input type="text" name="search" 
                           value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                           class="form-control me-2" style="width: 250px;"
                           placeholder="Cari tanggal ...">
                    <button type="submit" class="btn btn-success">Cari</button>
                    <?php if (isset($_GET['search']) && $_GET['search'] != ""): ?>
                        <a href="view_summary_per_city.php" class="btn btn-secondary ms-2">Reset</a>
                    <?php endif; ?>
                </form>
            </div>
            <a href="index.php" class="btn btn-primary">Back</a>
            <br><br>
            <?php

            $where = "";
            if (isset($_GET['search']) && $_GET['search'] != "") {
                $search = mysqli_real_escape_string($conn, $_GET['search']);
                $where = "WHERE tanggal LIKE '%$search%'";
            }

            $result = mysqli_query($conn, "SELECT * FROM vw_summary_pertanggal $where ORDER BY tanggal DESC");
            ?>

            <table class="table table-bordered table-striped">
                <thead class="table-dark text-center">
                    <tr>
                        <th width="50">No</th>
                        <th>Tanggal</th>
                        <th>Total Transaksi</th>
                        <th>Total Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['tanggal']); ?></td>
                            <td><?= htmlspecialchars($row['total_transaksi']); ?></td>
                            <td><?= htmlspecialchars($row['total_revenue']); ?></td>
                        </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center text-muted'>Tidak ada data ditemukan</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
