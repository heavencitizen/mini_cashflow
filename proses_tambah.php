<?php
include 'koneksi.php';

$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : '';
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : '';

$filter = "";
if ($bulan != '' && $tahun != '') {
    $filter = "WHERE MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun'";
} elseif ($tahun != '') {
    $filter = "WHERE YEAR(tanggal) = '$tahun'";
}

$q_masuk = mysqli_query($koneksi, "SELECT SUM(nominal) AS total FROM transaksi " . ($filter ? "$filter AND jenis='masuk'" : "WHERE jenis='masuk'"));
$d_masuk = mysqli_fetch_assoc($q_masuk);
$tot_masuk = $d_masuk['total'] ? $d_masuk['total'] : 0;

$q_keluar = mysqli_query($koneksi, "SELECT SUM(nominal) AS total FROM transaksi " . ($filter ? "$filter AND jenis='keluar'" : "WHERE jenis='keluar'"));
$d_keluar = mysqli_fetch_assoc($q_keluar);
$tot_keluar = $d_keluar['total'] ? $d_keluar['total'] : 0;

$saldo = $tot_masuk - $tot_keluar;

$sql = "SELECT * FROM transaksi $filter ORDER BY tanggal DESC";
$query = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Mini Cashflow</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            width: 850px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border: 1px solid #ddd;
        }
        h2 {
            margin-top: 0;
            text-align: center;
        }
        .summary-box {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .card {
            flex: 1;
            padding: 15px;
            text-align: center;
            color: #fff;
            font-weight: bold;
        }
        .card p {
            margin: 5px 0 0 0;
            font-size: 18px;
        }
        .bg-green { background: #28a745; }
        .bg-red { background: #dc3545; }
        .bg-blue { background: #007bff; }

        fieldset {
            border: 1px solid #ccc;
            padding: 12px;
            margin-bottom: 15px;
        }
        legend {
            font-weight: bold;
            padding: 0 5px;
        }
        .form-row {
            margin-bottom: 8px;
        }
        .form-row label {
            display: inline-block;
            width: 120px;
        }
        input, select {
            padding: 5px;
        }
        .btn {
            padding: 5px 12px;
            cursor: pointer;
        }
        .btn-green {
            background: #28a745;
            color: #fff;
            border: 1px solid #218838;
        }
        .btn-blue {
            background: #007bff;
            color: #fff;
            border: 1px solid #0069d9;
        }
        .btn-del {
            background: #dc3545;
            color: #fff;
            text-decoration: none;
            padding: 3px 6px;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table th, table td {
            border: 1px solid #ccc;
            padding: 7px;
            font-size: 13px;
        }
        table th {
            background: #eee;
        }
        .row-masuk {
            background: #d4edda;
        }
        .row-keluar {
            background: #f8d7da;
        }
        .alert {
            padding: 8px;
            margin-bottom: 10px;
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Aplikasi Mini Cashflow</h2>

    <?php if (isset($_GET['status'])): ?>
        <div class="alert">
            <?php
            if ($_GET['status'] == 'sukses') echo "Transaksi berhasil disimpan.";
            if ($_GET['status'] == 'terhapus') echo "Transaksi berhasil dihapus.";
            if ($_GET['status'] == 'kosong') echo "Harap isi semua kolom!";
            if ($_GET['status'] == 'invalid') echo "Nominal harus angka yang valid!";
            ?>
        </div>
    <?php endif; ?>

    <div class="summary-box">
        <div class="card bg-green">
            Total Masuk
            <p>Rp <?= number_format($tot_masuk, 0, ',', '.'); ?></p>
        </div>
        <div class="card bg-red">
            Total Keluar
            <p>Rp <?= number_format($tot_keluar, 0, ',', '.'); ?></p>
        </div>
        <div class="card bg-blue">
            Saldo Kas
            <p>Rp <?= number_format($saldo, 0, ',', '.'); ?></p>
        </div>
    </div>

    <fieldset>
        <legend>Input Transaksi</legend>
        <form action="proses_tambah.php" method="POST">
            <div class="form-row">
                <label>Nama Transaksi</label>
                <input type="text" name="nama_transaksi" style="width: 250px;" required>
            </div>
            <div class="form-row">
                <label>Jenis Transaksi</label>
                <select name="jenis" style="width: 150px;" required>
                    <option value="masuk">Pemasukan</option>
                    <option value="keluar">Pengeluaran</option>
                </select>
            </div>
            <div class="form-row">
                <label>Nominal (Rp)</label>
                <input type="number" name="nominal" style="width: 150px;" required>
            </div>
            <div class="form-row">
                <label>Tanggal</label>
                <input type="date" name="tanggal" value="<?= date('Y-m-d'); ?>" required>
            </div>
            <div class="form-row">
                <label></label>
                <button type="submit" name="simpan" class="btn btn-green">Simpan</button>
            </div>
        </form>
    </fieldset>

    <fieldset>
        <legend>Filter Transaksi</legend>
        <form method="GET" action="index.php">
            Bulan: 
            <select name="bulan">
                <option value="">-- Semua --</option>
                <option value="01" <?= ($bulan == '01') ? 'selected' : ''; ?>>Januari</option>
                <option value="02" <?= ($bulan == '02') ? 'selected' : ''; ?>>Februari</option>
                <option value="03" <?= ($bulan == '03') ? 'selected' : ''; ?>>Maret</option>
                <option value="04" <?= ($bulan == '04') ? 'selected' : ''; ?>>April</option>
                <option value="05" <?= ($bulan == '05') ? 'selected' : ''; ?>>Mei</option>
                <option value="06" <?= ($bulan == '06') ? 'selected' : ''; ?>>Juni</option>
                <option value="07" <?= ($bulan == '07') ? 'selected' : ''; ?>>Juli</option>
                <option value="08" <?= ($bulan == '08') ? 'selected' : ''; ?>>Agustus</option>
                <option value="09" <?= ($bulan == '09') ? 'selected' : ''; ?>>September</option>
                <option value="10" <?= ($bulan == '10') ? 'selected' : ''; ?>>Oktober</option>
                <option value="11" <?= ($bulan == '11') ? 'selected' : ''; ?>>November</option>
                <option value="12" <?= ($bulan == '12') ? 'selected' : ''; ?>>Desember</option>
            </select>

            Tahun: 
            <select name="tahun">
                <option value="">-- Semua --</option>
                <?php
                for ($thn = 2023; $thn <= 2026; $thn++) {
                    $sel = ($tahun == $thn) ? 'selected' : '';
                    echo "<option value='$thn' $sel>$thn</option>";
                }
                ?>
            </select>

            <button type="submit" class="btn btn-blue">Filter</button>
            <a href="index.php"><button type="button" class="btn">Reset</button></a>
        </form>
    </fieldset>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th width="90">Tanggal</th>
                <th>Nama Transaksi</th>
                <th width="70">Jenis</th>
                <th width="120">Nominal</th>
                <th width="50">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($query) > 0): ?>
                <?php 
                $no = 1; 
                while ($row = mysqli_fetch_assoc($query)): 
                    $warna = ($row['jenis'] == 'masuk') ? 'row-masuk' : 'row-keluar';
                ?>
                    <tr class="<?= $warna; ?>">
                        <td align="center"><?= $no++; ?></td>
                        <td><?= date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                        <td><?= htmlspecialchars($row['nama_transaksi']); ?></td>
                        <td align="center"><?= ucfirst($row['jenis']); ?></td>
                        <td>Rp <?= number_format($row['nominal'], 0, ',', '.'); ?></td>
                        <td align="center">
                            <a href="hapus.php?id=<?= $row['id']; ?>" class="btn-del" onclick="return confirm('Hapus data transaksi ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" align="center">Belum ada transaksi tercatat.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>