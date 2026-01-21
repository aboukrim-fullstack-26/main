<?php
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ajouter.php');
    exit;
}

$titre = trim($_POST['titre'] ?? '');
$artiste = trim($_POST['artiste'] ?? '');
$description = trim($_POST['description'] ?? '');
$mode = $_POST['image_mode'] ?? 'url';

$errors = [];
if ($titre === '') $errors[] = "Le nom de l'œuvre est obligatoire.";
if ($artiste === '') $errors[] = "Le nom de l'artiste est obligatoire.";
if ($description === '') $errors[] = "La description est obligatoire.";

$image = '';

if ($mode === 'upload') {
    if (!isset($_FILES['image_file']) || $_FILES['image_file']['error'] === UPLOAD_ERR_NO_FILE) {
        $errors[] = "Veuillez sélectionner une image à uploader.";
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
          'image/png'  => 'png',
          'image/webp' => 'webp',
          'image/gif'  => 'gif',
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
                $image = $destRel;
            }
        }
    }
} else {
    $url = trim($_POST['image'] ?? '');
    if ($url === '' || !filter_var($url, FILTER_VALIDATE_URL)) {
        $errors[] = "Le lien vers la photo doit être une URL valide.";
    } else {
        $image = $url;
    }
}

if (!empty($errors)) {
    header('Location: ajouter.php?error=' . urlencode(implode(' ', $errors)));
    exit;
}

$pdo = getPDO();
$stmt = $pdo->prepare('
    INSERT INTO oeuvres (titre, artiste, image, description)
    VALUES (:titre, :artiste, :image, :description)
');
$stmt->execute([
    ':titre' => $titre,
    ':artiste' => $artiste,
    ':image' => $image,
    ':description' => $description,
]);

$id = (int)$pdo->lastInsertId();
header('Location: oeuvre.php?id=' . $id);
exit;
