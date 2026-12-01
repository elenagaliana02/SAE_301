</main>
<?php $page = basename($_SERVER['SCRIPT_NAME']);
$nav = [['recherche.php', 'Recherche', 'loupe', ['recherche.php', 'resultats.php', 'filtres.php']], ['ajouter.php', 'Ajouter', 'plus', ['ajouter.php']], ['favoris.php', 'Favoris', 'coeur', ['favoris.php']], ['profil.php', 'Profil', 'chef', ['profil.php', 'connexion.php', 'inscription.php']]]; ?>
<nav class="nav-bas" aria-label="Navigation principale"><ul>
<?php foreach ($nav as [$href, $lib, $ico, $pages]): $actif = in_array($page, $pages, true); ?>
  <li><a href="<?= $href ?>"<?= $actif ? ' aria-current="page"' : '' ?>><?= icone($ico) ?><span><?= $lib ?></span></a></li>
<?php endforeach; ?>
</ul></nav>
</div>
<script src="assets/js/app.js"></script>
</body></html>
