-- =====================================================
-- The ArtBox - Database FINAL
-- Compatible avec le projet FULL BONUS
-- =====================================================

-- Création de la base
CREATE DATABASE IF NOT EXISTS artbox
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE artbox;

-- =====================================================
-- TABLE categories
-- =====================================================
CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(120) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- TABLE oeuvres
-- =====================================================
CREATE TABLE IF NOT EXISTS oeuvres (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(255) NOT NULL,
  artiste VARCHAR(255) NOT NULL,
  image VARCHAR(2048) NOT NULL,
  description TEXT NOT NULL,
  category_id INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT fk_oeuvres_category
    FOREIGN KEY (category_id)
    REFERENCES categories(id)
    ON DELETE SET NULL
    ON UPDATE CASCADE
);

-- =====================================================
-- DONNÉES DE TEST : catégories
-- =====================================================
INSERT INTO categories (nom) VALUES
('Peinture'),
('Photographie'),
('Sculpture'),
('Installation'),
('Art numérique');

-- =====================================================
-- DONNÉES DE TEST : œuvres (pour pagination)
-- =====================================================
INSERT INTO oeuvres (titre, artiste, image, description, category_id) VALUES
('Lumières Urbaines', 'Amine K.', 'https://images.unsplash.com/photo-1495567720989-cebdbdd97913', 'Exploration de la lumière en milieu urbain.', 1),
('Fragments', 'Sara L.', 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee', 'Œuvre abstraite sur la mémoire et le temps.', 1),
('Silence Bleu', 'Youssef M.', 'https://images.unsplash.com/photo-1500534314209-a26db0f5b2f1', 'Dialogue entre couleur et émotion.', 2),
('Structure Vivante', 'Nora B.', 'https://images.unsplash.com/photo-1504196606672-aef5c9cefc92', 'Formes architecturales organiques.', 3),
('Matière Noire', 'Karim A.', 'https://images.unsplash.com/photo-1492724441997-5dc865305da7', 'Recherche autour de la matière brute.', 3),
('Reflets', 'Hind O.', 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97', 'Jeu de reflets et de perspectives.', 2),
('Éclats', 'Rachid S.', 'https://images.unsplash.com/photo-1482192596544-9eb780fc7f66', 'Composition dynamique et colorée.', 1),
('Traces', 'Leïla D.', 'https://images.unsplash.com/photo-1526318472351-c75fcf070305', 'Empreintes du passage humain.', 2),
('Équilibre', 'Omar Z.', 'https://images.unsplash.com/photo-1472214103451-9374bd1c798e', 'Recherche de stabilité visuelle.', 3),
('Horizons', 'Maya F.', 'https://images.unsplash.com/photo-1501785888041-af3ef285b470', 'Paysage minimaliste et poétique.', 2),
('Réseaux', 'Samir N.', 'https://images.unsplash.com/photo-1498050108023-c5249f4df085', 'Connexion entre art et technologie.', 5),
('Flux Digital', 'Nadia R.', 'https://images.unsplash.com/photo-1518770660439-4636190af475', 'Esthétique du code et du mouvement.', 5),
('Présence', 'Ali H.', 'https://images.unsplash.com/photo-1500534623283-312aade485b7', 'Corps et espace en tension.', 4),
('Installation 01', 'Fatima B.', 'https://images.unsplash.com/photo-1520694478164-240f2b2b39b0', 'Interaction entre spectateur et œuvre.', 4),
('Perspective', 'Othmane E.', 'https://images.unsplash.com/photo-1500534314209-a26db0f5b2f1', 'Jeu de lignes et de profondeur.', 1);
