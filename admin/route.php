<?php 

$p=$_GET['p'];

switch($p){
    case 'hapus-mhs': require_once "hapus-mahasiswa.php"; break;
    case 'edit-mhs': require_once "edit-mahasiswa.php"; break;
    case 'detail-mhs': require_once "detail-mahasiswa.php"; break;
    case 'add-mhs': require_once "tambah-mahasiswa.php"; break;
    case 'mahasiswa': require_once "mahasiswa.php"; break;
    case 'add-dosen': require_once "tambah-dosen.php"; break;
    case 'add-pegawai': require_once "tambah-pegawai.php"; break;
    case 'edit-dosen': require_once "edit-dosen.php"; break;
    case 'detail-dosen': require_once "detail-dosen.php"; break;
    case 'edit-pegawai': require_once "edit-pegawai.php"; break;
    case 'detail-pegawai': require_once "detail-pegawai.php"; break;

    case 'dosen': require_once "dosen.php"; break;
    case 'pegawai': require_once "pegawai.php";  break;
    case 'gantipwd': require_once "gantipassword.php"; break;

    default:
        require_once 'dasboard.php';
        break;
}
?>