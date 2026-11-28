<?php
include_once('function.php');

// data laporan berdasarkan periode (pengecekan di atas html)
$tamu = [];
$tanggal_awal  = '';
$tanggal_akhir = '';
if (isset($_POST['tampilkan'])) {
    $tanggal_awal  = mysqli_real_escape_string($koneksi, $_POST['tanggal_awal']);
    $tanggal_akhir = mysqli_real_escape_string($koneksi, $_POST['tanggal_akhir']);
    $tamu = query("SELECT * FROM buku_tamu WHERE tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir' ORDER BY tanggal ASC, id_tamu ASC");
}

include_once('templates/header.php');
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Laporan Tamu</h1>

    <div class="row justify-content-center">
        <div class="col-xl-8 col-md-10 mb-4">
            <div class="card border-left-primary shadow py-2">
                <div class="card-body py-1">
                    <form action="" method="post" class="form-inline">
                        <span class="font-weight-bold text-primary text-uppercase mr-2">Periode</span>
                        <input type="date" name="tanggal_awal" class="form-control form-control-sm"
                            value="<?= $tanggal_awal; ?>" required>
                        <span class="font-weight-bold text-primary mx-2">s.d</span>
                        <input type="date" name="tanggal_akhir" class="form-control form-control-sm"
                            value="<?= $tanggal_akhir; ?>" required>
                        <button type="submit" name="tampilkan" class="btn btn-primary btn-sm ml-2">Tampilkan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Tabel Histori Tamu</h6>
            <form action="export-laporan.php" method="post" class="m-0">
                <input type="hidden" name="tanggal_awal" value="<?= $tanggal_awal; ?>">
                <input type="hidden" name="tanggal_akhir" value="<?= $tanggal_akhir; ?>">
                <button type="submit" name="export" class="btn btn-success btn-sm" <?= empty($tamu) ? 'disabled' : ''; ?>>
                    <i class="fas fa-file-excel"></i> Export Excel
                </button>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Tamu</th>
                            <th>Alamat</th>
                            <th>No. Telp/HP</th>
                            <th>Bertemu Dengan</th>
                            <th>Kepentingan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($tamu as $row) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['tanggal']); ?></td>
                            <td><?= htmlspecialchars($row['nama_tamu']); ?></td>
                            <td><?= htmlspecialchars($row['alamat']); ?></td>
                            <td><?= htmlspecialchars($row['no_hp']); ?></td>
                            <td><?= htmlspecialchars($row['bertemu']); ?></td>
                            <td><?= htmlspecialchars($row['kepentingan']); ?></td>
                            <td>
                                <a href="edit-tamu.php?id_tamu=<?= $row['id_tamu']; ?>" class="btn btn-success btn-sm">Ubah</a>
                                <a href="hapus-tamu.php?id_tamu=<?= $row['id_tamu']; ?>" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Apakah anda yakin menghapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<?php
include_once('templates/footer.php');
?>
