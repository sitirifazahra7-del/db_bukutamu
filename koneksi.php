<?php
    // variabel untuk terkoneksi ke database
    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "db_bukutamu";
    

    $koneksi = new mysqli($host, $user, $password, $db);

    if($koneksi->connect_error){
        echo "Koneksi gagal!";
    }
?>