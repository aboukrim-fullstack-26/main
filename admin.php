<?php
require __DIR__ . '/header.php';
require __DIR__ . '/db.php';

$pdo = getPDO();
$stmt = $pdo->query("SELECT id, titre, artiste, created_at FROM oeuvres ORDER BY created_at DESC");
$rows = $stmt->fetchAll();
?>
<section class="page-wrap admin-wrap">
  <div class="admin-head">
    <h1>Administration</h1>
    <div class="admin-actions">
      <a class="btn" href="ajouter.php">➕ Ajouter une œuvre</a>
      <a class="btn btn-ghost" href="oeuvres.php">🖼️ Galerie</a>
    </div>
  </div>

  <table class="table-admin">
    <thead>
      <tr>
        <th>Titre</th>
        <th>Artiste</th>
        <th>Date</th>
        <th style="text-align:right">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?= esc($r['titre']) ?></td>
          <td><?= esc($r['artiste']) ?></td>
          <td class="muted"><?= esc($r['created_at'] ?? '') ?></td>
          <td class="admin-actions-cell">
            <a class="action-link" href="oeuvre.php?id=<?= (int)$r['id'] ?>">👁️</a>
            <a class="action-link" href="edit.php?id=<?= (int)$r['id'] ?>">✏️</a>
            <a class="action-link danger" href="delete.php?id=<?= (int)$r['id'] ?>" onclick="return confirm('Supprimer cette œuvre ?')">🗑️</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php require __DIR__ . '/footer.php'; ?>
