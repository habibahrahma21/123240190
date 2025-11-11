<?php
// TODO : 
// 1. require koneksi.php
require "koneksi.php";

// 2. Tangkap Id data
$id = $_GET['id'];

// 3. Query Read by Id
$query = "SELECT * FROM pendaftar WHERE id = $id"; //$id int jadi gak perlu petik
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Pendaftar</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
    crossorigin="anonymous" />
</head>

<body>
  <nav class="navbar bg-body-secondary">
    <div class="container-fluid">
      <a class="navbar-brand fw-semibold ms-4 p-1" href="#">Kabar Kampus</a>
      <a href="index.php"><button type="button" class="btn btn-success" id="registrasi">
          Form Registrasi
        </button></a>
    </div>
  </nav>
  <div class="card bg-light w-75 mx-auto mt-4">
    <div class="card-body">
      <p><strong>ID:</strong> <?= $data['ID'] ?></p>
      <p><strong>Nama:</strong> <?= $data['Nama'] ?></p>
      <p><strong>Email:</strong> <?= $data['Email'] ?></p>
      <p><strong>Nomor Telepon:</strong> <?= $data['no_hp'] ?></p>
      <p><strong>Password:</strong> <?= $data['password'] ?></p>
      <p><strong>Jurusan:</strong> <?= $data['jurusan'] ?></p>
      <p><strong>Minat Topik:</strong><?= $data['minat_topik'] ?? '-' ?></p>
      <p><strong>Gender:</strong> <?= $data['gender'] ?></p>
      <p><strong>Alasan:</strong> <?= $data['alasan'] ?></p>
      <a href="index.php" class="btn btn-dark">Kembali ke Dashboard</a>
    </div>
  </div>

  </div>
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>
  <script
    src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
    crossorigin="anonymous"></script>
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
    integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y"
    crossorigin="anonymous"></script>
</body>

</html>