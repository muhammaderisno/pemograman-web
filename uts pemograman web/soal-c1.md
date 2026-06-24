C1. Perbedaan $variabel, $_GET, $_POST, dan $_SESSION

1. $variabel

Digunakan untuk menyimpan data biasa dalam program PHP.

Contoh:

$nama = "Budi";

--------------------------------------------------

2. $_GET

Digunakan untuk mengambil data yang dikirim melalui URL.

Contoh URL:

http://localhost/index.php?nama=Budi

PHP:

echo $_GET['nama'];

--------------------------------------------------

3. $_POST

Digunakan untuk mengambil data dari form yang menggunakan method POST.

Contoh:

<form method="POST">
<input type="text" name="nama">
</form>

PHP:

echo $_POST['nama'];

--------------------------------------------------

4. $_SESSION

Digunakan untuk menyimpan data selama sesi pengguna masih aktif.

Contoh:

session_start();

$_SESSION['login'] = true;

Kapan digunakan:

$variabel : menyimpan data biasa.
$_GET : mengambil data dari URL.
$_POST : mengambil data dari form.
$_SESSION : menyimpan data login atau data pengguna sementara.