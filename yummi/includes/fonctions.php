<?php
function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function connecte(): bool { return !empty($_SESSION['id']); }
function exiger_connexion(): void {
    if (!connecte()) { header('Location: connexion.php'); exit; }
}
function csrf(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_champ(): string { return '<input type="hidden" name="csrf" value="' . h(csrf()) . '">'; }
function csrf_ok(): bool { return isset($_POST['csrf']) && hash_equals(csrf(), $_POST['csrf']); }
function lignes(?string $t): array { return array_values(array_filter(array_map('trim', preg_split('/\R/', (string)$t)), 'strlen')); }
function ingredients_liste(?string $t): array {   // "150 g|chocolat noir" par ligne
    return array_map(function ($l) { $p = explode('|', $l, 2); return count($p) === 2 ? ['q' => trim($p[0]), 'i' => trim($p[1])] : ['q' => '', 'i' => $l]; }, lignes($t));
}
function icone(string $n): string {
    $s = '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">';
    $d = [
        'loupe' => '<circle cx="10" cy="10" r="6"/><path d="M15 15l6 6"/>',
        'plus' => '<path d="M12 4v16M4 12h16"/>',
        'coeur' => '<path d="M12 20s-8-5-8-11a4.5 4.5 0 0 1 8-2.5A4.5 4.5 0 0 1 20 9c0 6-8 11-8 11z"/>',
        'chef' => '<path d="M7 21v-6.6A4.5 4.5 0 1 1 8.2 5.6a4 4 0 0 1 7.6 0 4.5 4.5 0 1 1 1.2 8.8V21z"/><path d="M7 17.5h10M10 12v2.5M14 12v2.5"/>',
        'partager' => '<circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="6" r="2.5"/><circle cx="18" cy="18" r="2.5"/><path d="M8.3 11l7.4-4M8.3 13l7.4 4"/>',
        'corbeille' => '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/>',
        'palette' => '<path d="M12 3a9 9 0 1 0 0 18c1.5 0 2-1 1.5-2s0-2 1.5-2h3A3 3 0 0 0 21 12 9 9 0 0 0 12 3z"/><circle cx="7.5" cy="11" r="1"/><circle cx="10" cy="7" r="1"/><circle cx="15" cy="7" r="1"/>',
        'fermer' => '<path d="M6 6l12 12M18 6L6 18"/>',
    ];
    return $s . ($d[$n] ?? '') . '</svg>';
}
function emplacement_image(string $classe = '', string $alt = 'Emplacement photo'): string {
    return '<div class="slot ' . h($classe) . '" role="img" aria-label="' . h($alt) . '"></div>';
}
function barre_recherche(string $q = ''): void { ?>
<form class="barre" action="resultats.php" method="get" role="search">
  <a class="btn btn-bleu" href="filtres.php">Filtres</a>
  <div class="champ">
  <button type="submit" class="btn-loupe" aria-label="Lancer la recherche"><img class="ico" src="assets/img/icons/search-little-beige.svg" alt=""></button>
  <label class="sr-only" for="q">Rechercher une recette</label>
  <input type="search" id="q" name="q" value="<?= h($q) ?>" placeholder="Rechercher" class="barre-blue">
  </div>
</form>
<?php }
function carte(PDO $pdo, array $r, string $mode = 'liste'): void {
    static $favs = null;   // ids des favoris de l'utilisateur, chargés une seule fois
    if ($favs === null) {
        $favs = [];
        if (connecte()) { $q = $pdo->prepare('SELECT id_recette FROM mettre_en_favori WHERE id_utilisateur = ?'); $q->execute([$_SESSION['id']]); $favs = array_map('intval', $q->fetchAll(PDO::FETCH_COLUMN)); }
    }
    $id = (int)$r['id_recette']; $fav = in_array($id, $favs, true);
    $tags = tags_recette($pdo, $id);
    $retour = basename($_SERVER['SCRIPT_NAME']) . (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : ''); ?>
<article class="carte">
  <div class="carte-tete">
    <h3><a href="recette.php?id=<?= $id ?>"><?= h($r['titre_recette']) ?></a></h3>
    <div class="actions">
      <?php if ($mode === 'favoris' || $mode === 'profil'): ?>
      <button type="button" class="ico-btn" data-partager="recette.php?id=<?= $id ?>" aria-label="Partager <?= h($r['titre_recette']) ?>"><?= icone('partager') ?></button>
      <?php endif; if ($mode === 'profil'): ?>
      <form method="post" action="supprimer.php" class="en-ligne" onsubmit="return confirm('Supprimer cette recette ?')">
        <?= csrf_champ() ?><input type="hidden" name="id" value="<?= $id ?>">
        <button class="ico-btn" aria-label="Supprimer <?= h($r['titre_recette']) ?>"><?= icone('corbeille') ?></button>
      </form>
      <?php endif; ?>
      <?php if (connecte()): ?>
      <form method="post" action="favori.php" class="en-ligne">
        <?= csrf_champ() ?><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="retour" value="<?= h($retour) ?>">
        <button class="ico-btn coeur<?= $fav ? ' actif' : '' ?>" aria-pressed="<?= $fav ? 'true' : 'false' ?>" aria-label="<?= $fav ? 'Retirer des favoris' : 'Ajouter aux favoris' ?> : <?= h($r['titre_recette']) ?>"><?= icone('coeur') ?></button>
      </form>
      <?php else: ?>
      <a class="ico-btn coeur" href="connexion.php" aria-label="Se connecter pour ajouter aux favoris"><?= icone('coeur') ?></a>
      <?php endif; ?>
    </div>
  </div>
  <?php if ($mode !== 'favoris' && $mode !== 'profil'): ?>
  <p class="meta"><?= (int)$r['nb_personnes'] ?> personnes</p>
  <?php endif; if ($mode === 'liste'): ?>
  <ul class="ing-court"><?php foreach (array_slice(ingredients_liste($r['ingredients']), 0, 4) as $i): ?><li><?= h(trim($i['q'] . ' ' . $i['i'])) ?></li><?php endforeach; ?></ul>
  <?php endif; ?>
  <?php if (!empty($r['image_recette'])): ?><img class="photo" src="<?= h($r['image_recette']) ?>" alt="<?= h($r['titre_recette']) ?>"><?php else: echo emplacement_image('slot-photo', 'Emplacement photo de la recette'); endif; ?>
  <ul class="tags"><?php foreach ($tags as $k => $t): ?><li class="tag tag-<?= $k % 2 ? 'rose' : 'bleu' ?>"><?= h($t) ?></li><?php endforeach; ?></ul>
</article>
<?php }
