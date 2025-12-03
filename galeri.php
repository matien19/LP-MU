<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery</title>

    <?php include 'css.php'; ?>

    <style>
        /* CARD IMAGE HOVER */
        .gallery-card {
            border-radius: 12px;
            overflow: hidden;
            transition: 0.3s;
            border: none;
        }

        .gallery-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .gallery-img {
            height: 260px;
            object-fit: cover;
            width: 100%;
        }

        .card-body {
            background: #f9f9f9;
        }

        .line-green {
            border-bottom: 3px solid #1fa049;
            width: 35%;
        }

        .line-grey {
            border-bottom: 3px solid #ccc;
        }

        .nav-pills .nav-link.active {
            background: #1fa049 !important;
            color: white !important;
        }
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <!-- HERO -->
    <div class="hero-sect-hero bg-black ">
        <div class="container">
            <h1 class="hero-sect-title text-white">Galeri</h1>
            <p class="hero-sect-sub text-white">Jelajahi koleksi gambar indah kami</p>
        </div>
    </div>

    <section class="inner-page py-5">
        <div class="container">
            <div class="row justify-content-center">

                <!-- KONTEN KIRI -->
                <div class="col-lg-10">

                    <h4><b>Galeri</b></h4>
                    <table width="100%">
                        <tr>
                            <td class="line-green"></td>
                            <td class="line-grey"></td>
                        </tr>
                    </table>

                    <br>

                    <div class="card card-modern">
                        <div class="card-body">

                            <ul class="nav nav-pills mb-4 justify-content-center" id="galleryTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active px-4" id="foto-tab" data-bs-toggle="tab" data-bs-target="#foto" type="button" role="tab">
                                        <i class="bi bi-camera"></i> Foto
                                    </button>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link px-4" id="video-tab" data-bs-toggle="tab" data-bs-target="#video" type="button" role="tab">
                                        <i class="bi bi-camera-video"></i> Video
                                    </button>
                                </li>
                            </ul>

                            <div class="tab-content" id="galleryTabContent">

                                <!-- ============================= -->
                                <!--            TAB FOTO           -->
                                <!-- ============================= -->
                                <div class="tab-pane fade show active" id="foto" role="tabpanel">

                                    <div class="row g-4">

                                        <?php
                                        $gallery_foto = [
                                            ["judul" => "Golden Hour", "desk" => "Cahaya sore terbaik.", "img" => "../assets/img/galeri/1.png"],
                                            ["judul" => "Paradise Beach", "desk" => "Pantai indah berair jernih.", "img" => "../assets/img/galeri/1.png"],
                                            ["judul" => "Vintage Memories", "desk" => "Nuansa jadul penuh nostalgia.", "img" => "../assets/img/galeri/1.png"],
                                            ["judul" => "Mountain Majesty", "desk" => "Pegunungan yang megah.", "img" => "../assets/img/galeri/1.png"],
                                        ];
                                        ?>

                                        <?php foreach ($gallery_foto as $g): ?>
                                            <div class="col-md-4">
                                                <div class="card gallery-card shadow-sm">
                                                    <img src="<?= $g['img'] ?>" class="gallery-img" alt="img">
                                                    <div class="card-body">
                                                        <h5 class="fw-bold text-success"><?= $g['judul'] ?></h5>
                                                        <p class="text-muted"><?= $g['desk'] ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>

                                    </div>

                                </div>



                                <!-- ============================= -->
                                <!--            TAB VIDEO          -->
                                <!-- ============================= -->
                                <div class="tab-pane fade" id="video" role="tabpanel">

                                    <div class="row g-4">

                                        <?php
                                        $gallery_video = [
                                            ["judul" => "Nature Walk", "desk" => "Suasana alam yang tenang.", "video" => "https://www.w3schools.com/html/mov_bbb.mp4"],
                                            ["judul" => "City Timelapse", "desk" => "Kehidupan kota modern.", "video" => "https://www.w3schools.com/html/movie.mp4"],
                                        ];
                                        ?>

                                        <?php foreach ($gallery_video as $g): ?>
                                            <div class="col-md-6">
                                                <div class="card gallery-card shadow-sm">
                                                    <video controls class="gallery-img">
                                                        <source src="<?= $g['video'] ?>" type="video/mp4">
                                                    </video>
                                                    <div class="card-body">
                                                        <h5 class="fw-bold text-success"><?= $g['judul'] ?></h5>
                                                        <p class="text-muted"><?= $g['desk'] ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>

                                    </div>

                                </div>

                            </div><!-- tab-content -->

                        </div>
                    </div>


                </div>
            </div>
        </div>
    </section>
    <?php include 'footer.php'; ?>
    <?php include 'js.php'; ?>

</body>

</html>