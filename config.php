<?php
$db = new mysqli("localhost" ,"root","","siakaddb");
if($db) {
    //echo"Koneksi berhasil!";
}else{
    echo "Koneksi Gagal";
}
?>