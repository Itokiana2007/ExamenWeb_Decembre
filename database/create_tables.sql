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
