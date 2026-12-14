
-- liste par jour 
SELECT
    DATE(t.date_debut) AS jour,
    m.immatriculation AS moto,
    CONCAT(l.nom, ' ', l.prenom) AS livreur,
    SUM(t.km) AS kilometres_effectues,
    SUM(t.recette) AS montant_recette,
    SUM(t.carburant) AS montant_carburant
FROM tournee t
JOIN moto m ON m.id_moto = t.moto_id
JOIN livreur l ON l.id_livreur = t.livreur_id
GROUP BY
    DATE(t.date_debut),
    m.id_moto,
    m.immatriculation,
    l.id_livreur,
    l.nom,
    l.prenom
ORDER BY
    jour,
    moto;


-- total du benefice
-- Benefice = recette - carburant

SELECT
    m.id_moto,
    m.immatriculation,
    SUM(t.recette - t.carburant) AS benefice_total
FROM moto m
LEFT JOIN tournee t ON t.moto_id = m.id_moto
GROUP BY
    m.id_moto,
    m.immatriculation
ORDER BY
    benefice_total DESC;



-- total de benefice par jour
SELECT
    DATE(t.date_debut) AS jour,
    SUM(t.recette - t.carburant) AS benefice_total
FROM tournee t
GROUP BY DATE(t.date_debut)
ORDER BY jour;


-- tournee les plus rentables
SELECT
    t.id_tournee,
    DATE(t.date_debut) AS jour,
    m.immatriculation AS moto,
    CONCAT(l.nom, ' ', l.prenom) AS livreur,
    t.recette,
    t.carburant,
    (t.recette - t.carburant) AS benefice
FROM tournee t
JOIN moto m ON m.id_moto = t.moto_id
JOIN livreur l ON l.id_livreur = t.livreur_id
WHERE (t.recette - t.carburant) = (
    SELECT MAX(t2.recette - t2.carburant)
    FROM tournee t2
    WHERE DATE(t2.date_debut) = DATE(t.date_debut)
)
ORDER BY jour, benefice DESC;
