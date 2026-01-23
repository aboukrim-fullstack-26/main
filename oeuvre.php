<?php
require __DIR__ . '/header.php';
require __DIR__ . '/db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
  header('Location: index.php');
  exit;
}

$pdo = getPDO();
$stmt = $pdo->prepare("SELECT id, titre, artiste, image, description FROM oeuvres WHERE id = :id");
$stmt->execute([':id' => $id]);
$oeuvre = $stmt->fetch();

if (!$oeuvre) {
  echo '<main class="page-wrap">';
  echo '<h1>Œuvre introuvable</h1>';
  echo '<p>Cette œuvre n\'existe pas (ou a été supprimée).</p>';
  echo '<p><a href="index.php">Retour à l\'accueil</a></p>';
  echo '</main>';
  require __DIR__ . '/footer.php';
  exit;
}
?>
<article id="detail-oeuvre">
  <div id="conteneur-img-oeuvre">
    <img src="<?= esc($oeuvre['image']) ?>" alt="<?= esc($oeuvre['titre']) ?>">
  </div>

  <div id="conteneur-infos-oeuvre">
    <h1><?= esc($oeuvre['titre']) ?></h1>
    <p class="description"><?= esc($oeuvre['artiste']) ?></p>
    <p><?= nl2br(esc($oeuvre['description'])) ?></p>

    <p class="mt-24">
      <a href="oeuvres.php">← Retour à la galerie</a>
    </p>
  </div>
</article>

<?php require __DIR__ . '/footer.php'; ?>
