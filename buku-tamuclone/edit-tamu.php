<?php
include_once('function.php');
include_once('templates/header.php');

// pengecekan id_tamu yang dikirim melalui URL
if (!isset($_GET['id_tamu'])) {
    echo "<script>document.location.href='buku-tamu.php';</script>";
    exit;
}
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Ubah Data Tamu</h1>

    <?php
    // pengecekan tombol simpan ditekan
    if (isset($_POST['simpan'])) {
        if (ubah_tamu($_POST) > 0) {
            echo "<div class='alert alert-success' role='alert'>Data berhasil diubah!</div>";
        } else {
            echo "<div class='alert alert-danger' role='alert'>Data gagal diubah!</div>";
        }
    }

    $id_tamu = mysqli_real_escape_string($koneksi, $_GET['id_tamu']);
    $tamu = query("SELECT * FROM buku_tamu WHERE id_tamu = '$id_tamu'")[0];
    ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Tamu</h6>
        </div>
        <div class="card-body">
            <form action="" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id_tamu" value="<?= $tamu['id_tamu']; ?>">
                <input type="hidden" name="gambarLama" value="<?= $tamu['gambar']; ?>">

                <div class="form-group row">
                    <label for="nama_tamu" class="col-sm-3 col-form-label">Nama Tamu</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="nama_tamu" name="nama_tamu"
                            value="<?= htmlspecialchars($tamu['nama_tamu']); ?>" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="alamat" class="col-sm-3 col-form-label">Alamat</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" id="alamat" name="alamat" rows="3"
                            required><?= htmlspecialchars($tamu['alamat']); ?></textarea>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="no_hp" class="col-sm-3 col-form-label">No. Telepon</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="no_hp" name="no_hp" maxlength="13"
                            value="<?= htmlspecialchars($tamu['no_hp']); ?>" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="bertemu" class="col-sm-3 col-form-label">Bertemu dg.</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="bertemu" name="bertemu"
                            value="<?= htmlspecialchars($tamu['bertemu']); ?>" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="kepentingan" class="col-sm-3 col-form-label">Kepentingan</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="kepentingan" name="kepentingan"
                            value="<?= htmlspecialchars($tamu['kepentingan']); ?>" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="gambar" class="col-sm-3 col-form-label">Gambar</label>
                    <div class="col-sm-9">
                        <input type="file" class="form-control-file" id="gambar" name="gambar">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 text-right">
                        <a href="buku-tamu.php" class="btn btn-danger"><i class="fas fa-chevron-left"></i> Kembali</a>
                        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<?php
include_once('templates/footer.php');
?>
