
<?php

include "koneksi.php";

// Memeriksa apakah tombol daftar sudah diklik
if (isset($_POST['daftar'])) {

    // Mengambil data dari formulir
    $nama = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $jk = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $sekolah = trim($_POST['sekolah_asal']);

    // Memeriksa data kosong
    if (
        empty($nama) ||
        empty($alamat) ||
        empty($jk) ||
        empty($agama) ||
        empty($sekolah)
    ) {
        die("Semua data wajib diisi!");
    }

    // Menggunakan prepared statement
    $sql = "INSERT INTO calon_siswa
            (nama, alamat, jenis_kelamin, agama, sekolah_asal)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($db, $sql);

    if (!$stmt) {
        die("Gagal menyiapkan query: " . mysqli_error($db));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $nama,
        $alamat,
        $jk,
        $agama,
        $sekolah
    );

    // Menjalankan query
    if (mysqli_stmt_execute($stmt)) {

        echo "Pendaftaran berhasil!";

    } else {

        echo "Pendaftaran gagal: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);

} else {

    die("Akses dilarang!");
}

?>
