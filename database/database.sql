CREATE DATABASE bibliouniv CHARACTER SET utf8mb4;
USE bibliouniv;
CREATE TABLE utilisateurs (id INT AUTO_INCREMENT PRIMARY KEY, nom VARCHAR(50), prenom VARCHAR(50), matricule VARCHAR(20) UNIQUE, groupe VARCHAR(10), email VARCHAR(100) UNIQUE, mot_de_passe VARCHAR(255), role ENUM('etudiant','admin') DEFAULT 'etudiant', actif TINYINT DEFAULT 1, date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE categories (id INT AUTO_INCREMENT PRIMARY KEY, nom VARCHAR(50), description TEXT);
CREATE TABLE livres (id INT AUTO_INCREMENT PRIMARY KEY, titre VARCHAR(150), auteur VARCHAR(100), editeur VARCHAR(100), annee INT, isbn VARCHAR(20), resume TEXT, couverture VARCHAR(100), nb_exemplaires INT, nb_disponibles INT, categorie_id INT, date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (categorie_id) REFERENCES categories(id));
CREATE TABLE reservations (id INT AUTO_INCREMENT PRIMARY KEY, date_reservation DATETIME DEFAULT CURRENT_TIMESTAMP, statut ENUM('en_attente','validee','refusee','annulee') DEFAULT 'en_attente', utilisateur_id INT NOT NULL, livre_id INT NOT NULL, FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id), FOREIGN KEY (livre_id) REFERENCES livres(id));
CREATE TABLE emprunts (id INT AUTO_INCREMENT PRIMARY KEY, date_emprunt DATE, date_retour_prevue DATE, date_retour_effective DATE, statut ENUM('en_cours','rendu','en_retard') DEFAULT 'en_cours', utilisateur_id INT NOT NULL, livre_id INT NOT NULL, FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id), FOREIGN KEY (livre_id) REFERENCES livres(id));
CREATE TABLE messages (id INT AUTO_INCREMENT PRIMARY KEY, nom VARCHAR(50), email VARCHAR(100), sujet VARCHAR(150), message TEXT, date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP, lu TINYINT DEFAULT 0);
INSERT INTO utilisateurs (nom,prenom,matricule,groupe,email,mot_de_passe,role) VALUES
('Admin','Biblio','ADM001','-','admin@univ.dz','$2y$10$6jBgg9SN5.mq9zUHVhOQxuOLOF2uKcq2/4Ex3HaqZQ0SzNl5cz3G2','admin'),
('Benali','Amina','2024001','G1','amina@univ.dz','$2y$10$6jBgg9SN5.mq9zUHVhOQxuOLOF2uKcq2/4Ex3HaqZQ0SzNl5cz3G2','etudiant'),
('Haddad','Yacine','2024002','G1','yacine@univ.dz','$2y$10$6jBgg9SN5.mq9zUHVhOQxuOLOF2uKcq2/4Ex3HaqZQ0SzNl5cz3G2','etudiant'),
('Saadi','Lina','2024003','G2','lina@univ.dz','$2y$10$6jBgg9SN5.mq9zUHVhOQxuOLOF2uKcq2/4Ex3HaqZQ0SzNl5cz3G2','etudiant'),
('Mansouri','Karim','2024004','G2','karim@univ.dz','$2y$10$6jBgg9SN5.mq9zUHVhOQxuOLOF2uKcq2/4Ex3HaqZQ0SzNl5cz3G2','etudiant'),
('Brahimi','Sara','2024005','G3','sara@univ.dz','$2y$10$6jBgg9SN5.mq9zUHVhOQxuOLOF2uKcq2/4Ex3HaqZQ0SzNl5cz3G2','etudiant');
INSERT INTO categories (nom) VALUES ('Informatique'),('Mathématiques'),('Réseaux'),('Littérature'),('Physique');
INSERT INTO livres (titre,auteur,editeur,annee,isbn,resume,nb_exemplaires,nb_disponibles,categorie_id) VALUES
('Clean Code','Robert Martin','Edition test',2001,'9780000000001','Livre de Robert Martin intitule Clean Code.',3,3,1),
('Algorithmique','Thomas Cormen','Edition test',2002,'9780000000002','Livre de Thomas Cormen intitule Algorithmique.',3,3,1),
('Bases de données','Georges Gardarin','Edition test',2003,'9780000000003','Livre de Georges Gardarin intitule Bases de données.',3,3,1),
('Programmer en C','Claude Delannoy','Edition test',2004,'9780000000004','Livre de Claude Delannoy intitule Programmer en C.',3,3,1),
('Analyse 1','Jean-Marie Monier','Edition test',2005,'9780000000005','Livre de Jean-Marie Monier intitule Analyse 1.',3,3,2),
('Algèbre linéaire','Joseph Grifone','Edition test',2006,'9780000000006','Livre de Joseph Grifone intitule Algèbre linéaire.',3,3,2),
('Probabilités','Sheldon Ross','Edition test',2007,'9780000000007','Livre de Sheldon Ross intitule Probabilités.',3,3,2),
('Analyse numérique','Alfio Quarteroni','Edition test',2008,'9780000000008','Livre de Alfio Quarteroni intitule Analyse numérique.',3,3,2),
('Les réseaux','Guy Pujolle','Edition test',2009,'9780000000009','Livre de Guy Pujolle intitule Les réseaux.',3,3,3),
('Réseaux informatiques','Andrew Tanenbaum','Edition test',2010,'9780000000010','Livre de Andrew Tanenbaum intitule Réseaux informatiques.',3,3,3),
('TCP/IP','Douglas Comer','Edition test',2011,'9780000000011','Livre de Douglas Comer intitule TCP/IP.',3,3,3),
('Cryptographie','William Stallings','Edition test',2012,'9780000000012','Livre de William Stallings intitule Cryptographie.',3,3,3),
('Nedjma','Kateb Yacine','Edition test',2013,'9780000000013','Livre de Kateb Yacine intitule Nedjma.',3,3,4),
('La Grande Maison','Mohammed Dib','Edition test',2014,'9780000000014','Livre de Mohammed Dib intitule La Grande Maison.',3,3,4),
('L’Étranger','Albert Camus','Edition test',2015,'9780000000015','Livre de Albert Camus intitule L’Étranger.',3,3,4),
('Le Fils du pauvre','Mouloud Feraoun','Edition test',2016,'9780000000016','Livre de Mouloud Feraoun intitule Le Fils du pauvre.',3,3,4),
('Mécanique','José-Philippe Pérez','Edition test',2017,'9780000000017','Livre de José-Philippe Pérez intitule Mécanique.',3,3,5),
('Optique','Eugene Hecht','Edition test',2018,'9780000000018','Livre de Eugene Hecht intitule Optique.',3,3,5),
('Électromagnétisme','David Griffiths','Edition test',2019,'9780000000019','Livre de David Griffiths intitule Électromagnétisme.',3,3,5),
('Thermodynamique','Yunus Cengel','Edition test',2020,'9780000000020','Livre de Yunus Cengel intitule Thermodynamique.',3,3,5);
INSERT INTO emprunts (utilisateur_id,livre_id,date_emprunt,date_retour_prevue,statut) VALUES
(3,1,'2026-12-01','2026-12-15','en_retard'),
(4,5,'2026-12-05','2026-12-19','en_retard'),
(5,9,'2026-12-28','2027-01-11','en_cours');
UPDATE livres SET nb_disponibles = 2 WHERE id IN (1,5,9);
