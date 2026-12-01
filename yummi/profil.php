<?php require 'includes/db.php';
exiger_connexion();
$themes = ['bleu', 'rose', 'vert'];
if (isset($_GET['theme']) && in_array($_GET['theme'], $themes, true)) { setcookie('theme', $_GET['theme'], time() + 31536000, '/'); header('Location: profil.php'); exit; }
$theme = in_array($_COOKIE['theme'] ?? '', $themes, true) ? $_COOKIE['theme'] : 'bleu';
$suiv = $themes[(array_search($theme, $themes) + 1) % 3];
$titre = 'Profil'; $titre_cache = true;
$liste = recettes($pdo, ['auteur' => $_SESSION['id']], 20);
require 'includes/header.php'; ?>
<section class="profil-tete">
  <span class="slot slot-avatar-grand" role="img" aria-label="Emplacement photo de profil"></span>
  <a class="ico-btn palette" href="?theme=<?= $suiv ?>" aria-label="Changer la couleur du profil"><?= icone('palette') ?></a>
  <p class="bangers">Chef/fe “<?= h($_SESSION['nom'] ?? 'utilisateur') ?>”</p>
</section>
<section aria-labelledby="mes-recettes"><h2 id="mes-recettes">Mes recettes</h2>
<?php foreach ($liste as $r) carte($pdo, $r, 'profil'); ?>
<?php if (!$liste): ?><p><a class="lien lien-clair" href="ajouter.php">Ajoute ta première recette</a></p><?php endif; ?>
<p class="centre"><a class="lien lien-clair" href="deconnexion.php">Se déconnecter</a></p></section>
<?php require 'includes/footer.php';
