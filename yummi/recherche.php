<?php require 'includes/db.php';
$titre = 'Recherche'; $theme = 'creme';
$cats = categories($pdo);
$grands = ['sans gluten' => 'SANS GLUTEN', 'sans sucre' => 'SANS SUCRE', 'vegan' => 'VEGAN', 'sans crustacé' => 'SANS CRUSTACÉ'];
require 'includes/header.php'; ?>
<form class="barre barre-rose" action="resultats.php" method="get" role="search">
  <label class="sr-only" for="q">Rechercher une recette</label>
  <input type="search" id="q" name="q" placeholder="Rechercher">
  <button type="submit" class="btn-loupe" aria-label="Lancer la recherche"><?= icone('loupe') ?></button>
</form>
<ul class="chips">
<?php foreach ($cats as $k => $c): ?><li><a class="chip chip-<?= ['vert', 'bleu', 'rose'][$k % 3] ?>" href="resultats.php?cat=<?= (int)$c['id_categorie'] ?>"><?= h($c['libelle_categorie']) ?></a></li><?php endforeach; ?>
</ul>
<ul class="grands-tags">
<?php foreach ($grands as $mot => $lib): ?>
  <li><a class="carte grand-tag" href="resultats.php?mot=<?= urlencode($mot) ?>"><span class="slot slot-icone" role="img" aria-label="Emplacement icône <?= h($lib) ?>"></span><span class="bangers"><?= h($lib) ?></span></a></li>
<?php endforeach; ?>
</ul>
<?php require 'includes/footer.php';
