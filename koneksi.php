<?php

$koneksi = mysqli_connect('localhost','root','','db_jir');
if (!$koneksi) {
    // menutup dan menampilkan erorr
    die("koneksi gagal: ") . mysqli_connect_errno();
}
?>