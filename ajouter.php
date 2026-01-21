<?php require __DIR__ . '/header.php'; ?>

<section class="section">
  <div class="container">
    <div class="card">
      <div class="card__inner">
        <span class="kicker">Ajouter une nouvelle œuvre</span>
        <h1 class="h1" style="margin-top:10px">Nouvelle création</h1>
        <p class="lead">Choisissez une image via <strong>URL</strong> ou via <strong>upload</strong>. L’œuvre sera visible immédiatement sur la galerie.</p>

        <?php if (!empty($_GET['error'])): ?>
          <div class="alert" style="margin-top:14px"><?= htmlspecialchars($_GET['error']) ?></div>
        <?php endif; ?>

        <form class="form" action="traitement.php" method="POST" enctype="multipart/form-data" style="margin-top:16px">
          <div class="field">
            <label for="titre">Nom de l’œuvre</label>
            <input class="input" id="titre" name="titre" type="text" required>
          </div>

          <div class="field">
            <label for="artiste">Nom de l’artiste</label>
            <input class="input" id="artiste" name="artiste" type="text" required>
          </div>

          <div class="field">
            <label>Image</label>
            <div style="display:flex; gap:10px; flex-wrap:wrap">
              <label class="btn btn--ghost" style="cursor:pointer">
                <input type="radio" name="image_mode" value="url" checked style="margin-right:8px"> URL
              </label>
              <label class="btn btn--ghost" style="cursor:pointer">
                <input type="radio" name="image_mode" value="upload" style="margin-right:8px"> Upload
              </label>
            </div>
          </div>

          <div class="field" id="urlField">
            <label for="image">Lien vers la photo (URL)</label>
            <input class="input" id="image" name="image" type="url" placeholder="https://..." >
          </div>

          <div class="field" id="fileField">
            <label for="image_file">Uploader une image</label>
            <input class="input" id="image_file" name="image_file" type="file" accept="image/*">
            <p class="small" style="margin:8px 0 0; color: rgba(255,255,255,.65)">Formats: jpg, png, webp, gif — max 5MB.</p>
          </div>

          <div class="field">
            <label for="description">Description</label>
            <textarea class="textarea" id="description" name="description" required></textarea>
          </div>

          <div class="actions">
            <button class="btn btn--primary" type="submit">Publier l’œuvre</button>
            <a class="btn btn--ghost" href="oeuvres.php">Annuler</a>
          </div>
        </form>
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
    document.getElementById('image').required = (mode === 'url');
    document.getElementById('image_file').required = (mode === 'upload');
  }
  radios.forEach(r => r.addEventListener('change', sync));
  sync();
})();
</script>

<?php require __DIR__ . '/footer.php'; ?>
