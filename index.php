<?php
require __DIR__ . '/header.php';
require __DIR__ . '/db.php';

$pdo = getPDO();
$stmt = $pdo->query("SELECT id, titre, artiste, image FROM oeuvres ORDER BY created_at DESC LIMIT 6");
$oeuvres = $stmt->fetchAll();
?>
<div id="liste-oeuvres">
  <?php foreach($oeuvres as $oeuvre): ?>
    <article class="oeuvre">
      <a href="oeuvre.php?id=<?= (int)$oeuvre['id'] ?>">
        <img src="<?= esc($oeuvre['image']) ?>" alt="<?= esc($oeuvre['titre']) ?>">
        <h2><?= esc($oeuvre['titre']) ?></h2>
        <p class="description"><?= esc($oeuvre['artiste']) ?></p>
      </a>
    </article>
  <?php endforeach; ?>
</div>

<p class="center">
  <a href="oeuvres.php" class="btn-link">Voir toutes les œuvres →</a>
</p>

<?php require __DIR__ . '/footer.php'; ?>
