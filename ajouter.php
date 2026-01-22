<?php require __DIR__ . '/header.php'; ?>
<?php
require __DIR__ . '/db.php';
$error = trim($_GET['error'] ?? '');
?>
<?php if ($error !== ''): ?>
  <p class="error-text"><?= esc($error) ?></p>
<?php endif; ?>

<form action="traitement.php" method="POST" enctype="multipart/form-data">
  <div class="champ-formulaire">
    <label for="titre">Titre de l'œuvre</label>
    <input type="text" name="titre" id="titre" required>
  </div>
  <div class="champ-formulaire">
    <label for="artiste">Auteur de l'œuvre</label>
    <input type="text" name="artiste" id="artiste" required>
  </div>

  <div class="champ-formulaire">
    <label>Image</label>
    <div class="actions-row">
      <label><input type="radio" name="image_mode" value="url" checked> URL</label>
      <label><input type="radio" name="image_mode" value="upload"> Upload</label>
    </div>
  </div>

  <div class="champ-formulaire" id="urlField">
    <label for="image">URL de l'image (https://...)</label>
    <input type="url" name="image" id="image" placeholder="https://..." pattern="https://.*">
  </div>

  <div class="champ-formulaire" id="fileField">
    <label for="image_file">Uploader une image</label>
    <input type="file" name="image_file" id="image_file" accept="image/*">
    <small>Formats: jpg/png/webp/gif — max 5MB.</small>
  </div>

  <div class="champ-formulaire">
    <label for="description">Description</label>
    <textarea name="description" id="description" minlength="3" required></textarea>
  </div>

  <input type="submit" value="Valider" name="submit">
</form>

<script>
(function(){
  const urlField = document.getElementById('urlField');
  const fileField = document.getElementById('fileField');
  const radios = document.querySelectorAll('input[name="image_mode"]');
  function sync(){
    const mode = document.querySelector('input[name="image_mode"]:checked')?.value || 'url';
    urlField.style.display = (mode === 'url') ? 'block' : 'none';
    fileField.style.display = (mode === 'upload') ? 'block' : 'none';
    document.getElementById('image').required = (mode === 'url');
    document.getElementById('image_file').required = (mode === 'upload');
  }
  radios.forEach(r => r.addEventListener('change', sync));
  sync();
})();
</script>

<?php require __DIR__ . '/footer.php'; ?>
