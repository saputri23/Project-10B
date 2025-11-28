<!DOCTYPE html>
<html>
<head>
    <title>Hasil Input (GET)</title>
</head>
<body>
    <h2>Data yang Dikirim dengan Metode - POST</h2>
    
    <?php
        echo "NIM : " . $_POST['nim'] . "<br>";
        echo "Nama : " . $_POST['nama'] . "<br>";
        echo "Tempat lahir : " . $_POST['tempat_lahir'] . "<br>";
        echo "Tanggal Lahir : " . $_POST['tanggal_lahir'] . "<br>";
        echo "Umur : " . $_POST['umur'] . "<br>";
        echo "Alamat : " . $_POST['alamat'] . "<br>";
        echo "Status : " . $_POST['status'] . "<br>";
        echo "No Hp : " . $_POST['no_hp'] . "<br>";
       
        /* ---- Menampilkan Kota menggunakan IF ---- */
        $kota = $_POST['kota'];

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
        $jk = $_POST['jk'];

        if ($jk == "Laki-laki") {
            echo "Jenis Kelamin : Laki-laki<br>";
        } else {
            echo "Jenis Kelamin : Perempuan<br>";
        }

        /* ---- Menampilkan Hobi menggunakan IF ---- */
        echo "Hobi : ";
        if (Empty($_POST['hobi'])) {
            foreach ($_POST['hobi'] as $hobi) {
                echo $hobi. ", ";
            }
        } else {
            echo "Tidak Ada";
        }
    
        echo "Email : " . $_POST['email'] . "<br>";
    ?>
</body>
</html>