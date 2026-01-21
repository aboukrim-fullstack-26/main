<?php
require __DIR__ . '/db.php';

function isLocalUpload(string $path): bool { return str_starts_with($path, 'uploads/'); }

$pdo = getPDO();
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
  header('Location: admin.php');
  exit;
}

$stmt = $pdo->prepare('SELECT image FROM oeuvres WHERE id = :id');
$stmt->execute([':id' => $id]);
$row = $stmt->fetch();

$stmt = $pdo->prepare('DELETE FROM oeuvres WHERE id = :id');
$stmt->execute([':id' => $id]);

if ($row && isset($row['image']) && isLocalUpload($row['image'])) {
  $abs = __DIR__ . '/' . $row['image'];
  if (is_file($abs)) @unlink($abs);
}

header('Location: admin.php');
exit;
