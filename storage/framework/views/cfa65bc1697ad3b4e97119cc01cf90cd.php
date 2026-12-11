
<?php

$nama_sekolah = "SMKN 4 TASIKMALAYA";

$guru = [
    [
        "nama" => "Pak andi",
        "foto" => "foto/andi.jpg"
    ],
    [
        "nama" => "Pak bintang",
        "foto" => "foto/bintang.jpg"
    ],
    [
        "nama" => "Pak adi",
        "foto" => "foto/adi.jpg"
    ],
    [
        "nama" => "Pak deni",
        "foto" => "foto/deni.jpg"
    ],
    [
        "nama" => "Bu suminar",
        "foto" => "foto/suminar.jpg"
    ],
    [
        "nama" => "Bu lisye",
        "foto" => "foto/lisye.jpg"
    ]
];

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Guru - SMKN 4 Tasikmalaya</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: white;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 30px auto;
        }

        /* HEADER */

        header {
            background: #2145cf;
            height: 83px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
        }

        .logo h4 {
            color: black;
            font-size: 11px;
        }

        nav {
            display: flex;
            gap: 60px;
            margin-right: 100px;
        }

        nav a {
            text-decoration: none;
            color: black;
            font-size: 13px;
            font-weight: bold;
        }

        nav a:hover {
            color: white;
        }

        /* JUDUL DATA GURU */

        .judul {
            background: #2693a9;
            height: 67px;
            display: flex;
            align-items: center;
            padding: 20px;
            border-radius: 0 0 10px 10px;
        }

        .judul h2 {
            color: black;
            font-size: 17px;
        }

        /* BAGIAN GURU */

        .data-guru {
            background: #0b3832;
            min-height: 400px;
            padding: 25px 32px 30px;
        }

        .guru-container {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 22px 30px;
            justify-items: center;
        }

        /* KARTU GURU */

        .card {
            width: 100%;
            max-width: 125px;
            height: 116px;
            background: #2693a9;
            border-radius: 9px;
            overflow: hidden;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 67px;
            object-fit: cover;
            background: #d6d6d6;
            display: block;
        }

        .card h4 {
            color: black;
            font-size: 11px;
            padding: 9px 5px;
            font-weight: bold;
        }

        /* KARTU KEENAM DI TENGAH */

        .card:nth-child(6) {
            grid-column: 3;
        }

        /* RESPONSIVE HP */

        @media (max-width: 700px) {

            .container {
                width: 95%;
            }

            header {
                height: auto;
                flex-direction: column;
                gap: 15px;
                padding: 15px;
            }

            nav {
                margin: 0;
                gap: 25px;
            }

            .guru-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }

            .card {
                max-width: 150px;
            }

            .card:nth-child(6) {
                grid-column: auto;
            }

        }

    </style>

</head>

<body>

<div class="container">

    <!-- HEADER -->

    <header>

        <div class="logo">

            <img src="logo.png" alt="Logo Sekolah">

            <h4>
                SMKN 4<br>
                TASIKMALAYA
            </h4>

        </div>

        <nav>

            <a href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
            <a href="<?php echo e(route('dataguru')); ?>">Data guru</a>
            <a href="<?php echo e(route('about')); ?>">About</a>
        </nav>

    </header>


    <!-- JUDUL -->

    <section class="judul">

        <h2>Data Guru</h2>

    </section>


    <!-- DATA GURU -->

    <section class="data-guru">

        <div class="guru-container">

            <?php foreach ($guru as $data) : ?>

                <div class="card">

                    <img
                        src="<?php echo htmlspecialchars($data['foto']); ?>"
                        alt="<?php echo htmlspecialchars($data['nama']); ?>"
                        
                    >

                    <h4>
                        <?php echo htmlspecialchars($data['nama']); ?>
                    </h4>

                </div>

            <?php endforeach; ?>

        </div>

    </section>

</div>

</body>
</html>
<?php /**PATH C:\Users\Admin\project-ASAS_rafa_xipplg1\resources\views/layouts/dataguru.blade.php ENDPATH**/ ?>