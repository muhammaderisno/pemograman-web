<?php

$error = [];

if (isset($_POST['submit'])) {

    $nama  = $_POST['nama'];
    $email = $_POST['email'];
    $umur  = $_POST['umur'];
    $kota  = $_POST['kota'];

    if (empty($nama)) {
        $error['nama'] = "Nama tidak boleh kosong";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error['email'] = "Email tidak valid";
    }

    if ($umur < 17 || $umur > 60) {
        $error['umur'] = "Umur harus antara 17 sampai 60";
    }

    if (empty($error)) {

        echo "<h2>Selamat Datang $nama</h2>";

        echo "Email : $email <br>";
        echo "Umur : $umur <br>";
        echo "Kota : $kota <br>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Form Pendaftaran</title>
</head>

<body>

    <h2>Form Pendaftaran</h2>

    <form method="POST">

        Nama :
        <input type="text" name="nama">
        <?= $error['nama'] ?? '' ?>
        <br><br>

        Email :
        <input type="text" name="email">
        <?= $error['email'] ?? '' ?>
        <br><br>

        Umur :
        <input type="number" name="umur">
        <?= $error['umur'] ?? '' ?>
        <br><br>

        Kota :

        <select name="kota">
            <option>Jakarta</option>
            <option>Surabaya</option>
            <option>Bandung</option>
            <option>Lainnya</option>
        </select>

        <br><br>

        <button type="submit" name="submit">
            Daftar
        </button>

    </form>

</body>

</html>