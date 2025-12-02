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
            <h1 class="hero-sect-title text-white">Program Kerja</h1>
            <p class="hero-sect-sub text-white">Daftar program kerja instansi/organisasi tahun berjalan</p>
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
                            $program_kerja = [
                                [
                                    'program' => 'Program Kerja 1',
                                    'target' => 'Target program kerja 1',
                                    'keterangan' => 'Keterangan program kerja 1',
                                    'file' => '#'
                                ],
                                [
                                    'program' => 'Program Kerja 2',
                                    'target' => 'Target program kerja 2',
                                    'keterangan' => 'Keterangan program kerja 2',
                                    'file' => '#'
                                ]
                            ];


                            ?>
                            <div class="table-responsive">

                                <?php if (empty($program_kerja)) { ?>

                                    <h3 class="text-center mt-4">
                                        <b><u>Tidak ada program kerja tersedia saat ini.</u></b>
                                    </h3>

                                    <?php } else {
                                    foreach ($program_kerja as $row_program_kerja) { ?>

                                        <div class="proker-item">

                                            <div class="proker-title">
                                                <i class="fas fa-clipboard-check"></i>
                                                <?= $row_program_kerja['program'] ?>
                                            </div>

                                            <div class="mt-2">
                                                <b>Target:</b><br>
                                                <?= $row_program_kerja['target'] ?>
                                            </div>

                                            <div class="mt-3">
                                                <b>Keterangan:</b><br>
                                                <?= $row_program_kerja['keterangan'] ?>
                                            </div>

                                            <div class="proker-download text-end mt-3">
                                                <a href="<?= $row_program_kerja['file'] ?>" target="_blank">
                                                    <i class="fas fa-link"></i> Download
                                                </a>
                                            </div>

                                        </div>

                                <?php }
                                } ?>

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