-- À exécuter UNE fois dans phpMyAdmin (onglet SQL) : ton dump n'a pas d'AUTO_INCREMENT sur les clés primaires,
-- donc impossible d'inscrire un utilisateur, d'ajouter une recette, un commentaire, etc. sans ça.
SET FOREIGN_KEY_CHECKS = 0;
ALTER TABLE categorie    MODIFY id_cate        INT(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE commentaire  MODIFY id_com         INT(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE mot_cle      MODIFY id_motcle      INT(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE recette      MODIFY id_recette     INT(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE utilisateur  MODIFY id_utilisateur INT(11) NOT NULL AUTO_INCREMENT;
SET FOREIGN_KEY_CHECKS = 1;
