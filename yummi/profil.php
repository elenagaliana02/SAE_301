<?php require 'includes/db.php';
exiger_connexion();
$themes = ['bleu', 'rose', 'vert'];
$uid = (int)$_SESSION['id']; $erreur = '';
if (isset($_GET['theme']) && in_array($_GET['theme'], $themes, true)) {
    $pdo->prepare('UPDATE utilisateur SET couleur = ? WHERE id_utilisateur = ?')->execute([$_GET['theme'], $uid]);
    header('Location: profil.php'); exit;
}
$s = $pdo->prepare('SELECT mail, photo_profil, couleur FROM utilisateur WHERE id_utilisateur = ?'); $s->execute([$uid]); $u = $s->fetch();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $f = $_FILES['photo'] ?? null;
    if (!csrf_ok()) $erreur = 'Session expirée, réessayez.';
    elseif (!$f || $f['error'] !== UPLOAD_ERR_OK) $erreur = 'Choisissez une image de 2 Mo maximum.';
    else {
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][mime_content_type($f['tmp_name'])] ?? null;
        if (!$ext || $f['size'] > 2 * 1024 * 1024) $erreur = 'La photo doit être un JPG, PNG ou WebP de 2 Mo maximum.';
        else {
            $chemin = 'uploads/' . bin2hex(random_bytes(8)) . '.' . $ext;
            if (!move_uploaded_file($f['tmp_name'], $chemin)) $erreur = 'Envoi de la photo impossible.';
            else {
                $pdo->prepare('UPDATE utilisateur SET photo_profil = ? WHERE id_utilisateur = ?')->execute([$chemin, $uid]);
                if (!empty($u['photo_profil']) && is_file($u['photo_profil'])) unlink($u['photo_profil']);   // on supprime l'ancienne
                header('Location: profil.php'); exit;
            }
        }
    }
}
$theme = in_array($u['couleur'] ?? '', $themes, true) ? $u['couleur'] : 'bleu';
$suiv = $themes[(array_search($theme, $themes) + 1) % 3];
$couleur = $theme; $theme = 'sombre';
$titre = 'Profil'; $titre_cache = true;
$liste = recettes($pdo, ['auteur' => $_SESSION['id']], 20);require 'includes/header.php'; ?>
<div class="profil profil-<?= h($couleur) ?>">
<section class="profil-tete">
  <div class="avatar-zone">
    <span class="toque"><?= icone('chef') ?></span>
    <label class="avatar-choix" for="photo" title="Changer ma photo">
      <?php if (!empty($u['photo_profil'])): ?><img class="avatar" src="<?= h($u['photo_profil']) ?>" alt="">
      <?php else: ?><span class="avatar"></span><?php endif; ?>
      <span class="sr-only">Changer ma photo de profil</span>
    </label>
    <a class="ico-btn palette" href="?theme=<?= $suiv ?>" aria-label="Changer la couleur du profil"><?= icone('palette') ?></a>
    <form id="form-photo" method="post" enctype="multipart/form-data"><?= csrf_champ() ?>
      <input class="sr-only" type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
    </form>
  </div>
  <div class="bloc bloc-identite">
    <p class="nom">Chef/fe “<?= h($_SESSION['nom'] ?? 'utilisateur') ?>”</p>
    <p class="mail"><?= h($u['mail'] ?? '') ?></p>
    <?php if ($erreur): ?><p class="erreur" role="alert"><?= h($erreur) ?></p><?php endif; ?>
  </div>
</section>
<section class="bloc" aria-labelledby="mes-recettes"><h2 id="mes-recettes">Mes recettes</h2>
<?php foreach ($liste as $r) carte($pdo, $r, 'profil'); ?>
<?php if (!$liste): ?><p class="vide">Ici s’afficheront vos futures créations culinaires !</p><?php endif; ?>
</section>
<p class="centre"><a class="lien lien-clair deconnexion" href="deconnexion.php">Se déconnecter</a></p>
</div>
<?php require 'includes/footer.php';