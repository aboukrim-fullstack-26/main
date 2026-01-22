<?php
require __DIR__ . '/header.php';
require __DIR__ . '/db.php';
function isLocalUpload(string $path): bool { return str_starts_with($path, 'uploads/'); }

$pdo = getPDO();
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: admin.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM oeuvres WHERE id=:id");
$stmt->execute([':id' => $id]);
$oeuvre = $stmt->fetch();
if (!$oeuvre) { header('Location: admin.php'); exit; }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $titre = trim($_POST['titre'] ?? '');
  $artiste = trim($_POST['artiste'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $mode = $_POST['image_mode'] ?? 'url';

  $errors = [];
  if ($titre === '') $errors[] = "Titre vide.";
  if ($artiste === '') $errors[] = "Auteur vide.";
  if (mb_strlen($description) < 3) $errors[] = "Description inférieure à 3 caractères.";

  $image = $oeuvre['image'];

  if ($mode === 'upload') {
    if (!isset($_FILES['image_file']) || $_FILES['image_file']['error'] === UPLOAD_ERR_NO_FILE) {
      $errors[] = "Veuillez sélectionner une image à uploader.";
    } elseif ($_FILES['image_file']['error'] !== UPLOAD_ERR_OK) {
      $errors[] = "Erreur lors de l'upload.";
    } else {
      $tmp = $_FILES['image_file']['tmp_name'];
      $size = (int)($_FILES['image_file']['size'] ?? 0);
      if ($size > 5 * 1024 * 1024) $errors[] = "Image trop volumineuse (max 5MB).";

      $info = @getimagesize($tmp);
      if ($info === false) $errors[] = "Le fichier n'est pas une image valide.";
      $mime = $info['mime'] ?? '';
      $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
      ];
      if (!isset($allowed[$mime])) $errors[] = "Format non autorisé.";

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
    $url = trim($_POST['image'] ?? '');
    if ($url === '' || !filter_var($url, FILTER_VALIDATE_URL) || !str_starts_with($url, 'https://')) {
      $errors[] = "Lien image invalide (URL https://...).";
    } else {
      if (isLocalUpload($oeuvre['image'])) {
        $oldAbs = __DIR__ . '/' . $oeuvre['image'];
        if (is_file($oldAbs)) @unlink($oldAbs);
      }
      $image = $url;
    }
  }

  if (!empty($errors)) {
    $error = implode(' ', $errors);
  } else {
    $stmt = $pdo->prepare("UPDATE oeuvres SET titre=:t, artiste=:a, image=:i, description=:d WHERE id=:id");
    $stmt->execute([':t'=>$titre,':a'=>$artiste,':i'=>$image,':d'=>$description,':id'=>$id]);
    header('Location: admin.php');
    exit;
  }

  $oeuvre['titre']=$titre; $oeuvre['artiste']=$artiste; $oeuvre['description']=$description; $oeuvre['image']=$image;
}
?>
<main class="page-wrap">
  <h1>Éditer une œuvre</h1>
  <?php if ($error !== ''): ?>
    <p class="error-text"><?= esc($error) ?></p>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <div class="champ-formulaire">
      <label for="titre">Titre</label>
      <input type="text" name="titre" id="titre" value="<?= esc($oeuvre['titre']) ?>" required>
    </div>

    <div class="champ-formulaire">
      <label for="artiste">Auteur</label>
      <input type="text" name="artiste" id="artiste" value="<?= esc($oeuvre['artiste']) ?>" required>
    </div>

    <div class="champ-formulaire">
      <label>Image</label>
      <div class="actions-row">
        <label><input type="radio" name="image_mode" value="url" checked> URL</label>
        <label><input type="radio" name="image_mode" value="upload"> Upload</label>
      </div>
    </div>

    <div class="champ-formulaire">
      <label for="image">URL (https://...)</label>
      <input type="url" name="image" id="image" value="<?= isLocalUpload($oeuvre['image']) ? '' : esc($oeuvre['image']) ?>" pattern="https://.*">
    </div>

    <div class="champ-formulaire">
      <label for="image_file">Uploader une image</label>
      <input type="file" name="image_file" id="image_file" accept="image/*">
      <small>Formats: jpg/png/webp/gif — max 5MB.</small>
    </div>

    <div class="champ-formulaire">
      <label for="description">Description</label>
      <textarea name="description" id="description" minlength="3" required><?= esc($oeuvre['description']) ?></textarea>
    </div>

    <input type="submit" value="Enregistrer">
    <p class="mt-16"><a href="admin.php">← Retour admin</a></p>
  </form>
</main>

<?php require __DIR__ . '/footer.php'; ?>
