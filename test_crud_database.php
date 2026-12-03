<?php
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();

    echo "<h2>Pengujian Class Database</h2>";

    // 1. Menambahkan data
    $nama = "Andi OOP";
    $email = "andi.oop@example.com";

    $tambah = $db->insertUser($nama, $email);

    if ($tambah) {
        echo "<p>Data berhasil ditambahkan.</p>";
    } else {
        echo "<p>Data gagal ditambahkan.</p>";
    }

    // 2. Membaca seluruh data
    echo "<h3>Daftar Data Pengguna</h3>";

    $users = $db->getAllUsers();

    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>ID</th><th>Nama</th><th>Email</th></tr>";

    foreach ($users as $user) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($user["id"]) . "</td>";
        echo "<td>" . htmlspecialchars($user["nama"]) . "</td>";
        echo "<td>" . htmlspecialchars($user["email"]) . "</td>";
        echo "</tr>";
    }

    echo "</table>";

    // 3. Menghapus data pengujian
    $result = $db->query(
        "SELECT id FROM users WHERE email = 'andi.oop@example.com'"
    );

    $data = $result->fetch_assoc();

    if ($data) {
        $hapus = $db->deleteUser($data["id"]);

        if ($hapus) {
            echo "<p>Data pengujian berhasil dihapus.</p>";
        } else {
            echo "<p>Data pengujian gagal dihapus.</p>";
        }
    }

    $db->close();

} catch (Throwable $e) {
    echo "Terjadi kesalahan: " .
        htmlspecialchars($e->getMessage());
}
?>