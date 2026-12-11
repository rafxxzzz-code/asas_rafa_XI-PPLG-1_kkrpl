
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SMKN 4 Tasikmalaya</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #ffffff;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: auto;
            padding: 20px;
        }

        /* HEADER */
        header {
            background: #2145cf;
            min-height: 80px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 25px;
            border-radius: 10px 10px 0 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            color: black;
            font-weight: bold;
        }

        .logo-icon {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background: linear-gradient(
                135deg,
                #ffffff 25%,
                #2697a8 25%,
                #2697a8 65%,
                #ffffff 65%
            );
            border: 3px solid #2697a8;
        }

        .logo-text {
            font-size: 14px;
        }

        nav {
            display: flex;
            gap: 40px;
        }

        nav a {
            text-decoration: none;
            color: black;
            font-weight: bold;
            font-size: 15px;
        }

        nav a:hover {
            color: white;
        }

        /* HERO */
        .hero {
            background: #2693a9;
            min-height: 140px;
            padding: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 0 0 10px 10px;
            gap: 20px;
        }

        .hero-content h2 {
            font-size: 18px;
            line-height: 1.5;
            color: black;
            margin-bottom: 20px;
        }

        .hero-content button {
            background: #d0d0d0;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            margin-left: 30px;
        }

        .hero-content button:hover {
            background: white;
        }

        .hero-image {
            width: 120px;
            height: 110px;
            background: linear-gradient(135deg, #d4e8e9, #16839a);
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            font-weight: bold;
            font-size: 12px;
        }

        /* FASILITAS */
        .fasilitas {
            background: #0b3832;
            min-height: 230px;
            padding: 20px 40px;
            border-radius: 0 0 10px 10px;
        }

        .fasilitas h3 {
            color: white;
            font-size: 16px;
            margin-bottom: 18px;
        }

        .card-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 35px;
            padding: 0 0;
        }

        .card {
            background: #2693a9;
            border-radius: 12px;
            overflow: hidden;
            text-align: center;
            height: 130px;
            transition: 0.3s;
            cursor: pointer;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .card-image {
            height: 55px;
            background: #d6d6d6;
            border-radius: 12px;
        }

        .card h4 {
            padding-top: 30px;
            color: black;
            font-size: 14px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }

            header {
                flex-direction: column;
                gap: 20px;
            }

            nav {
                gap: 20px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero {
                flex-direction: column;
                text-align: center;
            }

            .hero-content button {
                margin-left: 0;
            }

            .card-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }

            .fasilitas {
                padding: 20px;
            }
        }

        @media (max-width: 400px) {
            .card-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <header>

        <div class="logo">
            <div class="logo-icon"></div>

            <div class="logo-text">
                SMKN 4<br>
                TASIKMALAYA
            </div>
        </div>

        <nav>
            <a href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
            <a href="<?php echo e(route('dataguru')); ?>">Data guru</a>
            <a href="<?php echo e(route('about')); ?>">About</a>
        </nav>

    </header>

    <!-- HERO / DASHBOARD -->
    <section class="hero" id="dashboard">

        <div class="hero-content">
            <img src="<?php echo e(asset('foto/logopplg.png')); ?>" alt="Logo" width="100" height="100">

            <h2>
                "Bukan sekadar mengetik kode,<br>
                tapi merancang solusi untuk masa depan."
            </h2>

            <button onclick="location.href='#fasilitas'">
                Kenali guru ➜
            </button>

        </div>

        <div class="hero-image">
            FOTO GURU
        </div>

    </section>

    <!-- FASILITAS -->
    <section class="fasilitas" id="fasilitas">

        <h3>Tentang Fasilitas :</h3>

        <div class="card-container">

            <div class="card">
                <div class="card-image"></div>
                <h4>Lab 1</h4>
            </div>

            <div class="card">
                <div class="card-image"></div>
                <h4>Lab 2</h4>
            </div>

            <div class="card">
                <div class="card-image"></div>
                <h4>Lab 3</h4>
            </div>

            <div class="card">
                <div class="card-image"></div>
                <h4>Lab 4</h4>
            </div>

        </div>

    </section>

</div>

</body>
</html>
<?php /**PATH C:\Users\Admin\project-ASAS_rafa_xipplg1\resources\views/layouts/dashboard.blade.php ENDPATH**/ ?>