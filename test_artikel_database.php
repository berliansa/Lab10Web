<?php
require_once "class/Database.php";

$db = new Database();

$pesan = "";

if (isset($_POST["simpan"])) {
    $judul = "Artikel Uji 'PHP' dan Database";
    $kategori = "Teknologi";
    $status = "Draft";
    $tag = "PHP, OOP";
    $isi = "Pengujian prepared statement dengan tanda kutip ' dan karakter khusus.";

    if ($db->insertArtikel($judul, $kategori, $status, $tag, $isi)) {
        $pesan = "Data artikel berhasil ditambahkan.";
    } else {
        $pesan = "Data artikel gagal ditambahkan.";
    }
}

if (isset($_POST["ubah"])) {
    $id = (int)$_POST["id"];
    $db->updateArtikel(
        "Artikel sudah diperbarui",
        "Pendidikan",
        "Publikasi",
        "PHP",
        "Isi artikel hasil perubahan.",
        $id
    );
    $pesan = "Proses ubah artikel selesai.";
}

if (isset($_POST["hapus"])) {
    $id = (int)$_POST["id"];
    $db->deleteArtikel($id);
    $pesan = "Proses hapus artikel selesai.";
}

$data = $db->getAllArtikel();
?>

<h2>Pengujian Database Artikel</h2>
<p><?= htmlspecialchars($pesan); ?></p>

<form method="post">
    <button type="submit" name="simpan">Tambah Artikel Uji</button>
</form>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th><th>Judul</th><th>Kategori</th>
    <th>Status</th><th>Tag</th><th>Isi</th><th>Aksi</th>
</tr>

<?php foreach ($data as $row): ?>
<tr>
    <td><?= (int)$row["id_artikel"]; ?></td>
    <td><?= htmlspecialchars($row["judul"]); ?></td>
    <td><?= htmlspecialchars($row["kategori"]); ?></td>
    <td><?= htmlspecialchars($row["status"]); ?></td>
    <td><?= htmlspecialchars($row["tag"]); ?></td>
    <td><?= htmlspecialchars($row["isi"]); ?></td>
    <td>
        <form method="post">
            <input type="hidden" name="id" value="<?= (int)$row["id_artikel"]; ?>">
            <button name="ubah">Ubah</button>
            <button name="hapus" onclick="return confirm('Hapus artikel ini?')">Hapus</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>