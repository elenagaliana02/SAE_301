<?php 
require 'includes/db.php';

$titre = 'Recherche'; $theme = 'creme';
$cats = categories($pdo);
$grands = [
  'sans gluten' => ['SANS GLUTEN', 'icon-gluten.svg'], 
  'sans sucre' => ['SANS SUCRE', 'icon-sugar.svg'], 
  'vegan' => ['VEGAN', 'icon-pet.svg'], 
  'sans crustacé' => ['SANS CRUSTACÉ', 'icon-shrimp.svg']
  ];
require 'includes/header.php'; 
?>

<!--La barre de recherche-->
<form class="barre barre-rose" action="resultats.php" method="get" role="search">
  <div class="champ">
  <button type="submit" class="btn-loupe" aria-label="Lancer la recherche"><img class="ico" src="assets/img/icons/search-little-green.svg" alt=""></button>
  <label class="sr-only" for="q">Rechercher une recette</label>
  <input type="search" id="q" name="q" placeholder="Rechercher">
  </div>
</form>

<ul class="chips">
<?php foreach ($cats as $k => $c): ?><li><a class="chip chip-<?= ['vert', 'bleu', 'rose'][$k % 3] ?>" href="resultats.php?cat=<?= (int)$c['id_categorie'] ?>"><?= h($c['libelle_categorie']) ?></a></li><?php endforeach; ?>
</ul>
<ul class="grands-tags">
<?php foreach ($grands as $mot => [$lib, $fic]): ?>
  <li><a class="carte grand-tag" href="resultats.php?mot=<?= urlencode($mot) ?>"><img class="icon-tag" src="assets/img/icons/<?= h($fic) ?>" alt="">
  <span class="bangers"><?= h($lib) ?></span></a></li>
<?php endforeach; ?>
</ul>

<?php require 'includes/footer.php';
