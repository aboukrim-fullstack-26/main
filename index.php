<?php require __DIR__ . '/header.php'; ?>
<section class="hero">
  <div class="container hero__grid">
    <div class="card">
      <div class="card__inner">
        <span class="kicker">Galerie d’art contemporain</span>
        <h1 class="h1">The ArtBox</h1>
        <p class="lead">
          Une sélection d’œuvres, mise à jour facilement par l’équipe via un formulaire.
          Ajoutez une œuvre en quelques secondes, sans modifier le code.
        </p>
        <div class="actions">
          <a class="btn btn--primary" href="oeuvres.php">Voir la galerie</a>
          <a class="btn" href="ajouter.php">Ajouter une œuvre</a>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card__inner">
        <div class="stats">
          <div class="stat">
            <div class="stat__label">Design</div>
            <div class="stat__value">Moderne</div>
          </div>
          <div class="stat">
            <div class="stat__label">Gestion</div>
            <div class="stat__value">Via formulaire</div>
          </div>
          <div class="stat">
            <div class="stat__label">Responsive</div>
            <div class="stat__value">Mobile OK</div>
          </div>
          <div class="stat">
            <div class="stat__label">Base de données</div>
            <div class="stat__value">MySQL + PDO</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section__head">
      <div>
        <h3 class="section__title">Commencer</h3>
        <p class="section__sub">Importez la base, puis ajoutez vos premières œuvres.</p>
      </div>
      <a class="btn btn--primary" href="ajouter.php">+ Nouvelle œuvre</a>
    </div>

    <div class="card">
      <div class="card__inner">
        <p class="lead" style="margin:0">
          Vous trouverez un fichier <strong>database.sql</strong> à importer dans MySQL, ainsi qu’un fichier
          <strong>config.php</strong> à compléter avec vos identifiants.
        </p>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/footer.php'; ?>
