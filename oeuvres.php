<?php
require __DIR__ . '/header.php';
require __DIR__ . '/db.php';

$pdo = getPDO();

$q = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 9;
$offset = ($page - 1) * $perPage;

$params = [];
$where = '';
if ($q !== '') {
  $where = 'WHERE titre LIKE :q OR artiste LIKE :q OR description LIKE :q';
  $params[':q'] = '%' . $q . '%';
}

$countSql = "SELECT COUNT(*) AS c FROM oeuvres $where";
$stmt = $pdo->prepare($countSql);
$stmt->execute($params);
$total = (int)$stmt->fetch()['c'];
$totalPages = max(1, (int)ceil($total / $perPage));

$listSql = "SELECT id, titre, artiste, image, description FROM oeuvres $where ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($listSql);
foreach ($params as $k => $v) $stmt->bindValue($k, $v, PDO::PARAM_STR);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$oeuvres = $stmt->fetchAll();

function esc(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function buildUrl(array $overrides = []): string {
  $params = array_merge($_GET, $overrides);
  return 'oeuvres.php?' . http_build_query($params);
}
?>
<section class="section">
  <div class="container">
    <div class="section__head">
      <div>
        <h3 class="section__title">Galerie</h3>
        <p class="section__sub">Découvrez les œuvres ajoutées par l’équipe.</p>
      </div>
      <a class="btn btn--primary" href="ajouter.php">+ Nouvelle œuvre</a>
    </div>

    <div class="card" style="margin-bottom:14px">
      <div class="card__inner">
        <form method="GET" class="form" style="grid-template-columns: 1fr auto; align-items:end">
          <div class="field">
            <label for="q">Recherche</label>
            <input class="input" id="q" name="q" type="text" value="<?= esc($q) ?>" placeholder="Titre, artiste, description...">
          </div>
          <div class="actions" style="margin:0">
            <button class="btn btn--primary" type="submit">Rechercher</button>
            <a class="btn" href="oeuvres.php">Réinitialiser</a>
          </div>
        </form>
      </div>
    </div>

    <?php if (empty($oeuvres)): ?>
      <div class="card">
        <div class="card__inner">
          <p class="lead" style="margin:0">Aucune œuvre trouvée.</p>
        </div>
      </div>
    <?php else: ?>
      <div class="grid">
        <?php foreach ($oeuvres as $oeuvre): ?>
          <a class="work" href="oeuvre.php?id=<?= (int)$oeuvre['id'] ?>">
            <div class="work__media">
              <img src="<?= esc($oeuvre['image']) ?>" alt="<?= esc($oeuvre['titre']) ?>">
            </div>
            <div class="work__body">
              <h4 class="work__title"><?= esc($oeuvre['titre']) ?></h4>
              <p class="work__artist"><?= esc($oeuvre['artiste']) ?></p>
              <p class="work__desc"><?= esc($oeuvre['description']) ?></p>
            </div>
          </a>
        <?php endforeach; ?>
      </div>

      <?php if ($totalPages > 1): ?>
        <div class="actions" style="margin-top:14px">
          <?php if ($page > 1): ?>
            <a class="btn" href="<?= esc(buildUrl(['page' => $page - 1])) ?>">← Précédent</a>
          <?php endif; ?>
          <span class="btn btn--ghost" style="cursor:default; border-color: rgba(255,255,255,.12); color: rgba(255,255,255,.78)">
            Page <?= (int)$page ?> / <?= (int)$totalPages ?> (<?= (int)$total ?>)
          </span>
          <?php if ($page < $totalPages): ?>
            <a class="btn" href="<?= esc(buildUrl(['page' => $page + 1])) ?>">Suivant →</a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/footer.php'; ?>
