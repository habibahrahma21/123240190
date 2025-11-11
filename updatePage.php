<?php
require "koneksi.php";

if (!isset($_GET['id'])) {
  header("Location: index.php");
  exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM pendaftar WHERE id = $id";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Update Data</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
    crossorigin="anonymous" />
</head>

<body>
  <!--navbar-->
  <nav class="navbar bg-body-secondary">
    <div class="container-fluid">
      <a class="navbar-brand fw-semibold ms-4 p-1" href="#">Kabar Kampus</a>
      <a href="index.php"><button type="button" class="btn btn-danger" id="registrasi">
          Kembali
        </button></a>
    </div>
  </nav>

  <!--form-->
  <div class="d-flex justify-content-center mt-5">
    <form class="bg-light p-5" action="update.php" method="POST">
      <h2 style="text-align: center">Update Data</h2>
      <hr />

      <!-- ID hidden -->
      <input type="hidden" name="id" value="<?= $data['ID'] ?>">

      <!--nama dan email-->
      <div class="d-flex gap-2">
        <div class="mb-3 w-50">
          <label class="form-label">Nama Lengkap</label>
          <input
            type="text"
            class="form-control"
            placeholder="Masukkan Nama Anda"
            name="nama"
            value="<?= $data['Nama'] ?>"
            required />
        </div>

        <div class="mb-3 w-50">
          <label class="form-label">Email address</label>
          <input
            type="email"
            class="form-control"
            placeholder="contoh@email.com"
            name="email"
            value="<?= $data['Email'] ?>"
            required />
        </div>
      </div>

      <!--no hp dan password-->
      <div class="d-flex gap-2">
        <div class="mb-3 w-50">
          <label class="form-label">Nomor Telepon</label>
          <input type="number" class="form-control" name="no_hp"
            value="<?= $data['no_hp'] ?>" required />
        </div>
        <div class="mb-3 w-50">
          <label class="form-label">Password Akun</label>
          <input type="password" class="form-control" name="password"
            value="<?= $data['password'] ?>" required />
        </div>
      </div>

      <!--jurusan-->
      <label class="form-label">Jurusan</label>
      <select class="form-select" name="jurusan" required>
        <option disabled>Pilih Jurusan...</option>
        <option value="Informatika" <?= $data['jurusan'] == "Informatika" ? "selected" : "" ?>>Informatika</option>
        <option value="Sistem Informasi" <?= $data['jurusan'] == "Sistem Informasi" ? "selected" : "" ?>>Sistem Informasi</option>
        <option value="Teknik Industri" <?= $data['jurusan'] == "Teknik Industri" ? "selected" : "" ?>>Teknik Industri</option>
        <option value="Teknik Kimia" <?= $data['jurusan'] == "Teknik Kimia" ? "selected" : "" ?>>Teknik Kimia</option>
      </select>

      <!--minat-->
      <label class="mt-3">Minat Topik (bisa lebih dari satu)</label>
      <?php
      $minat = [];
      if (!empty($data['minat_topik'])) {
        // hilangkan titik di akhir jika ada
        $data['minat_topik'] = rtrim($data['minat_topik'], '.');
        $minat = explode(", ", $data['minat_topik']);
      }
      ?>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" value="Event Kampus"
          name="minat[]" <?= in_array("Event Kampus", $minat) ? 'checked' : '' ?> />
        <label class="form-check-label">Event Kampus</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" value="Teknologi"
          name="minat[]" <?= in_array("Teknologi", $minat) ? 'checked' : '' ?> />
        <label class="form-check-label">Teknologi</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" value="Politik"
          name="minat[]" <?= in_array("Politik", $minat) ? 'checked' : '' ?> />
        <label class="form-check-label">Politik</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" value="Musik"
          name="minat[]" <?= in_array("Musik", $minat) ? 'checked' : '' ?> />
        <label class="form-check-label">Musik</label>
      </div>

      <!--gender-->
      <label class="mt-3">Gender</label>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="radioDefault" value="Laki-laki"
          <?= $data['gender'] == 'Laki-laki' ? 'checked' : '' ?> />
        <label class="form-check-label">Laki-laki</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="radioDefault" value="Perempuan"
          <?= $data['gender'] == 'Perempuan' ? 'checked' : '' ?> />
        <label class="form-check-label">Perempuan</label>
      </div>

      <!--alasan-->
      <label class="mt-3">Alasan Bergabung</label>
      <div class="form-floating">
        <textarea
          class="form-control"
          placeholder="Tuliskan alasan kamu..."
          name="alasan"
          style="height: 100px"><?= $data['alasan'] ?></textarea>
      </div>

      <!--button-->
      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary mt-2 w-75">Update Data</button>
        <button type="reset" class="btn btn-danger mt-2 w-25">Reset</button>
      </div>
    </form>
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