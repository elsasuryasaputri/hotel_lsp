<?php
// DATA KAMAR
$kamars = [
    ["Standar", 500000, "standar.jpg"],
    ["Deluxe", 700000, "deluxe.jpg"],
    ["Executive", 900000, "executive.jpg"]
];

// AMBIL DATA FORM
$nama       = $_POST['nama'] ?? '';
$gender     = $_POST['gender'] ?? '';
$identitas  = $_POST['identitas'] ?? '';
$tipe       = $_POST['tipe'] ?? $kamars[0][0];
$tanggal    = $_POST['tanggal'] ?? '';
$durasi     = $_POST['durasi'] ?? '';
$breakfast  = isset($_POST['breakfast']);

$harga = 0;
$total = 0;
$errors = [];

// CARI HARGA BERDASARKAN TIPE
foreach ($kamars as $k) {
    if ($k[0] == $tipe) {
        $harga = $k[1];
    }
}

// PROSES FORM
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // HITUNG TOTAL
    if (isset($_POST['hitung'])) {
        $total = $harga * $durasi;

        if ($durasi >= 3) {
            $total -= 0.1 * $total; // diskon 10%
        }

        if ($breakfast) {
            $total += 80000;
        }
    }

    // SIMPAN
    if (isset($_POST['simpan']) && !$errors) {
        echo "<script>
            alert('Pemesanan berhasil!');
            window.location.href='index.php';
        </script>";
        exit;
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>

    <nav class="navbar navbar-expand-lg bg-info-subtle">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">EasyStay Hotel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#">Home</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="#daftarkamar">Produk</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="#harga">Daftar Harga</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="#pesan">Pesan Kamar</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="#tentang">Tentang Kami</a>
                </li>
            </ul>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container py-5">
            <div class="row align-item-center">
                <div class="col-lg-7">
                    <h1 >Selamat Datang di 
                        EasyStay Hotel </h1>
                        <p>Pilih Kamar sesuai dengan kapasitas
                            jumlah kamarnya,
                        </p>
                        <a href="#daftarkamar" class="btn btn-primary btn-lg">
                            Lihat Paket</a>
                </div>
                <div class="col-lg-4">
                    <img src="img/kasur.jpg" class="card-img-top" alt="...">
                </div>
            </div>
        </div>
    </section>
    
    <section id="daftarkamar" class="py-5 bg-ligh">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="card" style="width: 18rem;">
                        <img src="img/standar.jpg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="fw-bold">Standar</h5>
                            <p>Rp. 150.000</p>
                        </div>
                        <a href="#pesan" class="btn btn-primary w-100">Pilih Kamar</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card" style="width: 18rem;">
                        <img src="img/deluxe.jpg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="fw-bold">Deluxe</h5>
                            <p>Rp. 150.000</p>
                        </div>
                        <a href="#pesan" class="btn btn-primary w-100">Pilih Kamar</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card" style="width: 18rem;">
                        <img src="img/executive.jpg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="fw-bold">Executive</h5>
                            <p>Rp. 150.000</p>
                        </div>
                        <a href="#pesan" class="btn btn-primary w-100">Pilih Kamar</a>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </section>

    <!-- DAFTAR HARGA -->
    <section id="harga" class="container my-5">
        <h3 class="text-center mb-4">Daftar Harga Kamar</h3>
            <table class="table table-bordered text-center">
                <thead class="table-primary text-white">
                <tr>
                    <th>No</th>
                    <th>Jenis Kamar</th>
                    <th>Harga / Malam</th>
                </tr>
                </thead>
                <tbody>
                <?php $no = 1; foreach ($kamars as $k) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $k[0] ?></td>
                    <td>Rp <?= number_format($k[1],0,',','.') ?></td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
    </section>

        <!-- FORM -->
    <section id="pesan" class="container my-5">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white text-center">
                <h5>Form Pemesanan</h5>
            </div>
                <div class="card-body">



                <form method="POST">
                    <label>Nama Pemesan</label>
                    <input type="text" name="nama" class="form-control mb-2" value="<?= $nama ?>">

                    <label>Jenis Kelamin</label><br>
                    <input type="radio" name="gender" value="Laki-laki" <?= $gender=='Laki-laki'?'checked':'' ?>> Laki-laki
                    <input type="radio" name="gender" value="Perempuan" <?= $gender=='Perempuan'?'checked':'' ?>> Perempuan
                    <br><br>

                    <label>Nomor Identitas</label>
                    <input type="text" name="identitas" class="form-control mb-2" value="<?= $identitas ?>">

                    <label>Tipe Kamar</label>
                    <select name="tipe" class="form-select mb-2" onchange="this.form.submit()">
                    <?php foreach ($kamars as $k) { ?>
                    <option value="<?= $k[0] ?>" <?= $tipe==$k[0]?'selected':'' ?>>
                    <?= $k[0] ?>
                    </option>
                    <?php } ?>
                    </select>

                    <label>Harga</label>
                    <input type="text" class="form-control mb-2" value="<?= number_format($harga,0,',','.') ?>" readonly>

                    <label>Tanggal Pesan</label>
                    <input type="date" name="tanggal" class="form-control mb-2" value="<?= $tanggal ?>">

                    <label>Durasi Menginap (hari)</label>
                    <input type="number" name="durasi" class="form-control mb-2" value="<?= $durasi ?>">

                    <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="breakfast" <?= $breakfast?'checked':'' ?>>
                    Termasuk Breakfast (+80.000)
                    </div>

                    <label>Total Bayar</label>
                    <input type="text" class="form-control mb-3" value="<?= $total?number_format($total,0,',','.') : '' ?>" readonly>

                        <button name="hitung" class="btn btn-info">Hitung Total</button>
                        <button name="simpan" class="btn btn-primary">Simpan</button>
                        <button type="reset" class="btn btn-danger">Cancel</button>
                </form>

            </div>
        </div>
    </section>

    <div class="container-fluid">
        <section id="tentang">
            <div class="card shadow-lg">
                <div class="card-body text-center">
                    <h2 class="card-title">Tentang Kami</h2>
                    <p class="card-text">Selamat datang di <strong>EasyStay Hotel</strong>, Hotel kami menyediakan kenyamanan menginap dengan suasana yang hangat dan pelayanan yang ramah.</p>
                    <p class="card-text">Kami berlokasi di <strong>Jalan Karya Manunggal II</strong>, Dengan fasilitas yang lengkap dan lokasi strategis, kami siap menjadi pilihan terbaik kebutuhan liburan maupun perjalanan bisnis Anda. </p>
                    <p class="card-text">Kepuasan dan kenyamanan tamu selalu menjadi prioritas utama kami.</p>
                    <hr>
                    <h5>Hubungi Kami</h5>
                    <p><strong>📍 Alamat:</strong>Jalan Karya Manunggal II</p>
                    <p><strong>📞 Telepon:</strong> <a href="tel:[+62895383875089]">+62895383875089</a></p>
                    <p><strong>📧 Email:</strong> <a href="mailto:[rentalkami@gmail.com]">easystayhotel@gmail.com</a></p>
                </div>
            </div>
        </section>
    </div>

    <footer class="text-center py-2 border-top">
        <small>© 2026 EasyStay Hotel</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>