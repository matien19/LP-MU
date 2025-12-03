<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Pengurus</title>

    <?php include 'css.php'; ?>

    <style>
        .struct-card {
            border-radius: 12px;
            background: white;
            box-shadow: 0 6px 20px rgba(0, 0, 0, .08);
            transition: .3s;
            padding: 20px;
            text-align: center;
        }

        .struct-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, .12);
        }

        .struct-photo {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #009946;
            margin-bottom: 15px;
        }

        .struct-position {
            font-weight: 600;
            font-size: 14px;
            color: #0060b9;
            margin-top: 3px;
        }

        .struct-section-title {
            font-weight: 700;
            font-size: 26px;
            margin-bottom: 40px;
            text-align: center;
            color: #009946;
        }
    </style>
</head>

<body>

    <?php include 'preload.php'; ?>
    <?php include 'navbar.php'; ?>

    <!-- HERO SECTION -->
    <div class="hero-sect-hero bg-black ">
        <div class="container">
            <h1 class="hero-sect-title text-white">Struktur Pengurus</h1>
            <p class="hero-sect-sub text-white">Susunan kepengurusan dan pembagian tugas instansi/organisasi</p>
        </div>
    </div>

    <!-- PIMPINAN -->
    <div class="pd-top-80 pd-bottom-50">
        <div class="container">
            <h3 class="struct-section-title">Pimpinan / Kepala Instansi</h3>

            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="struct-card">
                        <img src="assets/img/struktur/default.jpeg" class="struct-photo" alt="">
                        <h5 class="mt-3">Nama Kepala Instansi</h5>
                        <p class="struct-position">Kepala / Pimpinan Utama</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- WAKIL / BIDANG -->
    <div class="bg-light pd-top-80 pd-bottom-50">
        <div class="container">
            <h3 class="struct-section-title">Wakil / Kepala Bidang</h3>

            <div class="row g-4">
                <div class="col-lg-3 col-sm-6">
                    <div class="struct-card">
                        <img src="assets/img/struktur/default.jpeg" class="struct-photo" alt="">
                        <h6 class="mt-2">Nama Wakil 1</h6>
                        <p class="struct-position">Wakil / Bidang A</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-6">
                    <div class="struct-card">
                        <img src="assets/img/struktur/default.jpeg" class="struct-photo" alt="">
                        <h6 class="mt-2">Nama Wakil 2</h6>
                        <p class="struct-position">Wakil / Bidang B</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-6">
                    <div class="struct-card">
                        <img src="assets/img/struktur/default.jpeg" class="struct-photo" alt="">
                        <h6 class="mt-2">Nama Wakil 3</h6>
                        <p class="struct-position">Wakil / Bidang C</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-6">
                    <div class="struct-card">
                        <img src="assets/img/struktur/default.jpeg" class="struct-photo" alt="">
                        <h6 class="mt-2">Nama Wakil 4</h6>
                        <p class="struct-position">Wakil / Bidang D</p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- STAF / ANGGOTA -->
    <div class="pd-top-80 pd-bottom-50">
        <div class="container">
            <h3 class="struct-section-title">Staf & Anggota</h3>

            <div class="row g-4">

                <!-- example staff -->
                <div class="col-lg-3 col-sm-6">
                    <div class="struct-card">
                        <img src="assets/img/struktur/default.jpeg" class="struct-photo" alt="">
                        <h6 class="mt-2">Nama Staf 1</h6>
                        <p class="struct-position">Staf / Anggota</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-6">
                    <div class="struct-card">
                        <img src="assets/img/struktur/default.jpeg" class="struct-photo" alt="">
                        <h6 class="mt-2">Nama Staf 2</h6>
                        <p class="struct-position">Staf / Anggota</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-6">
                    <div class="struct-card">
                        <img src="assets/img/struktur/default.jpeg" class="struct-photo" alt="">
                        <h6 class="mt-2">Nama Staf 3</h6>
                        <p class="struct-position">Staf / Anggota</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-6">
                    <div class="struct-card">
                        <img src="assets/img/struktur/default.jpeg" class="struct-photo" alt="">
                        <h6 class="mt-2">Nama Staf 4</h6>
                        <p class="struct-position">Staf / Anggota</p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    <?php include 'js.php'; ?>

</body>

</html>