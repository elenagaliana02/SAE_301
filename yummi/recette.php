<?php require 'includes/db.php';
$r = recette($pdo, (int)($_GET['id'] ?? 0));
if (!$r) { http_response_code(404); exit('Recette introuvable.'); }
$id = (int)$r['id_recette']; $uid = (int)($_SESSION['id'] ?? 0); $erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['commentaire'])) {
    exiger_connexion();
    $txt = trim($_POST['commentaire']);
    if (!csrf_ok()) $erreur = 'Session expirée, réessayez.';
    elseif ($txt === '' || mb_strlen($txt) > 1000) $erreur = 'Votre commentaire doit contenir entre 1 et 1000 caractères.';
    else {
        $pdo->prepare('INSERT INTO commentaire (contenu, id_utilisateur, id_recette) VALUES (?, ?, ?)')->execute([$txt, $uid, $id]);
        header("Location: recette.php?id=$id#commentaires"); exit;
    }
}
$com = commentaires($pdo, $id); $tags = tags_recette($pdo, $id);
$fav = $uid ? est_favori($pdo, $uid, $id) : false;
$titre = $r['titre_recette']; $theme = 'bleu';
require 'includes/header.php'; ?>
<article class="carte carte-recette">
  <?php if (!empty($r['image_recette'])): ?><img class="photo" src="<?= h($r['image_recette']) ?>" alt="<?= h($r['titre_recette']) ?>"><?php else: echo emplacement_image('slot-photo', 'Emplacement photo de la recette'); endif; ?>
  <div class="carte-tete"><h2><?= h($r['titre_recette']) ?></h2>
    <div class="actions">
      <button type="button" class="ico-btn" data-partager="recette.php?id=<?= $id ?>" aria-label="Partager la recette"><?= icone('partager') ?></button>
      <?php if (connecte()): ?><form method="post" action="favori.php" class="en-ligne"><?= csrf_champ() ?><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="retour" value="recette.php?id=<?= $id ?>">
        <button class="ico-btn<?= $fav ? ' actif' : '' ?>" aria-pressed="<?= $fav ? 'true' : 'false' ?>" aria-label="<?= $fav ? 'Retirer des favoris' : 'Ajouter aux favoris' ?>"><?= icone('coeur') ?></button></form>
      <?php else: ?><a class="ico-btn" href="connexion.php" aria-label="Se connecter pour ajouter aux favoris"><?= icone('coeur') ?></a><?php endif; ?>
    </div></div>
  <ul class="tags"><?php foreach ($tags as $k => $t): ?><li class="tag tag-<?= $k % 2 ? 'rose' : 'bleu' ?>"><?= h($t) ?></li><?php endforeach; ?></ul>
  <section class="ingredients"><h3 class="bangers">Ingrédients</h3><p class="meta"><?= (int)$r['nb_personnes'] ?> personnes</p>
    <ul><?php foreach (ingredients_liste($r['ingredients']) as $i): ?><li><strong><?= h($i['q']) ?></strong> <?= h($i['i']) ?></li><?php endforeach; ?></ul></section>
  <section><h3>étapes</h3><ol class="etapes"><?php foreach (lignes($r['etapes']) as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ol></section>
  <p class="auteur"><?= h($r['nom_utilisateur'] ?? '') ?></p>
</article>
<section id="commentaires" class="commentaires"><h2>Commentaires <a href="#donne-ton-avis" class="ico-btn" aria-label="Ajouter un commentaire"><?= icone('plus') ?></a></h2>
<?php if (connecte()): ?>
<form id="donne-ton-avis" method="post" class="carte"><?= csrf_champ() ?>
  <h3 class="bangers">DONNE TON AVIS</h3>
  <?php if ($erreur): ?><p class="erreur" role="alert"><?= h($erreur) ?></p><?php endif; ?>
  <label for="commentaire">Commentaire</label><textarea id="commentaire" name="commentaire" rows="5" maxlength="1000" required></textarea>
  <div class="boutons"><a class="btn btn-contour" href="recette.php?id=<?= $id ?>">Retour</a><button class="btn btn-bleu">Valider</button></div>
</form>
<?php else: ?><p><a class="lien" href="connexion.php">Connecte-toi</a> pour donner ton avis.</p><?php endif; ?>
<?php foreach ($com as $c): ?><div class="bulle"><span class="slot slot-avatar" role="img" aria-label="Emplacement avatar"></span><div><strong><?= h($c['nom_utilisateur']) ?></strong><p><?= nl2br(h($c['contenu_commentaire'])) ?></p></div></div><?php endforeach; ?>
</section>
<?php require 'includes/footer.php';
