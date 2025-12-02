<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Kerja</title>

    <?php include 'css.php'; ?>

    <style>
        .line-green {
            border-bottom: 3px solid #1fa049;
            width: 35%;
        }

        .line-grey {
            border-bottom: 3px solid #ccc;
        }

        /* CARD MODERN */
        .card-modern {
            border-radius: 12px;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        /* BOX PROKER */
        .proker-item {
            border-left: 4px solid #1abc9c;
            background: #ffffff;
            padding: 20px;
            border-radius: 6px;
            margin-bottom: 25px;
            transition: .3s;
        }

        .proker-item:hover {
            background: #eafff7;
        }

        .proker-title {
            font-size: 20px;
            font-weight: 700;
            color: #16a085;
        }

        .proker-download a {
            color: #0e7b47;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <!-- HERO -->
    <div class="hero-sect-hero bg-black ">
        <div class="container">
            <h1 class="hero-sect-title text-white">Tutorial</h1>
            <p class="hero-sect-sub text-white">Kumpulan tutorial untuk belajar berbagai keterampilan</p>
        </div>
    </div>
    <!-- MAIN CONTENT -->
    <section class="inner-page py-5">
        <div class="container">
            <div class="row justify-content-center">

                <!-- KONTEN KIRI -->
                <div class="col-md-9">

                    <h4><b>Program Kerja</b></h4>

                    <table width="100%">
                        <tr>
                            <td class="line-green"></td>
                            <td class="line-grey"></td>
                        </tr>
                    </table>

                    <br>

                    <div class="card card-modern">
                        <div class="card-body">

                            <!-- FORM CARI -->
                            <!-- <form action="" method="get">
                                <div class="d-flex gap-2">
                                    <input class="form-control" name="cari" placeholder="Pencarian..." type="text">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-search"></i> Cari
                                    </button>
                                </div>
                            </form> -->

                            <hr>
                            <?php

                            $tutorial = [
                                ["judul" => "Belajar HTML Dasar",          "youtube" => "https://youtu.be/UB1O30fR-EE"],
                                ["judul" => "Belajar CSS Pemula",           "youtube" => "https://youtu.be/yfoY53QXEnI"],
                                ["judul" => "Mengenal Bootstrap 5",         "youtube" => "https://youtu.be/Jyvffr3aCp0"],
                                ["judul" => "Dasar Photoshop",              "youtube" => "https://youtu.be/pnp8YHLZ2F0"],
                                ["judul" => "Canva Editing Cepat",          "youtube" => "https://youtu.be/cX9Qe1yyDKw"],
                                ["judul" => "Belajar Premiere Pro",         "youtube" => "https://youtu.be/8pWg8c3t6K0"],
                            ];
                            ?>

                            <div class="table-responsive">

                                <?php if (empty($tutorial)) { ?>

                                    <h3 class="text-center mt-4">
                                        <b><u>Tidak ada Tutorial tersedia saat ini.</u></b>
                                    </h3>

                                <?php } else {
                                ?>

                                    <div class="row">

                                        <?php foreach ($tutorial as $row): ?>
                                            <?php
                                            // Ambil ID YouTube
                                            $youtube_id = str_replace("https://youtu.be/", "", $row["youtube"]);
                                            ?>

                                            <div class="col-md-4 mb-4">
                                                <div class="card shadow-sm">
                                                    <div class="card-body">

                                                        <!-- EMBED YOUTUBE -->
                                                        <iframe
                                                            style="width: 100%; border-radius: 6px;"
                                                            height="180"
                                                            src="https://www.youtube.com/embed/<?= $youtube_id ?>"
                                                            allowfullscreen>
                                                        </iframe>

                                                        <h5 class="mt-2">
                                                            <b class="text-success"><?= $row["judul"] ?></b>
                                                        </h5>

                                                    </div>
                                                </div>
                                            </div>

                                        <?php endforeach; ?>

                                    </div>

                                <?php }
                                ?>

                            </div>
                        </div>
                    </div>

                    <br>
                </div>

            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>
    <?php include 'js.php'; ?>
</body>

</html>