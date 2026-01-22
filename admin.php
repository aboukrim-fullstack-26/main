<?php
require __DIR__ . '/header.php';
require __DIR__ . '/db.php';

$pdo = getPDO();

$stmt = $pdo->query("SELECT id, titre, artiste, created_at FROM oeuvres ORDER BY created_at DESC");
$rows = $stmt->fetchAll();
?>
<main class="page-wrap">
  <h1>Admin</h1>
  <p><a href="ajouter.php">+ Ajouter une œuvre</a></p>

  <table class="table-admin">
    <thead>
      <tr>
        <th>Titre</th>
        <th>Artiste</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?= esc($r['titre']) ?></td>
          <td><?= esc($r['artiste']) ?></td>
          <td>
            <a href="edit.php?id=<?= (int)$r['id'] ?>">Éditer</a> |
            <a href="delete.php?id=<?= (int)$r['id'] ?>" onclick="return confirm('Supprimer cette œuvre ?')">Supprimer</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>
<?php require __DIR__ . '/footer.php'; ?>
