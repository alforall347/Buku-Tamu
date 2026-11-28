<?php
include_once('function.php');
include_once('templates/header.php');

// pengecekan id_user yang dikirim melalui URL
if (!isset($_GET['id_user'])) {
    echo "<script>document.location.href='user.php';</script>";
    exit;
}
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Ubah Data User</h1>

    <?php
    // pengecekan tombol simpan ditekan
    if (isset($_POST['simpan'])) {
        if (ubah_user($_POST) > 0) {
            echo "<div class='alert alert-success' role='alert'>Data berhasil diubah!</div>";
        } else {
            echo "<div class='alert alert-danger' role='alert'>Data gagal diubah!</div>";
        }
    }

    $id_user = mysqli_real_escape_string($koneksi, $_GET['id_user']);
    $user = query("SELECT * FROM users WHERE id_user = '$id_user'")[0];
    ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data User</h6>
        </div>
        <div class="card-body">
            <form action="" method="post">
                <input type="hidden" name="id_user" value="<?= $user['id_user']; ?>">

                <div class="form-group row">
                    <label for="username" class="col-sm-3 col-form-label">Username</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="username" name="username"
                            value="<?= htmlspecialchars($user['username']); ?>" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="role" class="col-sm-3 col-form-label">User Role</label>
                    <div class="col-sm-9">
                        <select class="form-control" id="role" name="role" required>
                            <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                            <option value="operator" <?= $user['role'] == 'operator' ? 'selected' : ''; ?>>Operator</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 text-right">
                        <a href="user.php" class="btn btn-danger"><i class="fas fa-chevron-left"></i> Kembali</a>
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
