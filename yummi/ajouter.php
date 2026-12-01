<?php require 'includes/db.php';
exiger_connexion();
$titre = 'Ajouter une recette'; $titre_cache = true; $theme = 'creme';
$mots = mots_cles($pdo); $erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $t = trim($_POST['titre'] ?? ''); $nb = max(1, (int)($_POST['nb'] ?? 4)); 
    $ing = []; foreach ((array)($_POST['ing'] ?? []) as $k => $i) { $i = trim($i); $q = trim($_POST['qte'][$k] ?? ''); if ($i !== '') $ing[] = str_replace(['|', "\n"], ' ', $q) . '|' . str_replace("\n", ' ', $i); }
    $et = array_filter(array_map('trim', (array)($_POST['etape'] ?? [])), 'strlen');
    if (!csrf_ok()) $erreurs[] = 'Session expirée, réessayez.';
    if ($t === '' || mb_strlen($t) > 50) $erreurs[] = 'Ajoutez un titre (50 caractères maximum).';
    if (!$ing) $erreurs[] = 'Indiquez au moins un ingrédient.';
    if (!$et) $erreurs[] = 'Indiquez au moins une étape.';
    $img = null;
    if (!empty($_FILES['image']['tmp_name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][mime_content_type($_FILES['image']['tmp_name'])] ?? null;
        if (!$ext || $_FILES['image']['size'] > 3 * 1024 * 1024) $erreurs[] = 'L’image doit être un JPG, PNG ou WebP de 3 Mo maximum.';
        else { $nom = 'uploads/' . bin2hex(random_bytes(8)) . '.' . $ext; if (!move_uploaded_file($_FILES['image']['tmp_name'], $nom)) $erreurs[] = 'Envoi de l’image impossible.'; else $img = $nom; }
    }
    if (!$erreurs) {
        $pdo->prepare('INSERT INTO recette (nom_recette, `quantité_ingredients`, ingredients, `étapes`, photo_recette, id_utilisateur) VALUES (?,?,?,?,?,?)')
            ->execute([$t, $nb, implode("\n", $ing), implode("\n", $et), $img, $_SESSION['id']]);
        $id = (int)$pdo->lastInsertId();
        foreach ((array)($_POST['mots'] ?? []) as $m) $pdo->prepare('INSERT INTO posseder (id_recette, id_motcle) VALUES (?, ?)')->execute([$id, (int)$m]);
        header("Location: recette.php?id=$id"); exit;
    }
}
require 'includes/header.php'; ?>
<?php if ($erreurs): ?><div class="erreur" role="alert"><ul><?php foreach ($erreurs as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form id="form-ajout" method="post" enctype="multipart/form-data" novalidate>
<?= csrf_champ() ?>
<p class="sr-only" id="etat-etape" aria-live="polite"></p>

<section class="etape carte" data-etape="1"><label for="titre">Ajoutez un titre:</label>
  <input id="titre" name="titre" maxlength="50" placeholder="ex: Tarte aux pommes" value="<?= h($_POST['titre'] ?? '') ?>" required>
  <label for="nb">Nombre de personnes</label><input id="nb" name="nb" type="number" min="1" max="50" value="<?= (int)($_POST['nb'] ?? 4) ?>"></section>

<section class="etape carte" data-etape="2"><h2>Quels sont les ingrédients utilisés ?</h2>
  <div class="grille-ing" id="liste-ing"><span class="bangers" id="h-q">Quantité</span><span class="bangers" id="h-i">Ingrédients</span>
  <?php for ($k = 0; $k < 4; $k++): ?><input name="qte[]" aria-labelledby="h-q" aria-label="Quantité <?= $k + 1 ?>"><input name="ing[]" aria-label="Ingrédient <?= $k + 1 ?>"><?php endfor; ?></div>
  <button type="button" class="btn btn-contour" id="plus-ing"><?= icone('plus') ?> Ajouter un ingrédient</button></section>

<section class="etape carte" data-etape="3"><h2>Indiquez les étapes</h2>
  <?php for ($k = 0; $k < 4; $k++): ?><label class="sr-only" for="et<?= $k ?>">Étape <?= $k + 1 ?></label><input id="et<?= $k ?>" name="etape[]" placeholder="Étape <?= $k + 1 ?>"><?php endfor; ?></section>

<section class="etape carte" data-etape="4"><h2>Ajouter vos mot clés</h2>
  <label class="sr-only" for="rech-mot">Rechercher un mot clé</label><input type="search" id="rech-mot" placeholder="Recherche">
  <div class="filtres filtres-clair"><?php foreach ($mots as $k => $m): ?><label class="filtre filtre-<?= ['bleu', 'rose', 'vert'][$k % 3] ?>" data-mot="<?= h(mb_strtolower($m['libelle_mot_cle'])) ?>"><input type="checkbox" name="mots[]" value="<?= (int)$m['id_mot_cle'] ?>"><span class="croix"><?= icone('fermer') ?></span><?= h($m['libelle_mot_cle']) ?></label><?php endforeach; ?></div></section>

<section class="etape carte" data-etape="5"><h2>Ajouter votre image :</h2>
  <?= emplacement_image('slot-photo', 'Emplacement aperçu image') ?>
  <label for="image">Choisir une image (JPG, PNG, WebP – 3 Mo max)</label><input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"></section>

<section class="etape" data-etape="6"><h2 class="bangers">Aperçu</h2>
  <article class="carte carte-recette"><?= emplacement_image('slot-photo', 'Emplacement photo') ?>
  <h3 id="ap-titre">TITRE RECETTE</h3><ul class="tags" id="ap-mots"></ul>
  <section class="ingredients"><h3 class="bangers">Ingrédients</h3><ul id="ap-ing"></ul></section>
  <h3>étapes</h3><ol class="etapes" id="ap-etapes"></ol></article>
  <p class="centre"><a class="lien" href="ajouter.php">Créer une autre recette</a></p></section>

<div class="boutons" id="nav-etapes"><button type="button" class="btn btn-contour" id="retour">Retour</button><button type="button" class="btn btn-bleu" id="suivant">Suivant</button><button class="btn btn-bleu" id="valider" hidden>Valider</button></div>
</form>
<?php require 'includes/footer.php';
