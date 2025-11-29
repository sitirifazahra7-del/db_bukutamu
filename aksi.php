<?php
    // include | require | include_once | require_once
    require 'koneksi.php';

    // blok kode untuk submit
    if(isset($_POST['submit'])){
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        $komentar = $_POST['komentar'];
        
        $sql = "INSERT INTO tamuu(nama, email, komentar) 
                    VALUES ('$nama', '$email', '$komentar')"; 
        $query = $koneksi->query($sql);     // eksekusi query

        // komentar untuk output apakah user berhasil simpan atau tidak
        if ($query){
           // echo "Berhasil Menyimpan Data"; 
           header("Location: index.php");
           exit;
        }else{
            echo "Gagal Menyimpan Data";
        }
    }

    // blok kode untuk update/edit
    if(isset($_POST['update'])){
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        $komentar = $_POST['komentar'];
        $id = $_POST['id'];

        $sql = "UPDATE tamuu SET nama='$nama', email='$email', komentar='$komentar' WHERE
        id='$id'"; 
        $query = $koneksi->query($sql);     // eksekusi query

        if ($query){
           // echo "Berhasil Menyimpan Data"; 
           header("Location: index.php?p=buku-tamu");
           exit;
        }else{
            echo "Gagal Mengubah Data";
        }

    }

   // blok kode untuk hapus
    if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
        $id = $_GET['id'];
        $query = $koneksi->query("DELETE FROM tamuu WHERE id='$id'");

        if ($query){
            header("Location: index.php");
            exit;
        } else {
            echo "Gagal Menghapus Data";
        }
    }


?>