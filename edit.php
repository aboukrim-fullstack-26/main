<?php
require __DIR__ . '/header.php';
require __DIR__ . '/db.php';

function esc(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function isLocalUpload(string $path): bool { return str_starts_with($path, 'uploads/'); }

$pdo = getPDO();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
  http_response_code(404);
  echo '<section class="section"><div class="container"><div class="card"><div class="card__inner"><p class="lead" style="margin:0">Œuvre introuvable.</p></div></div></div></section>';
  require __DIR__ . '/footer.php';
  exit;
}

$stmt = $pdo->prepare('SELECT * FROM oeuvres WHERE id = :id');
$stmt->execute([':id' => $id]);
$oeuvre = $stmt->fetch();
if (!$oeuvre) {
  http_response_code(404);
  echo '<section class="section"><div class="container"><div class="card"><div class="card__inner"><p class="lead" style="margin:0">Œuvre introuvable.</p></div></div></div></section>';
  require __DIR__ . '/footer.php';
  exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $titre = trim($_POST['titre'] ?? '');
  $artiste = trim($_POST['artiste'] ?? '');
  $description = trim($_POST['description'] ?? '');

  $mode = $_POST['image_mode'] ?? 'url';
  $image = $oeuvre['image'];

  $errors = [];
  if ($titre === '') $errors[] = "Le nom de l'œuvre est obligatoire.";
  if ($artiste === '') $errors[] = "Le nom de l'artiste est obligatoire.";
  if ($description === '') $errors[] = "La description est obligatoire.";

  if ($mode === 'upload') {
    if (!isset($_FILES['image_file']) || $_FILES['image_file']['error'] === UPLOAD_ERR_NO_FILE) {
      $errors[] = "Veuillez sélectionner une image à uploader (ou repasser en mode URL).";
    } elseif ($_FILES['image_file']['error'] !== UPLOAD_ERR_OK) {
      $errors[] = "Erreur lors de l'upload.";
    } else {
      $tmp = $_FILES['image_file']['tmp_name'];
      $size = (int)$_FILES['image_file']['size'];
      if ($size > 5 * 1024 * 1024) $errors[] = "Image trop volumineuse (max 5MB).";

      $info = @getimagesize($tmp);
      if ($info === false) $errors[] = "Le fichier n'est pas une image valide.";
      $mime = $info['mime'] ?? '';

      $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
      ];
      if (!isset($allowed[$mime])) $errors[] = "Format non autorisé (jpg, png, webp, gif).";

      if (empty($errors)) {
        $ext = $allowed[$mime];
        $name = 'artbox_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        $destRel = 'uploads/' . $name;
        $destAbs = __DIR__ . '/' . $destRel;

        if (!move_uploaded_file($tmp, $destAbs)) {
          $errors[] = "Impossible d'enregistrer l'image uploadée.";
        } else {
          if (isLocalUpload($oeuvre['image'])) {
            $oldAbs = __DIR__ . '/' . $oeuvre['image'];
            if (is_file($oldAbs)) @unlink($oldAbs);
          }
          $image = $destRel;
        }
      }
    }
  } else {
    $imageUrl = trim($_POST['image_url'] ?? '');
    if ($imageUrl === '' || !filter_var($imageUrl, FILTER_VALIDATE_URL)) {
      $errors[] = "Le lien vers la photo doit être une URL valide.";
    } else {
      if (isLocalUpload($oeuvre['image'])) {
        $oldAbs = __DIR__ . '/' . $oeuvre['image'];
        if (is_file($oldAbs)) @unlink($oldAbs);
      }
      $image = $imageUrl;
    }
  }

  if (!empty($errors)) {
    $error = implode(' ', $errors);
  } else {
    $stmt = $pdo->prepare('UPDATE oeuvres SET titre=:titre, artiste=:artiste, image=:image, description=:description WHERE id=:id');
    $stmt->execute([
      ':titre' => $titre,
      ':artiste' => $artiste,
      ':image' => $image,
      ':description' => $description,
      ':id' => $id,
    ]);
    header('Location: admin.php');
    exit;
  }

  $oeuvre['titre'] = $titre;
  $oeuvre['artiste'] = $artiste;
  $oeuvre['description'] = $description;
  $oeuvre['image'] = $image;
}

$isUpload = str_starts_with($oeuvre['image'], 'uploads/');
?>
<section class="section">
  <div class="container">
    <div class="section__head">
      <div>
        <h3 class="section__title">Éditer une œuvre</h3>
        <p class="section__sub">Modifiez les informations, changez l’image (URL ou upload), puis enregistrez.</p>
      </div>
      <a class="btn" href="admin.php">← Retour admin</a>
    </div>

    <div class="detail">
      <div class="preview">
        <img src="<?= esc($oeuvre['image']) ?>" alt="<?= esc($oeuvre['titre']) ?>">
      </div>

      <div class="panel">
        <div class="panel__inner">
          <?php if ($error !== ''): ?>
            <div class="alert" style="margin-bottom:12px"><?= esc($error) ?></div>
          <?php endif; ?>

          <form class="form" method="POST" enctype="multipart/form-data">
            <div class="field">
              <label for="titre">Nom de l’œuvre</label>
              <input class="input" id="titre" name="titre" type="text" required value="<?= esc($oeuvre['titre']) ?>">
            </div>

            <div class="field">
              <label for="artiste">Nom de l’artiste</label>
              <input class="input" id="artiste" name="artiste" type="text" required value="<?= esc($oeuvre['artiste']) ?>">
            </div>

            <div class="field">
              <label>Image</label>
              <div style="display:flex; gap:10px; flex-wrap:wrap">
                <label class="btn btn--ghost" style="cursor:pointer">
                  <input type="radio" name="image_mode" value="url" <?= $isUpload ? '' : 'checked' ?> style="margin-right:8px"> URL
                </label>
                <label class="btn btn--ghost" style="cursor:pointer">
                  <input type="radio" name="image_mode" value="upload" <?= $isUpload ? 'checked' : '' ?> style="margin-right:8px"> Upload
                </label>
              </div>
            </div>

            <div class="field" id="urlField">
              <label for="image_url">Lien vers la photo (URL)</label>
              <input class="input" id="image_url" name="image_url" type="url" value="<?= $isUpload ? '' : esc($oeuvre['image']) ?>" placeholder="https://...">
            </div>

            <div class="field" id="fileField">
              <label for="image_file">Uploader une image</label>
              <input class="input" id="image_file" name="image_file" type="file" accept="image/*">
              <p class="small" style="margin:8px 0 0; color: rgba(255,255,255,.65)">Formats: jpg, png, webp, gif — max 5MB.</p>
            </div>

            <div class="field">
              <label for="description">Description</label>
              <textarea class="textarea" id="description" name="description" required><?= esc($oeuvre['description']) ?></textarea>
            </div>

            <div class="actions">
              <button class="btn btn--primary" type="submit">Enregistrer</button>
              <a class="btn" href="admin.php">Annuler</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
(function(){
  const urlField = document.getElementById('urlField');
  const fileField = document.getElementById('fileField');
  const radios = document.querySelectorAll('input[name="image_mode"]');
  function sync(){
    const mode = document.querySelector('input[name="image_mode"]:checked')?.value || 'url';
    urlField.style.display = (mode === 'url') ? 'block' : 'none';
    fileField.style.display = (mode === 'upload') ? 'block' : 'none';
  }
  radios.forEach(r => r.addEventListener('change', sync));
  sync();
})();
</script>

<?php require __DIR__ . '/footer.php'; ?>
