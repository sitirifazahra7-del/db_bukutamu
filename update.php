<?php
require 'koneksi.php';

if (isset($_POST['update'])) {
    $id       = $_POST['id'];
    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $komentar = $_POST['komentar'];

    $sql = "UPDATE tamuu 
            SET nama='$nama', email='$email', komentar='$komentar'
            WHERE id='$id'";

    if ($koneksi->query($sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal update data!";
    }
} else {
    echo "Akses tidak sah!";
}
?>
