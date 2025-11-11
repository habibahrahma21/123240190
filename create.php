<?php 

require "koneksi.php";

$nama = $_POST['Nama'];
$email = $_POST['Email'];
$no_hp = $_POST['no_hp'];
$pw = $_POST['password'];
switch ($_POST["jurusan"]) {
    case 'Informatika':
        $jurusan = "Informatika";
        break;
    case 'Sistem Informasi':
        $jurusan = "Sistem informasi";
        break;
    case 'Teknik Industri':
        $jurusan = "Teknik Industri";
        break;
    case 'Teknik Kimia':
        $jurusan = "Teknik Kimia";
        break;
    default:
        break;
}
switch ($_POST["radioDefault"]) {
  case 'Laki-laki':
    $gender = "Laki-laki";
    break;
  case 'Perempuan':
    $gender = "Perempuan";
    break;
  default:
    break;
}
$alasan = $_POST['alasan'];
$minat=[];
if (!empty($_POST["minat"])) {
    $minat = implode(", ", $_POST['minat']).".";
} else {
    $minat = "-";
}
$create_at = date('Y-m-d H:i:s');

$query = "INSERT INTO pendaftar (Nama, Email, no_hp, password, jurusan, minat_topik, gender, alasan, create_at) VALUES ('$nama','$email','$no_hp','$pw','$jurusan','$minat','$gender','$alasan','$create_at')";
if (mysqli_query($koneksi, $query)) {
    header("location:index.php");
} else {
    echo "error".mysqli_error($koneksi);
}
?>