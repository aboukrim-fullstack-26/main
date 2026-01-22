-- The ArtBox - database.sql (thème original)
CREATE DATABASE IF NOT EXISTS artbox CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE artbox;

DROP TABLE IF EXISTS oeuvres;

CREATE TABLE oeuvres (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(255) NOT NULL,
  artiste VARCHAR(255) NOT NULL,
  image VARCHAR(2048) NOT NULL,
  description TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO oeuvres (titre, artiste, image, description) VALUES
('Dodomu','Mia Tozerski','https://images.unsplash.com/photo-1541963463532-d68292c34b19?auto=format&fit=crop&w=1200&q=80','Une œuvre contemporaine explorant l''identité et la mémoire.'),
('Aashaa','Oumar Diallo','https://images.unsplash.com/photo-1526318472351-c75fcf070305?auto=format&fit=crop&w=1200&q=80','Composition abstraite inspirée des paysages intérieurs.'),
('Neon City','Samira El K.','https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80','Contrastes lumineux et formes urbaines en mouvement.'),
('Nocturne Study','Y. Ben','https://images.unsplash.com/photo-1500534314209-a26db0f5b2f1?auto=format&fit=crop&w=1200&q=80','Étude des ombres et des silences visuels.'),
('Chromatic Echo','Fatima A.','https://images.unsplash.com/photo-1504196606672-aef5c9cefc92?auto=format&fit=crop&w=1200&q=80','Vibration de couleurs et textures du quotidien.'),
('Matière Noire','Karim A.','https://images.unsplash.com/photo-1492724441997-5dc865305da7?auto=format&fit=crop&w=1200&q=80','Recherche autour de la matière brute et du geste.'),
('Reflets','Hind O.','https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1200&q=80','Jeu de reflets et de perspectives.'),
('Éclats','Rachid S.','https://images.unsplash.com/photo-1482192596544-9eb780fc7f66?auto=format&fit=crop&w=1200&q=80','Composition dynamique et colorée.'),
('Horizons','Maya F.','https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1200&q=80','Paysage minimaliste et poétique.'),
('Réseaux','Samir N.','https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1200&q=80','Connexion entre art et technologie.'),
('Flux Digital','Nadia R.','https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1200&q=80','Esthétique du code et du mouvement.'),
('Installation 01','Fatima B.','https://images.unsplash.com/photo-1520694478164-240f2b2b39b0?auto=format&fit=crop&w=1200&q=80','Interaction entre spectateur et œuvre.'),
('Présence','Ali H.','https://images.unsplash.com/photo-1500534623283-312aade485b7?auto=format&fit=crop&w=1200&q=80','Corps et espace en tension.'),
('Équilibre','Omar Z.','https://images.unsplash.com/photo-1472214103451-9374bd1c798e?auto=format&fit=crop&w=1200&q=80','Recherche de stabilité visuelle.'),
('Fragments','Sara L.','https://images.unsplash.com/photo-1500534314209-a26db0f5b2f1?auto=format&fit=crop&w=1200&q=80','Œuvre abstraite sur la mémoire et le temps.');
