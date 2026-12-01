<?php require 'includes/db.php';
$titre = 'Connexion'; $titre_cache = true; $theme = 'creme'; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s = $pdo->prepare('SELECT * FROM utilisateur WHERE nom_utilisateur = ? AND mail = ?');
    $s->execute([trim($_POST['nom'] ?? ''), trim($_POST['mail'] ?? '')]); $u = $s->fetch();
    if (csrf_ok() && $u && password_verify($_POST['mdp'] ?? '', $u['mdp'])) {
        session_regenerate_id(true); $_SESSION['id'] = (int)$u['id_utilisateur']; $_SESSION['nom'] = $u['nom_utilisateur']; $_SESSION['role'] = $u['role'];
        header('Location: profil.php'); exit;
    }
    $err = 'Identifiants incorrects.';
}
require 'includes/header.php'; ?>
<h2 class="bangers grand">BIENVENUE CHEZ TOI!</h2>
<form class="carte" method="post"><?= csrf_champ() ?><h3>Connexion</h3>
<?php if ($err): ?><p class="erreur" role="alert"><?= h($err) ?></p><?php endif; ?>
<label for="nom">Nom d'utilisateur</label><input id="nom" name="nom" autocomplete="username" required>
<label for="mail">Mail</label><input id="mail" name="mail" type="email" autocomplete="email" required>
<label for="mdp">Mot de passe</label><input id="mdp" name="mdp" type="password" autocomplete="current-password" required>
<p><a class="lien lien-clair" href="#">Mot de passe oublié</a></p>
<div class="boutons"><a class="btn btn-contour" href="inscription.php">S'Inscrire</a><button class="btn btn-bleu">Valider</button></div></form>
<?php require 'includes/footer.php';
