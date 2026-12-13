<?php /* variables : $titre, $theme (creme|bleu|vert|rose|sombre), $titre_cache */
$theme = $theme ?? 'creme'; $titre = $titre ?? ''; $titre_cache = $titre_cache ?? false; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $titre ? h($titre) . ' – ' : '' ?>Yummi</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bangers&family=Inter:wght@400;700;900&family=Montserrat:wght@300;400;500;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
</head>
<body class="theme-<?= h($theme) ?>">
<a class="skip" href="#contenu">Aller au contenu</a>
<div class="app">
<header class="entete">
  <a href="index.php" class="logo-lien" aria-label="Yummi – accueil"><span class="slot slot-logo" role="img" aria-label="Logo Yummi (emplacement)"></span></a>
  <h1 class="<?= ($titre && !$titre_cache) ? 'titre-page' : 'sr-only' ?>"><?= h($titre ?: 'Yummi') ?></h1>
</header>
<main id="contenu">
