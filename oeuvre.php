<?php
require __DIR__ . '/header.php';
require __DIR__ . '/db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
  http_response_code(404);
  echo '<section class="section"><div class="container"><div class="card"><div class="card__inner"><p class="lead" style="margin:0">Œuvre introuvable.</p></div></div></div></section>';
  require __DIR__ . '/footer.php';
  exit;
}

$pdo = getPDO();
$stmt = $pdo->prepare('SELECT * FROM oeuvres WHERE id = :id');
$stmt->execute([':id' => $id]);
$oeuvre = $stmt->fetch();

if (!$oeuvre) {
  http_response_code(404);
  echo '<section class="section"><div class="container"><div class="card"><div class="card__inner"><p class="lead" style="margin:0">Œuvre introuvable.</p></div></div></div></section>';
  require __DIR__ . '/footer.php';
  exit;
}
?>
<section class="section">
  <div class="container">
    <div class="detail">
      <div class="preview">
        <img src="<?= htmlspecialchars($oeuvre['image']) ?>" alt="<?= htmlspecialchars($oeuvre['titre']) ?>">
      </div>

      <div class="panel">
        <div class="panel__inner">
          <h1 class="h2"><?= htmlspecialchars($oeuvre['titre']) ?></h1>
          <p class="meta">Par <strong><?= htmlspecialchars($oeuvre['artiste']) ?></strong></p>
          <p class="text"><?= nl2br(htmlspecialchars($oeuvre['description'])) ?></p>

          <div class="actions" style="margin-top:16px">
            <a class="btn" href="oeuvres.php">← Retour</a>
            <a class="btn btn--primary" href="ajouter.php">Ajouter une œuvre</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/footer.php'; ?>
