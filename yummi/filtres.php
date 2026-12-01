<?php require 'includes/db.php';
$titre = 'Filtres'; $theme = 'sombre';
$n = max(12, min(100, (int)($_GET['n'] ?? 12)));
$mots = mots_cles($pdo, $n);
require 'includes/header.php';
barre_recherche(); ?>
<form action="resultats.php" method="get">
<fieldset class="filtres"><legend class="sr-only">Mots clés</legend>
<?php foreach ($mots as $k => $m): ?>
  <label class="filtre filtre-<?= ['rose', 'bleu', 'vert'][$k % 3] ?>"><input type="checkbox" name="mots[]" value="<?= h($m['libelle_mot_cle']) ?>"><span class="croix"><?= icone('fermer') ?></span><?= h($m['libelle_mot_cle']) ?></label>
<?php endforeach; ?>
</fieldset>
<?php if (count($mots) >= $n): ?><p class="centre"><a class="lien lien-clair" href="?n=<?= $n + 12 ?>">Afficher plus</a></p><?php endif; ?>
<p class="centre"><button class="btn btn-bleu">Valider</button></p>
</form>
<?php require 'includes/footer.php';
