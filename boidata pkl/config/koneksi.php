<?php

// $db = mysqli_connect('localhost','root','','db_kasir');
// if (!$db) {
// echo "Gagal Terhubung";
// } else {
// echo "Selamat Anda Berhasil Terhubung";
// }

    $db  = mysqli_connect('localhost','root','','db_biodata');

    if (!$db) {
        die("Connection failed: " . mysqli_connect_error());
    }
?>