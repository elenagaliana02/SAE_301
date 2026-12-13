<?php require 'includes/db.php';
$titre = 'Inscription'; $titre_cache = true; $theme = 'creme'; $e = []; $v = $_POST;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pre = trim($v['prenom'] ?? ''); $nom = trim($v['nom'] ?? ''); $genre = $v['genre'] ?? ''; $mail = trim($v['mail'] ?? ''); $mdp = $v['mdp'] ?? '';
    if (!csrf_ok()) $e[] = 'Session expirée, réessayez.';
    if ($pre === '') $e['prenom'] = 'Indiquez votre prénom.';
    if (!filter_var($mail, FILTER_VALIDATE_EMAIL)) $e['mail'] = 'Indiquez une adresse mail valide.';
    if (strlen($mdp) < 8) $e['mdp'] = 'Le mot de passe doit contenir au moins 8 caractères.';
    if ($mdp !== ($v['mdp2'] ?? '')) $e['mdp2'] = 'Les mots de passe ne correspondent pas.';
    if (!$e) {
        $s = $pdo->prepare('SELECT 1 FROM utilisateur WHERE mail = ?'); $s->execute([$mail]);
        if ($s->fetchColumn()) $e['mail'] = 'Cette adresse est déjà utilisée.';
        $s = $pdo->prepare('SELECT 1 FROM utilisateur WHERE nom_utilisateur = ?'); $s->execute([$nom !== '' ? $nom : $pre]);
        if ($s->fetchColumn()) $e['nom'] = 'Ce nom d’utilisateur est déjà pris, choisissez-en un autre dans « Nom ».';
    }
    if (!$e) {
        $pdo->prepare("INSERT INTO utilisateur (nom_utilisateur, prenom_utilisateur, mail, mdp, role) VALUES (?,?,?,?, 'contributeur')")
            ->execute([$nom !== '' ? $nom : $pre, $pre, $mail, password_hash($mdp, PASSWORD_DEFAULT)]);
        session_regenerate_id(true); $_SESSION['id'] = (int)$pdo->lastInsertId(); $_SESSION['nom'] = $nom !== '' ? $nom : $pre; $_SESSION['role'] = 'contributeur';
        header('Location: profil.php'); exit;
    }
}
function champ($id, $lib, $type = 'text', $note = '') { global $e, $v; $err = $e[$id] ?? ''; ?>
  <label for="<?= $id ?>"><?= $lib ?><?= $note ? ' <small>' . $note . '</small>' : '' ?></label>
  <input id="<?= $id ?>" name="<?= $id ?>" type="<?= $type ?>" <?= $type !== 'password' ? 'value="' . h($v[$id] ?? '') . '"' : '' ?> <?= $err ? 'aria-invalid="true" aria-describedby="e-' . $id . '"' : '' ?>>
    <?php if ($err): ?><p class="erreur" id="e-<?= $id ?>"><?= h($err) ?></p><?php endif; }
require 'includes/header.php'; ?>
<h2 class="bangers grand">BIENVENUE !</h2>
<form method="post" novalidate><?= csrf_champ() ?>
<div class="carte"><h3>Inscription</h3>
<?php if (isset($e[0])): ?><p class="erreur" role="alert"><?= h($e[0]) ?></p><?php endif;
champ('prenom', 'Prénom'); champ('nom', 'Nom', 'text', '(Facultatif : sinon ton prénom sera ton nom d’utilisateur)'); ?>
<label for="genre">Genre</label><select id="genre" name="genre"><option value="">—</option><?php foreach (['Femme', 'Homme', 'Autre'] as $g): ?><option<?= ($v['genre'] ?? '') === $g ? ' selected' : '' ?>><?= $g ?></option><?php endforeach; ?></select>
<?php champ('mail', 'Mail', 'email'); champ('mdp', 'Mot de passe', 'password'); champ('mdp2', 'Vérification du mot de passe', 'password'); ?>
</div>
<div class="boutons"><button class="btn btn-bleu">Valider</button></div>
<p class="centre"><a class="btn btn-contour" href="connexion.php">Se Connecter</a></p></form>
<?php require 'includes/footer.php';
