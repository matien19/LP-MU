<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>About Us</title>

    <?php include 'css.php'; ?>

    <style>
        /* SAFE — tidak ganggu style bawaan */
        .about-hero {
            padding: 120px 0 80px;
            background: linear-gradient(to right, #009947, #0060b9);
            color: #fff;
            text-align: center;
        }

        .about-section {
            padding: 70px 0;
        }

        .about-icon {
            width: 70px;
            height: 70px;
            background: #009947;
            color: #fff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin-bottom: 15px;
        }

        .about-team-avatar {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #009947;
        }

        .about-team-card {
            text-align: center;
            padding: 25px;
            transition: 0.3s;
            background: #fff;
            border-radius: 12px;
        }

        .about-team-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.12);
        }

        .about-footer-banner {
            background: linear-gradient(to bottom, #009947, #004a95);
            padding: 60px 0;
            border-radius: 12px;
            text-align: center;
            color: #fff;
        }
    </style>

</head>

<body>

    <?php include 'preload.php'; ?>
    <?php include 'navbar.php'; ?>

    <!-- ABOUT HERO SECTION -->
    <div class="about-hero-section bg-black" style="padding: 110px 0;">
        <div class="container text-center">
            <h1 class="fw-bold" style="color: #fff;">Tentang Kami</h1>
            <p class="mt-3" style="max-width: 700px; margin:auto; color: #fff;">
                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Veniam dolor nemo architecto maiores velit aspernatur id nostrum, modi atque quas dolores, aut quisquam. Praesentium ad repellendus eveniet in inventore eum!
            </p>
        </div>
    </div>

    <!-- ABOUT COMPANY -->
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c"
                    class="img-fluid rounded shadow" alt="About">
            </div>
            <div class="col-lg-6">
                <h3 class="fw-bold">Who We Are</h3>
                <p class="text-muted">
                    Kami menyediakan informasi terkini, analisis mendalam, dan artikel berkualitas tinggi
                    untuk membantu pembaca memahami perkembangan dunia teknologi, lifestyle, ekonomi,
                    dan berita aktual.
                </p>
                <p class="text-muted">
                    Fokus kami adalah menghadirkan pengalaman membaca yang modern, cepat, dan nyaman.
                </p>
            </div>
        </div>
    </div>

    <!-- VALUES -->
    <div class="py-5" style="background:#f8f9fa;">
        <div class="container">
            <h3 class="fw-bold text-center mb-5">Our Values</h3>
            <div class="row g-4">
                <div class="col-md-4 text-center">
                    <div style="width:70px;height:70px;background:#009246;color:#fff;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:28px;margin:auto;">
                        <i class="fa fa-lightbulb-o"></i>
                    </div>
                    <h5 class="fw-bold mt-3">Innovation</h5>
                    <p class="text-muted">Selalu menghadirkan ide baru dan konten yang relevan.</p>
                </div>
                <div class="col-md-4 text-center">
                    <div style="width:70px;height:70px;background:#009246;color:#fff;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:28px;margin:auto;">
                        <i class="fa fa-users"></i>
                    </div>
                    <h5 class="fw-bold mt-3">Collaboration</h5>
                    <p class="text-muted">Kami berkembang bersama komunitas dan pembaca.</p>
                </div>
                <div class="col-md-4 text-center">
                    <div style="width:70px;height:70px;background:#009246;color:#fff;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:28px;margin:auto;">
                        <i class="fa fa-check-circle"></i>
                    </div>
                    <h5 class="fw-bold mt-3">Quality</h5>
                    <p class="text-muted">Selalu memberikan konten terbaik dan dapat dipercaya.</p>
                </div>
            </div>
        </div>
    </div>
    <?php include 'footer.php'; ?>
    <?php include 'js.php'; ?>
</body>

</html>