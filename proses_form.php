<?php
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = $_POST["nama"] ?? "";
    $email = $_POST["email"] ?? "";
    $tanggal = $_POST["tanggal_lahir"] ?? "";
    $gender = $_POST["jenis_kelamin"] ?? "";
    $agama = $_POST["agama"] ?? "";
    $hobi = $_POST["hobi"] ?? [];
    $alamat = $_POST["alamat"] ?? "";

    echo "<h2>Data Mahasiswa Berhasil Diterima</h2>";

    echo "Nama: " . e($nama) . "<br>";
    echo "Email: " . e($email) . "<br>";
    echo "Tanggal Lahir: " . e($tanggal) . "<br>";
    echo "Jenis Kelamin: " . e($gender) . "<br>";
    echo "Agama: " . e($agama) . "<br>";
    echo "Hobi: " . e(implode(", ", $hobi)) . "<br>";
    echo "Alamat: " . e($alamat);

} else {
    echo "Silakan isi form terlebih dahulu.";
}
?>