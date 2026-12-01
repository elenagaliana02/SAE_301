<?php require 'includes/db.php';
exiger_connexion();
$titre = 'Favoris'; $theme = 'rose';
$n = max(4, min(40, (int)($_GET['n'] ?? 4)));
$liste = recettes($pdo, ['favoris_de' => $_SESSION['id']], $n);
require 'includes/header.php';
barre_recherche(); ?>
<section aria-label="Mes favoris"><?php foreach ($liste as $r) carte($pdo, $r, 'favoris'); ?>
<?php if (!$liste): ?><p class="centre">Aucun favori pour le moment.</p><?php endif; ?>
<?php if (count($liste) >= $n): ?><p class="centre"><a class="lien lien-clair" href="?n=<?= $n + 4 ?>">Afficher plus</a></p><?php endif; ?></section>
<?php require 'includes/footer.php';
