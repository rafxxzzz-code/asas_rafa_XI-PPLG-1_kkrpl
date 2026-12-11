
<?php

$nama_sekolah = "SMKN 4 TASIKMALAYA";

$nama = "Rafa Abdel Ahfari";
$kelas = "XT PPLG 1";
$cita_cita = "Psikolog";

$foto = "foto/profil.jpg";

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About - SMKN 4 Tasikmalaya</title>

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
            width: 90%;
            max-width: 1100px;
            margin: 30px auto;
        }

        /* HEADER */

        header {
            background: #2145cf;
            height: 93px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo img {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            object-fit: cover;
        }

        .logo h4 {
            color: black;
            font-size: 11px;
        }

        nav {
            display: flex;
            gap: 65px;
            margin-right: 150px;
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

        /* JUDUL ABOUT */

        .judul {
            background: #2693a9;
            padding: 3px 20px;
            height: 56px;
        }

        .judul h2 {
            font-size: 18px;
            color: black;
            margin-bottom: 12px;
        }

        .judul h3 {
            font-size: 15px;
            color: black;
        }

        /* BAGIAN IDENTITAS */

        .about {
            background: #0b3832;
            min-height: 322px;
            padding: 50px 30px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* KARTU PROFIL */

        .profile-card {
            background: #2693a9;
            width: 100%;
            max-width: 500px;
            min-height: 210px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            padding: 20px 25px;
            gap: 45px;
        }

        .profile-card img {
            width: 150px;
            height: 156px;
            object-fit: cover;
        }

        /* BIODATA */

        .biodata {
            color: white;
        }

        .biodata h3 {
            font-size: 14px;
            margin-bottom: 18px;
        }

        /* RESPONSIVE */

        @media (max-width: 700px) {

            .container {
                width: 95%;
            }

            header {
                height: auto;
                flex-direction: column;
                gap: 20px;
                padding: 15px;
            }

            nav {
                margin: 0;
                gap: 25px;
            }

            .judul {
                height: auto;
                padding: 12px 15px;
            }

            .judul h2 {
                margin-bottom: 10px;
            }

            .about {
                padding: 30px 15px;
            }

            .profile-card {
                flex-direction: column;
                text-align: center;
                gap: 20px;
                padding: 25px;
            }

            .profile-card img {
                width: 150px;
                height: 156px;
            }

            .biodata h3 {
                font-size: 13px;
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


    <!-- JUDUL ABOUT -->

    <section class="judul">

        <h2>About</h2>

        <h3>Identitas Singkat Pembuatan Web</h3>

    </section>


    <!-- IDENTITAS PEMBUAT -->

    <section class="about">

        <div class="profile-card">

            <!-- FOTO PROFIL -->

            <img
                src="<?php echo htmlspecialchars($foto); ?>"
                alt="Foto Profil"
            >

            <!-- BIODATA -->

            <div class="biodata">

                <h3>
                    Nama : <?php echo htmlspecialchars($nama); ?>
                </h3>

                <h3>
                    Kelas : <?php echo htmlspecialchars($kelas); ?>
                </h3>

                <h3>
                    Cita-cita : <?php echo htmlspecialchars($cita_cita); ?>
                </h3>

            </div>

        </div>

    </section>

</div>

</body>
</html>
<?php /**PATH C:\Users\Admin\project-ASAS_rafa_xipplg1\resources\views/layouts/about.blade.php ENDPATH**/ ?>