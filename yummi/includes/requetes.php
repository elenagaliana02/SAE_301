<?php
/* Requêtes adaptées à la BDD mirval_atable. Les colonnes sont renommées (AS) pour que les pages gardent les mêmes noms.
   recette : nom_recette, quantité_ingredients (= nombre de personnes), ingredients ("quantité|nom" par ligne), étapes (une par ligne), photo_recette
   Catégories : categorie <-> mot_cle via `detenir` ; une recette a ses mots clés via `posseder`. */

function tags_recette(PDO $pdo, int $id): array {
    $s = $pdo->prepare('SELECT m.nom_motcle FROM mot_cle m JOIN posseder p ON p.id_motcle = m.id_motcle WHERE p.id_recette = ?');
    $s->execute([$id]); return $s->fetchAll(PDO::FETCH_COLUMN);
}
function recettes(PDO $pdo, array $f = [], int $limite = 4): array {
    $sql = 'SELECT DISTINCT r.id_recette, r.nom_recette AS titre_recette, r.`quantité_ingredients` AS nb_personnes, r.ingredients, r.photo_recette AS image_recette FROM recette r';
    $w = []; $p = [];
    if (!empty($f['favoris_de'])) { $sql .= ' JOIN mettre_en_favori f ON f.id_recette = r.id_recette'; $w[] = 'f.id_utilisateur = :fav'; $p[':fav'] = $f['favoris_de']; }
    if (!empty($f['auteur'])) { $w[] = 'r.id_utilisateur = :aut'; $p[':aut'] = $f['auteur']; }
    if (!empty($f['q'])) { $w[] = '(r.nom_recette LIKE :q OR r.ingredients LIKE :q)'; $p[':q'] = '%' . $f['q'] . '%'; }
    if (!empty($f['cat'])) { $w[] = 'EXISTS (SELECT 1 FROM posseder po JOIN detenir d ON d.id_motcle = po.id_motcle WHERE po.id_recette = r.id_recette AND d.id_cate = :cat)'; $p[':cat'] = $f['cat']; }
    foreach (array_values($f['mots'] ?? []) as $i => $m) {
        $w[] = "EXISTS (SELECT 1 FROM posseder po JOIN mot_cle mc ON mc.id_motcle = po.id_motcle WHERE po.id_recette = r.id_recette AND mc.nom_motcle = :m$i)";
        $p[":m$i"] = $m;
    }
    if ($w) $sql .= ' WHERE ' . implode(' AND ', $w);
    $sql .= ' ORDER BY r.id_recette DESC LIMIT ' . (int)$limite;
    $s = $pdo->prepare($sql); $s->execute($p); return $s->fetchAll();
}
function recette(PDO $pdo, int $id): ?array {
    $s = $pdo->prepare('SELECT r.id_recette, r.nom_recette AS titre_recette, r.`quantité_ingredients` AS nb_personnes, r.ingredients, r.`étapes` AS etapes, r.photo_recette AS image_recette, u.nom_utilisateur FROM recette r LEFT JOIN utilisateur u ON u.id_utilisateur = r.id_utilisateur WHERE r.id_recette = ?');
    $s->execute([$id]); return $s->fetch() ?: null;
}
function commentaires(PDO $pdo, int $id): array {
    $s = $pdo->prepare('SELECT c.contenu AS contenu_commentaire, u.nom_utilisateur FROM commentaire c JOIN utilisateur u ON u.id_utilisateur = c.id_utilisateur WHERE c.id_recette = ? ORDER BY c.id_com DESC');
    $s->execute([$id]); return $s->fetchAll();
}
function categories(PDO $pdo): array { return $pdo->query('SELECT id_cate AS id_categorie, nom_cate AS libelle_categorie FROM categorie ORDER BY id_cate')->fetchAll(); }
function mots_cles(PDO $pdo, int $limite = 100): array { return $pdo->query('SELECT id_motcle AS id_mot_cle, nom_motcle AS libelle_mot_cle FROM mot_cle ORDER BY nom_motcle LIMIT ' . (int)$limite)->fetchAll(); }
function est_favori(PDO $pdo, int $u, int $r): bool {
    $s = $pdo->prepare('SELECT 1 FROM mettre_en_favori WHERE id_utilisateur = ? AND id_recette = ?'); $s->execute([$u, $r]); return (bool)$s->fetchColumn();
}
function basculer_favori(PDO $pdo, int $u, int $r): void {
    if (est_favori($pdo, $u, $r)) $pdo->prepare('DELETE FROM mettre_en_favori WHERE id_utilisateur = ? AND id_recette = ?')->execute([$u, $r]);
    else $pdo->prepare('INSERT INTO mettre_en_favori (id_utilisateur, id_recette) VALUES (?, ?)')->execute([$u, $r]);
}
