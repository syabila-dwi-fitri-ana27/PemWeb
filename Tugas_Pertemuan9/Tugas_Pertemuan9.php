<h2>Cek Kategori Usia Mahasiswa</h2>

<form method="POST">
    Nama :
    <input type="text" name="nama"><br><br>

    Umur :
    <input type="number" name="umur"><br><br>

    <button type="submit" name="submit">Cek Kategori</button>
</form>

<?php
if (isset($_POST['submit'])) {

    $nama = $_POST['nama'];
    $umur = $_POST['umur'];

    if ($umur < 13) {
        $kategori = "Anak-anak";
    } elseif ($umur <= 17) {
        $kategori = "Remaja";
    } elseif ($umur <= 59) {
        $kategori = "Dewasa";
    } else {
        $kategori = "Lansia";
    }

    echo "Nama : " . $nama . "<br>";
    echo "Kategori Usia : " . $kategori;
}
?>