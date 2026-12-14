<?php
require "koneksi.php";

// Penghapusan hanya boleh melalui tombol Hapus (POST).
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = (int) ($_POST["id"] ?? 0);

$st = $pdo->prepare("DELETE FROM buku WHERE id = :id");
$st->execute(["id" => $id]);

header("Location: index.php?pesan=hapus");
exit;
