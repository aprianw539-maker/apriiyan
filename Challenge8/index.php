<?php
require "koneksi.php";

// Mengambil semua buku dari database.
$buku = $pdo->query("SELECT * FROM buku ORDER BY id")->fetchAll();

// Pesan setelah tambah, edit, atau hapus.
$daftarPesan = [
    "tambah" => "Buku berhasil ditambahkan.",
    "edit"   => "Buku berhasil diubah.",
    "hapus"  => "Buku berhasil dihapus.",
];
$pesan = $daftarPesan[$_GET["pesan"] ?? ""] ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Daftar Buku</h1>

    <?php if ($pesan !== ""): ?>
        <p class="sukses"><?= e($pesan) ?></p>
    <?php endif; ?>

    <p><a class="tombol" href="tambah.php">+ Tambah Buku</a></p>

    <table>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Tahun</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($buku as $no => $b): ?>
            <tr>
                <td><?= $no + 1 ?></td>
                <td><?= e($b["judul"]) ?></td>
                <td><?= e($b["penulis"]) ?></td>
                <td><?= e($b["tahun"]) ?></td>
                <td><?= e($b["stok"]) ?></td>
                <td>
                    <a href="edit.php?id=<?= (int) $b["id"] ?>">Edit</a>
                    <form action="hapus.php" method="post" class="inline"
                          onsubmit="return confirm('Yakin menghapus buku ini?')">
                        <input type="hidden" name="id" value="<?= (int) $b["id"] ?>">
                        <button type="submit" class="hapus">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>

        <?php if (count($buku) === 0): ?>
            <tr><td colspan="6">Belum ada data.</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>
