<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Form Registrasi</title>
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
    <form action="create.php" class="bg-light p-5" method="POST">
      <h2 style="text-align: center">Formulir Pendaftaran Akun</h2>
      <hr />
      <!--nama-->
      <div class="d-flex gap-2">
        <div class="mb-3 w-50">
          <label for="exampleInputEmail1" class="form-label">Nama Lengkap</label>
          <input
            type="username"
            class="form-control"
            placeholder="Masukkan Nama Anda"
            name="nama" />
        </div>
        <!--email-->
        <div class="mb-3 w-50">
          <label for="exampleInputEmail1" class="form-label">Email address</label>
          <input
            type="email"
            class="form-control"
            placeholder="contoh@email.com"
            id="email"
            name="email" />
        </div>
      </div>
      <div class="d-flex gap-2">
        <!--no telepon-->
        <div class="mb-3 w-50">
          <label for="exampleInputPassword1" class="form-label">Nomor Telepon</label>
          <input type="number" class="form-control" name="no_hp" />
        </div>
        <!--password-->
        <div class="mb-3 w-50">
          <label for="exampleInputPassword1" class="form-label">Password Akun</label>
          <input type="password" class="form-control" id="password" name="password" />
        </div>
      </div>
      <!--jurusan-->
      <label for="" class="form-label">Jurusan</label>
      <select class="form-select" aria-label="Default select example" name="jurusan">
        <option selected>Pilih Jurusan...</option>
        <option value="Informatika">Informatika</option>
        <option value="Sistem Informasi">Sistem Informasi</option>
        <option value="Teknik Industri">Teknik Industri</option>
        <option value="Teknik Kimia">Teknik Kimia</option>
      </select>

      <!--minat-->
      <label for="" class="mt-3">Minat Topik (bisa lebih dari satu)</label>
      <?php
      $minat = [];
      if (!empty($data['minat'])) {
        $minat = explode(", ", $data['minat']);
      }
      ?>
      <div class="form-check">
        <input
          class="form-check-input"
          type="checkbox"
          value="Event Kampus"
          id="checkDefault"
          name="minat[]" />
        <label class="form-check-label" for="checkDefault">
          Event Kampus
        </label>
      </div>
      <div class="form-check">
        <input
          class="form-check-input"
          type="checkbox"
          value="Teknologi"
          id="checkChecked"
          name="minat[]" />
        <label class="form-check-label" for="checkChecked"> Teknologi </label>
      </div>
      <div class="form-check">
        <input
          class="form-check-input"
          type="checkbox"
          value="Politik"
          id="checkChecked"
          name="minat[]" />
        <label class="form-check-label" for="checkChecked"> Politik </label>
      </div>
      <div class="form-check">
        <input
          class="form-check-input"
          type="checkbox"
          value="Musik"
          id="checkChecked"
          name="minat[]" />
        <label class="form-check-label" for="checkChecked"> Musik </label>
      </div>
      <!--gender-->
      <label class="mt-3">Gender</label>
      <div class="form-check">
        <input
          class="form-check-input"
          type="radio"
          name="radioDefault"
          id="radioDefault1"
          value="Laki-laki" />
        <label class="form-check-label" for="laki-laki"> Laki-laki </label>
      </div>
      <div class="form-check">
        <input
          class="form-check-input"
          type="radio"
          name="radioDefault"
          id="radioDefault2"
          value="Perempuan" />
        <label class="form-check-label" for="perempuan"> Perempuan </label>
      </div>

      <!--alasan-->
      <label class="mt-3">Alasan Bergabung</label>
      <div class="form-floating">
        <textarea
          class="form-control"
          placeholder="Leave a comment here"
          id="floatingTextarea2"
          style="height: 100px"
          name="alasan"></textarea>
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary mt-2 w-75" id="daftar">
          Daftar Sekarang
        </button>
        <button type="reset" class="btn btn-danger mt-2 w-25" id="reset">
          Reset
        </button>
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