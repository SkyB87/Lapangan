<?php
$pdo = new PDO(
  "mysql:host=localhost;dbname=nama_database;charset=utf8mb4",
  "root",
  "",
  [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$stmt = $pdo->prepare("UPDATE users SET nama = ? WHERE id = ?");
$stmt->execute(["Nama Baru", 1]);

echo "Data berhasil diperbarui";
