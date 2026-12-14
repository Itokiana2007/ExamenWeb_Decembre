-- salaires journaliers
CREATE TABLE IF NOT EXISTS salaire_journalier (
    id_salaire INT AUTO_INCREMENT PRIMARY KEY,
    date_salaire DATE NOT NULL,
    moto_id INT NOT NULL,
    livreur_id INT NOT NULL,
    versement_total DECIMAL(12,2) NOT NULL,
    minimum_applique DECIMAL(12,2) NOT NULL,
    taux_applique DECIMAL(5,4) NOT NULL,
    montant_salaire DECIMAL(12,2) NOT NULL,

    FOREIGN KEY (moto_id) REFERENCES moto(id_moto),
    FOREIGN KEY (livreur_id) REFERENCES livreur(id_livreur),
    CHECK (versement_total >= 0),
    CHECK (minimum_applique >= 0),
    CHECK (taux_applique >= 0 AND taux_applique <= 1),
    CHECK (montant_salaire >= 0),
    UNIQUE (date_salaire, moto_id, livreur_id)
);

-- distances
CREATE TABLE IF NOT EXISTS distance (
    id_distance INT AUTO_INCREMENT PRIMARY KEY,
    depot_id INT NOT NULL,
    zone_id INT NOT NULL,
    km DECIMAL(10,2) NOT NULL CHECK (km > 0),
    FOREIGN KEY (depot_id) REFERENCES depot(id_depot),
    FOREIGN KEY (zone_id) REFERENCES zone(id_zone),
    UNIQUE (depot_id, zone_id)
);


-- tournees
CREATE TABLE IF NOT EXISTS tournee (
    id_tournee INT AUTO_INCREMENT PRIMARY KEY,
    date_debut DATETIME NOT NULL,
    date_fin DATETIME NOT NULL,
    recette DECIMAL(12,2) NOT NULL CHECK (recette >= 0),
    carburant DECIMAL(12,2) NOT NULL CHECK (carburant >= 0),
    km DECIMAL(10,2) NOT NULL CHECK (km > 0),
    moto_id INT NOT NULL,
    livreur_id INT NOT NULL,
    depot_id INT NOT NULL,
    zone_id INT NOT NULL,
    FOREIGN KEY (moto_id) REFERENCES moto(id_moto),
    FOREIGN KEY (livreur_id) REFERENCES livreur(id_livreur),
    FOREIGN KEY (depot_id) REFERENCES depot(id_depot),
    FOREIGN KEY (zone_id) REFERENCES zone(id_zone),
    CHECK (date_fin >= date_debut)
);

-- pannes
CREATE TABLE IF NOT EXISTS panne (
    id_panne INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE,
    motif VARCHAR(255),
    FOREIGN KEY (moto_id) REFERENCES moto(id_moto),
    CHECK (date_fin IS NULL OR date_fin >= date_debut)
);

-- historique de taux de salaire
CREATE TABLE IF NOT EXISTS taux_salaire (
    id_taux INT AUTO_INCREMENT PRIMARY KEY,
    date_debut DATE NOT NULL UNIQUE,
    taux_bas DECIMAL(5,4) NOT NULL DEFAULT 0.0800,
    taux_haut DECIMAL(5,4) NOT NULL DEFAULT 0.2500,
    commentaire VARCHAR(255),
    CHECK (taux_bas >= 0 AND taux_bas <= 1),
    CHECK (taux_haut >= 0 AND taux_haut <= 1)
);

-- Taux initiaux : 8 % et 25 %
INSERT INTO taux_salaire
    (date_debut, taux_bas, taux_haut, commentaire)
VALUES
    ('2026-12-14', 0.0800, 0.2500, 'Taux initiaux');


CREATE TABLE moto (
    id_moto INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(30) NOT NULL UNIQUE,
    marque VARCHAR(50) NOT NULL,
    versement_minimum DECIMAL(10,2) NOT NULL
);

CREATE TABLE livreur (
    id_livreur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(20)
);

CREATE TABLE depot (
    id_depot INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE zone (
    id_zone INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
);

-- 1. MOTOS ET LIVREURS
-- La cooperative possede plusieurs motos.
-- La cooperative possede plusieurs livreurs.
-- Un livreur peut changer de moto d'un jour a l'autre.
-- Un livreur ne peut pas changer de moto pendant une tournee.
-- Chaque tournee est associee a une moto et a un livreur.

-- 2. DEPOTS ET ZONES DE LIVRAISON
-- Une tournee commence dans un depot.
-- Une tournee relie un depot a une zone de livraison.
-- Une tournee comprend un aller vers la zone puis un retour au depot.
-- La distance est connue a l'avance selon le depot et la zone.

-- 3. TOURNEES
-- Les informations sont enregistrees par tournee.
-- Chaque tournee possede une date et une heure de debut.
-- Chaque tournee possede une date et une heure de fin.
-- Chaque tournee enregistre le montant de la recette encaissee.
-- Chaque tournee enregistre le montant du carburant.

-- 4. PANNES
-- Les periodes de panne des motos doivent etre enregistrees.
-- Chaque panne possede une date de debut et une date de fin.
-- Une moto en panne n'est pas disponible pendant cette periode.
-- Le taux de panne est calcule par mois et par moto.
-- Le calcul suppose 25 jours de travail par mois.

-- 5. SALAIRES
-- Un versement minimum est defini pour chaque moto.
-- Le versement journalier correspond au total des recettes
-- des tournees effectuees avec la moto pendant la journee.
-- Si le versement atteint ou depasse le minimum, le livreur
-- gagne 25 % du versement.
-- Si le versement est inferieur au minimum, le livreur
-- gagne 8 % du versement.
-- Les pourcentages peuvent etre modifies.
-- Les anciens salaires doivent rester corrects apres
-- une modification des pourcentages.
