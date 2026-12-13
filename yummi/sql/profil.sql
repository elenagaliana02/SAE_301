-- À exécuter une seule fois sur la base Yummi (onglet SQL de phpMyAdmin par exemple)
ALTER TABLE utilisateur
  ADD photo_profil VARCHAR(255) NULL,
  ADD couleur VARCHAR(10) NOT NULL DEFAULT 'bleu';
