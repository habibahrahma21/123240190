<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kabar Kampus</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous" />
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
</head>

<body>
    <!--navbar-->
    <nav class="navbar bg-body-secondary">
        <div class="container-fluid">
            <a class="navbar-brand fw-semibold ms-4 p-1" href="#">Kabar Kampus</a>
            <a href="form.php"><button type="button" class="btn btn-success" id="registrasi">Form Registrasi</button></a>
        </div>
    </nav>

    <!--title-->
    <div class="ms-5 mt-4 p-2">
        <h2>Dashboard Pendaftaran</h2>
    </div>
    <!--content-->
    <div class="d-flex justify-content-center mt-1">
        <table class="table ms-5 mt-4 p-2 w-75">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Jurusan</th>
                    <th scope="col">Gender</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <?php
            // fungsi read (crud)
            include "koneksi.php"; //untuk manggil var $koneksi
            $query = "SELECT id, nama, jurusan, gender FROM pendaftar";
            $result = mysqli_query($koneksi, $query);
            $jumlah = mysqli_num_rows($result);
            if ($jumlah > 0) {
                while ($data = mysqli_fetch_assoc($result)) {
            ?>
                    <tbody>
                        <tr>
                            <td><?= $data['id']?></td>
                            <td><?= $data['nama'] ?></td>
                            <td><?= $data['jurusan'] ?></td>
                            <td><?= $data['gender'] ?></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a class="btn btn-primary btn-sm me-1 w-25" href="lihatData.php?id=<?= $data['id'] ?>">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a class="btn btn-warning btn-sm me-1 w-25" href="updatePage.php?id=<?= $data['id'] ?>">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a class="btn btn-danger btn-sm me-1 w-25" href="delete.php?id=<?= $data['id'] ?>">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    </tbody>
            <?php }
            } else {
                echo "<tr><td colspan='6' class='text-center'>Data belum ada</td></tr>";
            }
            ?>
        </table>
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
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>