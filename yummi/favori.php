<?php require 'includes/db.php';
exiger_connexion();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) basculer_favori($pdo, (int)$_SESSION['id'], (int)($_POST['id'] ?? 0));
$retour = $_POST['retour'] ?? 'favoris.php';
header('Location: ' . (preg_match('#^[a-z]+\.php(\?[\w=&%+\[\]-]*)?$#', $retour) ? $retour : 'favoris.php')); exit;
