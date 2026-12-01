<?php require 'includes/db.php';
exiger_connexion();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $id = (int)($_POST['id'] ?? 0); $u = (int)$_SESSION['id'];
    $s = $pdo->prepare('SELECT 1 FROM recette WHERE id_recette = ? AND id_utilisateur = ?'); $s->execute([$id, $u]);
    if ($s->fetchColumn()) {   // seul l'auteur supprime ; on nettoie les tables liées
        foreach (['commentaire', 'mettre_en_favori', 'posseder', 'recette'] as $t)
            $pdo->prepare("DELETE FROM $t WHERE id_recette = ?")->execute([$id]);
    }
}
header('Location: profil.php'); exit;
