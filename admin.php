<?php
require __DIR__ . '/header.php';
require __DIR__ . '/db.php';

$pdo = getPDO();

$q = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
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

$listSql = "SELECT id, titre, artiste, image, created_at FROM oeuvres $where ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($listSql);
foreach ($params as $k => $v) $stmt->bindValue($k, $v, PDO::PARAM_STR);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$oeuvres = $stmt->fetchAll();

function esc(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function buildUrl(array $overrides = []): string {
  $params = array_merge($_GET, $overrides);
  return 'admin.php?' . http_build_query($params);
}
?>
<section class="section">
  <div class="container">
    <div class="section__head">
      <div>
        <h3 class="section__title">Admin</h3>
        <p class="section__sub">Éditez ou supprimez des œuvres, recherchez, et gérez le contenu.</p>
      </div>
      <a class="btn btn--primary" href="ajouter.php">+ Nouvelle œuvre</a>
    </div>

    <div class="card">
      <div class="card__inner">
        <form method="GET" class="form" style="grid-template-columns: 1fr auto; align-items:end">
          <div class="field">
            <label for="q">Recherche</label>
            <input class="input" id="q" name="q" type="text" value="<?= esc($q) ?>" placeholder="Titre, artiste, description...">
          </div>
          <div class="actions" style="margin:0">
            <button class="btn btn--primary" type="submit">Rechercher</button>
            <a class="btn" href="admin.php">Réinitialiser</a>
          </div>
        </form>
      </div>
    </div>

    <div class="card" style="margin-top:14px">
      <div class="card__inner" style="overflow:auto">
        <table style="width:100%; border-collapse:collapse; min-width:740px">
          <thead>
            <tr style="text-align:left; color: rgba(255,255,255,.78)">
              <th style="padding:10px; border-bottom:1px solid rgba(255,255,255,.10)">Aperçu</th>
              <th style="padding:10px; border-bottom:1px solid rgba(255,255,255,.10)">Titre</th>
              <th style="padding:10px; border-bottom:1px solid rgba(255,255,255,.10)">Artiste</th>
              <th style="padding:10px; border-bottom:1px solid rgba(255,255,255,.10)">Date</th>
              <th style="padding:10px; border-bottom:1px solid rgba(255,255,255,.10)">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($oeuvres)): ?>
              <tr><td colspan="5" style="padding:14px; color: rgba(255,255,255,.72)">Aucun résultat.</td></tr>
            <?php else: ?>
              <?php foreach ($oeuvres as $o): ?>
                <tr>
                  <td style="padding:10px; border-bottom:1px solid rgba(255,255,255,.08)">
                    <img src="<?= esc($o['image']) ?>" alt="" style="width:86px; height:54px; object-fit:cover; border-radius:12px; border:1px solid rgba(255,255,255,.12)">
                  </td>
                  <td style="padding:10px; border-bottom:1px solid rgba(255,255,255,.08)"><?= esc($o['titre']) ?></td>
                  <td style="padding:10px; border-bottom:1px solid rgba(255,255,255,.08)"><?= esc($o['artiste']) ?></td>
                  <td style="padding:10px; border-bottom:1px solid rgba(255,255,255,.08); color: rgba(255,255,255,.72)"><?= esc($o['created_at'] ?? '') ?></td>
                  <td style="padding:10px; border-bottom:1px solid rgba(255,255,255,.08)">
                    <div class="actions" style="margin:0">
                      <a class="btn" href="oeuvre.php?id=<?= (int)$o['id'] ?>">Voir</a>
                      <a class="btn btn--primary" href="edit.php?id=<?= (int)$o['id'] ?>">Éditer</a>
                      <a class="btn" href="delete.php?id=<?= (int)$o['id'] ?>" onclick="return confirm('Supprimer cette œuvre ?')">Supprimer</a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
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
  </div>
</section>
<?php require __DIR__ . '/footer.php'; ?>
