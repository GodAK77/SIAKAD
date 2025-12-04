<?php
$id=$_GET('id');

require_once "../config.php";
$sql='delete from mhs to where id=$id';
$result=$db->query($sql);

if($result){
    echo "<script>windows.location,href='index.php?p=mahasiswa;</script>";
}else {
    echo "<script>alert('Data Gagal Dihapus');
    windows.location.href='index.php?p=mahasiswa';</script>";
}
?>