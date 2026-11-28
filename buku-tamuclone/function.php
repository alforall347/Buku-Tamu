<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once('koneksi.php');

function query($query)
{
    global $koneksi;
    $result = mysqli_query($koneksi, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

/* ========== BUKU TAMU ========== */

function uploadGambar()
{
    $namaFile  = $_FILES['gambar']['name'];
    $ukuran    = $_FILES['gambar']['size'];
    $error     = $_FILES['gambar']['error'];
    $tmpName   = $_FILES['gambar']['tmp_name'];

    // cek apakah ada gambar yang diupload
    if ($error === 4) {
        return '';
    }

    // cek apakah yang diupload adalah gambar
    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    if (!in_array($ekstensi, $ekstensiValid)) {
        echo "<script>alert('Yang anda upload bukan gambar!');</script>";
        return false;
    }

    // cek ukuran (maks 2MB)
    if ($ukuran > 2000000) {
        echo "<script>alert('Ukuran gambar terlalu besar!');</script>";
        return false;
    }

    // generate nama gambar baru
    $namaBaru = uniqid() . '.' . $ekstensi;
    move_uploaded_file($tmpName, 'assets/upload_gambar/' . $namaBaru);

    return $namaBaru;
}

function tambah_tamu($data)
{
    global $koneksi;

    $id_tamu     = mysqli_real_escape_string($koneksi, $data['id_tamu']);
    $tanggal     = date('Y-m-d');
    $nama_tamu   = mysqli_real_escape_string($koneksi, $data['nama_tamu']);
    $alamat      = mysqli_real_escape_string($koneksi, $data['alamat']);
    $no_hp       = mysqli_real_escape_string($koneksi, $data['no_hp']);
    $bertemu     = mysqli_real_escape_string($koneksi, $data['bertemu']);
    $kepentingan = mysqli_real_escape_string($koneksi, $data['kepentingan']);

    $gambar = uploadGambar();
    if ($gambar === false) {
        return false;
    }

    $sql = "INSERT INTO buku_tamu VALUES ('$id_tamu', '$tanggal', '$nama_tamu', '$alamat', '$no_hp', '$bertemu', '$kepentingan', '$gambar')";
    mysqli_query($koneksi, $sql);

    return mysqli_affected_rows($koneksi);
}

function ubah_tamu($data)
{
    global $koneksi;

    $id_tamu     = mysqli_real_escape_string($koneksi, $data['id_tamu']);
    $nama_tamu   = mysqli_real_escape_string($koneksi, $data['nama_tamu']);
    $alamat      = mysqli_real_escape_string($koneksi, $data['alamat']);
    $no_hp       = mysqli_real_escape_string($koneksi, $data['no_hp']);
    $bertemu     = mysqli_real_escape_string($koneksi, $data['bertemu']);
    $kepentingan = mysqli_real_escape_string($koneksi, $data['kepentingan']);
    $gambarLama  = $data['gambarLama'];

    // cek apakah user mengganti gambar
    $gambar = uploadGambar();
    if ($gambar === false) {
        return false;
    }
    if ($gambar === '') {
        $gambar = $gambarLama;
    }

    $sql = "UPDATE buku_tamu SET
                nama_tamu   = '$nama_tamu',
                alamat      = '$alamat',
                no_hp       = '$no_hp',
                bertemu     = '$bertemu',
                kepentingan = '$kepentingan',
                gambar      = '$gambar'
            WHERE id_tamu = '$id_tamu'";
    mysqli_query($koneksi, $sql);

    return mysqli_affected_rows($koneksi);
}

function hapus_tamu($id_tamu)
{
    global $koneksi;
    $id_tamu = mysqli_real_escape_string($koneksi, $id_tamu);
    mysqli_query($koneksi, "DELETE FROM buku_tamu WHERE id_tamu = '$id_tamu'");
    return mysqli_affected_rows($koneksi);
}

/* ========== USER ========== */

function tambah_user($data)
{
    global $koneksi;

    $id_user  = mysqli_real_escape_string($koneksi, $data['id_user']);
    $username = mysqli_real_escape_string($koneksi, $data['username']);
    $password = password_hash($data['password'], PASSWORD_DEFAULT);
    $role     = mysqli_real_escape_string($koneksi, $data['role']);

    mysqli_query($koneksi, "INSERT INTO users VALUES ('$id_user', '$username', '$password', '$role')");

    return mysqli_affected_rows($koneksi);
}

function ubah_user($data)
{
    global $koneksi;

    $id_user  = mysqli_real_escape_string($koneksi, $data['id_user']);
    $username = mysqli_real_escape_string($koneksi, $data['username']);
    $role     = mysqli_real_escape_string($koneksi, $data['role']);

    mysqli_query($koneksi, "UPDATE users SET username = '$username', role = '$role' WHERE id_user = '$id_user'");

    return mysqli_affected_rows($koneksi);
}

function hapus_user($id_user)
{
    global $koneksi;
    $id_user = mysqli_real_escape_string($koneksi, $id_user);
    mysqli_query($koneksi, "DELETE FROM users WHERE id_user = '$id_user'");
    return mysqli_affected_rows($koneksi);
}

function ganti_password($data)
{
    global $koneksi;

    $id_user  = mysqli_real_escape_string($koneksi, $data['id_user']);
    $password = password_hash($data['password_baru'], PASSWORD_DEFAULT);

    mysqli_query($koneksi, "UPDATE users SET password = '$password' WHERE id_user = '$id_user'");

    return mysqli_affected_rows($koneksi);
}
