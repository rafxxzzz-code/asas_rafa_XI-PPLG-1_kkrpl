
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKN 4 Tasikmalaya</title>

    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: #0b3934;
        }

        /* NAVBAR */
        .navbar {
            width: 100%;
            height: 100px;
            background-color: #2045cf;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand img {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            object-fit: cover;
        }

        .brand h3 {
            font-size: 15px;
            color: black;
            font-weight: bold;
        }

        /* MENU */
        nav {
            display: flex;
            gap: 50px;
            margin-right: 80px;
        }

        nav a {
            text-decoration: none;
            color: black;
            font-size: 17px;
            font-weight: bold;
            transition: 0.3s;
        }

        nav a:hover {
            color: white;
        }

        /* HERO */
        .hero {
            width: 100%;
            min-height: 173px;
            background-color: #278fa5;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 60px 10px 30px;
        }

        .hero-content {
            text-align: center;
        }

        .hero-content h1 {
            font-size: 20px;
            line-height: 1.3;
            color: black;
            margin-bottom: 20px;
        }

        /* BUTTON */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: #d3d3d3;
            color: black;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            padding: 9px 17px;
            border-radius: 25px;
            transition: 0.3s;
        }

        .btn span {
            font-size: 22px;
        }

        .btn:hover {
            background-color: white;
            transform: translateY(-2px);
        }

        /* FOTO GURU */
        .hero-image img {
            width: 145px;
            height: 140px;
            object-fit: cover;
            border-radius: 12px;
        }

        /* FASILITAS */
        .facilities {
            min-height: 280px;
            background-color: #0b3934;
            padding: 0 35px 60px;
        }

        .facilities h2 {
            color: white;
            font-size: 17px;
            margin-bottom: 22px;
        }

        .facility-container {
            display: flex;
            justify-content: center;
            gap: 50px;
            flex-wrap: wrap;
        }

        /* KARTU LAB */
        .facility-card {
            width: 120px;
            height: 160px;
            background-color: #278fa5;
            border-radius: 13px;
            overflow: hidden;
            text-align: center;
            transition: 0.3s;
        }

        .facility-card:hover {
            transform: translateY(-7px);
        }

        .facility-image {
            width: 100%;
            height: 69px;
            background-color: #d5d5d5;
            border-radius: 13px;
        }

        .facility-card h3 {
            color: black;
            font-size: 15px;
            margin-top: 37px;
        }

        /* DATA GURU */
        .teachers {
            background-color: #0b3934;
            color: white;
            padding: 50px 35px;
            text-align: center;
        }

        /* RESPONSIVE HP */
        @media screen and (max-width: 768px) {

            .navbar {
                height: auto;
                padding: 15px;
                flex-direction: column;
                gap: 20px;
            }

            .brand img {
                width: 65px;
                height: 65px;
            }

            nav {
                gap: 20px;
                margin: 0;
                flex-wrap: wrap;
                justify-content: center;
            }

            nav a {
                font-size: 14px;
            }

            .hero {
                flex-direction: column;
                padding: 25px 15px;
                gap: 20px;
                text-align: center;
            }

            .hero-content h1 {
                font-size: 17px;
            }

            .hero-image img {
                width: 150px;
                height: 130px;
            }

            .facilities {
                padding: 20px;
            }

            .facility-container {
                gap: 20px;
            }

            .facility-card {
                width: 120px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header class="navbar">

        <div class="brand">
            <img src="img/logo.png" alt="Logo SMKN 4">

            <h3>
                SMKN 4<br>
                TASIKMALAYA
            </h3>
        </div>

        <nav>
            <a href="#dashboard">Dashboard</a>
            <a href="#guru">Data guru</a>
            <a href="#about">About</a>
        </nav>

    </header>

    <!-- HERO SECTION -->
    <section class="hero" id="dashboard">

        <div class="hero-content">

            <h1>
                "Bukan sekadar mengetik kode,<br>
                tapi merancang solusi untuk masa depan."
            </h1>

            <a href="#guru" class="btn">
                Kenali guru <span>⟶</span>
            </a>

        </div>

        <div class="hero-image">
            <img src="img/guru.png" alt="Foto Guru">
        </div>

    </section>

    <!-- FASILITAS -->
    <section class="facilities" id="about">

        <h2>Tentang Fasilitas :</h2>

        <div class="facility-container">

            <div class="facility-card">
                <div class="facility-image"></div>
                <h3>Lab 1</h3>
            </div>

            <div class="facility-card">
                <div class="facility-image"></div>
                <h3>Lab 2</h3>
            </div>

            <div class="facility-card">
                <div class="facility-image"></div>
                <h3>Lab 3</h3>
            </div>

            <div class="facility-card">
                <div class="facility-image"></div>
                <h3>Lab 4</h3>
            </div>

        </div>

    </section>

    <!-- DATA GURU -->
    <section class="teachers" id="guru">

        <h2>Data Guru</h2>

        <p>
            Selamat datang di halaman informasi guru
            SMKN 4 Tasikmalaya.
        </p>

    </section>

</body>
</html>
<?php /**PATH C:\Users\Admin\project-ASAS_rafa_xipplg1\resources\views/welcome.blade.php ENDPATH**/ ?>