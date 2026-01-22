<?php
require __DIR__ . '/header.php';
require __DIR__ . '/db.php';

$pdo = getPDO();

$q = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 9;
$offset = ($page - 1) * $perPage;

$where = '';
$params = [];
if ($q !== '') {
  $where = "WHERE titre LIKE :q OR artiste LIKE :q OR description LIKE :q";
  $params[':q'] = '%' . $q . '%';
}

$stmt = $pdo->prepare("SELECT COUNT(*) AS c FROM oeuvres $where");
$stmt->execute($params);
$total = (int)$stmt->fetch()['c'];
$totalPages = max(1, (int)ceil($total / $perPage));

$sql = "SELECT id, titre, artiste, image FROM oeuvres $where ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) $stmt->bindValue($k, $v, PDO::PARAM_STR);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$oeuvres = $stmt->fetchAll();

function buildUrl(array $overrides = []): string {
  $p = array_merge($_GET, $overrides);
  return 'oeuvres.php?' . http_build_query($p);
}
?>
<div class="page-wrap">
  <form method="GET" class="actions">
    <input type="text" name="q" placeholder="Rechercher (titre, artiste...)" value="<?= esc($q) ?>" class="search-input">
    <button type="submit" class="btn-primary">Rechercher</button>
    <a href="oeuvres.php" class="btn-link">Reset</a>
    <a href="ajouter.php" class="btn-link">+ Ajouter</a>
  </form>
</div>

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

<?php if ($totalPages > 1): ?>
  <div class="pagination">
    <?php if ($page > 1): ?>
      <a href="<?= esc(buildUrl(['page' => $page - 1])) ?>">← Précédent</a>
    <?php endif; ?>
    <span>Page <?= (int)$page ?> / <?= (int)$totalPages ?></span>
    <?php if ($page < $totalPages): ?>
      <a href="<?= esc(buildUrl(['page' => $page + 1])) ?>">Suivant →</a>
    <?php endif; ?>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/footer.php'; ?>
