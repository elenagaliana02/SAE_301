<?php require 'includes/db.php';
$titre = 'Résultat'; $theme = 'vert';
$f = ['q' => trim($_GET['q'] ?? ''), 'cat' => (int)($_GET['cat'] ?? 0), 'mots' => array_filter(array_map('trim', (array)($_GET['mots'] ?? [])))];
if (!empty($_GET['mot'])) $f['mots'][] = trim($_GET['mot']);
$n = max(4, min(40, (int)($_GET['n'] ?? 4)));
$liste = recettes($pdo, $f, $n);
$qs = $_GET; unset($qs['n']);
require 'includes/header.php';
barre_recherche($f['q']); ?>
<section aria-label="Résultats">
<?php foreach ($liste as $r) carte($pdo, $r, 'resultat'); ?>
<?php if (!$liste): ?><p class="centre">Aucune recette trouvée.</p><?php endif; ?>
<?php if (count($liste) >= $n): ?><p class="centre"><a class="lien" href="?<?= h(http_build_query($qs + ['n' => $n + 4])) ?>">Afficher plus</a></p><?php endif; ?>
</section>
<?php require 'includes/footer.php';
