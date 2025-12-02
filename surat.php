<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Menyurat - Sistem Informasi</title>

    <?php include 'css.php'; ?>

    <style>
        /* GARIS JUDUL */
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

        /* BUTTON HIJAU */
        .btn-green {
            background-color: #1fa049;
            color: white;
        }

        .btn-green:hover {
            background-color: #17863c;
            color: white;
        }
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <!-- HERO -->
    <div class="hero-sect-hero bg-black ">
        <div class="container">
            <h1 class="hero-sect-title text-white">Surat Menyurat</h1>
            <p class="hero-sect-sub text-white">Daftar surat masuk dan surat keluar instansi</p>
        </div>
    </div>


    <section class="inner-page py-5">
        <div class="container">
            <div class="row justify-content-center">

                <div class="col-lg-10">

                    <h4><b>Daftar Surat</b></h4>
                    <table width="100%">
                        <tr>
                            <td class="line-green"></td>
                            <td class="line-grey"></td>
                        </tr>
                    </table>

                    <br>

                    <div class="card card-modern">
                        <div class="card-body">

                            <!-- FORM PENCARIAN -->
                            <!-- <form action="#" class="row g-2">
                                <div class="col-md-9">
                                    <input class="form-control" name="cari" placeholder="Cari surat..."
                                        value="">
                                </div>
                                <div class="col-md-3 d-grid">
                                    <button type="submit" class="btn btn-green">
                                        <i class="fas fa-search"></i> Cari
                                    </button>
                                </div>
                            </form> -->

                            <hr>

                            <?php
                            // DATA DUMMY
                            $surat = [
                                [
                                    "nomor"   => "001/SM/2025",
                                    "perihal" => "Permohonan Pengajuan Kegiatan Pelatihan Pemrograman",
                                    "status"  => "Masuk",
                                    "file"    => "https://contoh.com/surat-001.pdf"
                                ],
                                [
                                    "nomor"   => "002/SM/2025",
                                    "perihal" => "Pemberitahuan Pembaruan Sistem Informasi",
                                    "status"  => "Keluar",
                                    "file"    => "https://contoh.com/surat-002.pdf"
                                ],
                                [
                                    "nomor"   => "003/SM/2025",
                                    "perihal" => "Undangan Rapat Koordinasi Tahunan",
                                    "status"  => "Masuk",
                                    "file"    => "https://contoh.com/surat-003.pdf"
                                ]
                            ];
                            ?>

                            <!-- LIST SURAT -->
                            <div class="table-responsive">

                                <?php foreach ($surat as $row_surat) { ?>
                                    <div class="p-3 mb-3" style="border-bottom: 1px solid #eee;">
                                        <div class="row">

                                            <div class="col-md-9">
                                                <h5>
                                                    <b class="text-success">
                                                        <i class="fas fa-scroll"></i>
                                                        <?= $row_surat['nomor'] ?>
                                                    </b>
                                                </h5>

                                                <p class="mb-1"><?= $row_surat['perihal'] ?></p>

                                                <span class="badge bg-success">
                                                    Surat <?= $row_surat['status'] ?>
                                                </span>
                                            </div>

                                            <div class="col-md-3 text-center my-auto">
                                                <a href="<?= $row_surat['file'] ?>"
                                                    target="_blank"
                                                    class="btn btn-outline-primary btn-sm">
                                                    <i class="bi bi-link-45deg"></i> Lihat Surat
                                                </a>
                                            </div>

                                        </div>
                                    </div>
                                <?php } ?>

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

</html>s