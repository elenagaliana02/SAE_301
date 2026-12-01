<?php require 'includes/db.php';
$titre = 'Accueil'; $titre_cache = true; $theme = 'creme';
$n = max(4, min(40, (int)($_GET['n'] ?? 4)));
$liste = recettes($pdo, [], $n);
require 'includes/header.php';
barre_recherche(); ?>
<section aria-label="Recettes"><?php foreach ($liste as $r) carte($pdo, $r); ?>
<?php if (count($liste) >= $n): ?><p class="centre"><a class="lien" href="?n=<?= $n + 4 ?>">Afficher plus</a></p><?php endif; ?></section>
<?php require 'includes/footer.php';
