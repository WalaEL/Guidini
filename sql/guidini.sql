-- ═══════════════════════════════════════════
--  GUIDINI — Base de données complète
--  Importer dans phpMyAdmin → onglet "Importer"
-- ═══════════════════════════════════════════

CREATE DATABASE IF NOT EXISTS guidini CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE guidini;

-- ── Utilisateurs ──
CREATE TABLE IF NOT EXISTS users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  nom        VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,
  role       ENUM('client','admin') DEFAULT 'client',
  type       ENUM('local','etranger') DEFAULT 'local',
  status     ENUM('actif','inactif') DEFAULT 'actif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admin par défaut : admin@guidini.tn / Admin2025
-- Hash bcrypt de "Admin2025"
INSERT INTO users (nom, email, password, role, type, status) VALUES
('Administrateur', 'admin@guidini.tn', '$2y$10$8K1p/a0dR1Ltne2Q1wGRhO3VsmM4p2AEuvkYBZ6.UqVJOKPWWqBHe', 'admin', 'local', 'actif');

-- ── Offres ──
CREATE TABLE IF NOT EXISTS offres (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  nom         VARCHAR(200) NOT NULL,
  type        ENUM('hotel','event','activite') DEFAULT 'hotel',
  region      ENUM('sousse','monastir','mahdia') DEFAULT 'sousse',
  prix        DECIMAL(10,2) NOT NULL,
  unite       VARCHAR(50) DEFAULT 'nuit',
  description TEXT,
  badge       VARCHAR(50),
  emoji       VARCHAR(20) DEFAULT '🏨',
  stars       TINYINT DEFAULT 4,
  status      ENUM('actif','inactif') DEFAULT 'actif',
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO offres (nom, type, region, prix, unite, description, badge, emoji, stars) VALUES
('Hôtel El Mouradi Sousse',    'hotel',    'sousse',   190, 'nuit',   'Vue mer, piscine, spa 5 étoiles',         'Top',        '🏨', 5),
('Festival de Musique Mahdia', 'event',    'mahdia',   45,  'pers',   'Soirées culturelles en plein air',        'Nouveau',    '🎷', 4),
('Plongée à Monastir',         'activite', 'monastir', 80,  'séance', 'Découverte des fonds marins',             'Populaire',  '🤿', 5),
('Hôtel Iberostar Monastir',   'hotel',    'monastir', 155, 'nuit',   'All inclusive, animation quotidienne',    NULL,         '🌴', 4),
('Surf et Kite Sousse',        'activite', 'sousse',   60,  'heure',  'Cours de surf pour tous niveaux',         NULL,         '🏄', 4),
('Soirée Folklore Mahdia',     'event',    'mahdia',   35,  'pers',   'Spectacle de danse traditionnelle',       'Ce week-end','🎭', 4);

-- ── Guides ──
CREATE TABLE IF NOT EXISTS guides (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  nom      VARCHAR(100) NOT NULL,
  langues  VARCHAR(200),
  region   VARCHAR(100),
  tarif    DECIMAL(8,2),
  status   ENUM('disponible','indispo') DEFAULT 'disponible'
);

INSERT INTO guides (nom, langues, region, tarif, status) VALUES
('Ali Trabelsi',   'Français, Anglais, Arabe', 'Sousse',        80, 'disponible'),
('Sonia Ben Amor', 'Anglais, Allemand',         'Monastir',      90, 'disponible'),
('Karim Sfaxi',    'Français, Arabe',           'Tout le Sahel', 75, 'disponible');

-- ── Panier ──
CREATE TABLE IF NOT EXISTS panier (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  user_id   INT NOT NULL,
  offre_id  INT NOT NULL,
  quantite  INT DEFAULT 1,
  added_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id)  REFERENCES users(id)  ON DELETE CASCADE,
  FOREIGN KEY (offre_id) REFERENCES offres(id) ON DELETE CASCADE
);

-- ── Réservations Taxi/Guide ──
CREATE TABLE IF NOT EXISTS reservations (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL,
  type        ENUM('taxi','guide') NOT NULL,
  guide_id    INT DEFAULT NULL,
  depart      VARCHAR(200),
  destination VARCHAR(200),
  date_dep    DATE,
  heure_dep   TIME,
  passagers   TINYINT DEFAULT 1,
  notes       TEXT,
  status      ENUM('en_attente','confirme','annule') DEFAULT 'en_attente',
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ── Avis ──
CREATE TABLE IF NOT EXISTS avis (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT,
  offre_id    INT,
  note        TINYINT CHECK (note BETWEEN 1 AND 5),
  commentaire TEXT,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id)  REFERENCES users(id)  ON DELETE SET NULL,
  FOREIGN KEY (offre_id) REFERENCES offres(id) ON DELETE CASCADE
);