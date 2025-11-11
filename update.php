<?php
require "koneksi.php";

$id        = $_POST['id'];
$nama      = $_POST['nama'];
$email     = $_POST['email'];
$no_hp     = $_POST['no_hp'];
$password  = $_POST['password'];
$jurusan   = $_POST['jurusan'];
$alasan    = $_POST['alasan'];

if (!empty($_POST['minat'])) {
    $minat = implode(", ", $_POST['minat']) . ".";
} else {
    $minat = "";
}
$gender = $_POST['radioDefault'] ?? "";

$query = "UPDATE pendaftar 
              SET 
                nama = '$nama', 
                email = '$email', 
                no_hp = '$no_hp', 
                password = '$password', 
                jurusan = '$jurusan', 
                minat_topik = '$minat', 
                gender = '$gender', 
                alasan = '$alasan'
              WHERE id = $id";

$result = mysqli_query($koneksi, $query);
if ($result) {
    header("location:index.php");
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
}