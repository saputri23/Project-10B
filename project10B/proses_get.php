<!DOCTYPE html>
<html>
<head>
    <title>Hasil Input (GET)</title>
</head>
<body>
    <h2>Data yang Dikirim dengan Metode - GET</h2>
    
    <?php
        echo "NIM : " . $_GET['nim'] . "<br>";
        echo "Nama : " . $_GET['nama'] . "<br>";
        echo "Tempat lahir : " . $_GET['tempat_lahir'] . "<br>";
        echo "Tanggal Lahir : " . $_GET['tanggal_lahir'] . "<br>";
        echo "Umur : " . $_GET['umur'] . "<br>";
        echo "Alamat : " . $_GET['alamat'] . "<br>";
        echo "Status : " . $_GET['status'] . "<br>";
        echo "No Hp : " . $_GET['no_hp'] . "<br>";
       
        /* ---- Menampilkan Kota menggunakan IF ---- */
        $kota = $_GET['kota'];

        if ($kota == "Semarang") {
            echo "Kota : Semarang<br>";
        } elseif ($kota == "Solo") {
            echo "Kota : Solo<br>";
        } elseif ($kota == "Salatiga") {
            echo "Kota : Salatiga<br>";
        } elseif ($kota == "Kudus") {
            echo "Kota : Kudus<br>";
        } else {
            echo "Kota : Pekalongan<br>";
        }

        /* ---- Menampilkan Jenis Kelamin menggunakan IF ---- */
        $jk = $_GET['jk'];

        if ($jk == "Laki-laki") {
            echo "Jenis Kelamin : Laki-laki<br>";
        } else {
            echo "Jenis Kelamin : Perempuan<br>";
        }

        /* ---- Menampilkan Hobi menggunakan IF ---- */
        echo "Hobi : ";
        if (Empty($_GET['hobi'])) {
            foreach ($_GET['hobi'] as $hobi) {
                echo $hobi. ", ";
            }
        } else {
            echo "Tidak Ada";
        }
    
        echo "Email : " . $_GET['email'] . "<br>";
    ?>
</body>
</html>