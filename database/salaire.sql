UPDATE moto
SET versement_minimum = 90000
WHERE id_moto = 1;


INSERT INTO taux_salaire (
    date_debut,
    taux_bas,
    taux_haut,
    commentaire
)
VALUES (
    '2026-12-15',
    0.08,
    0.25,
    'Nouveaux taux applicables a partir du 15 decembre 2026'
);


SET @date_debut = '2026-11-01';
SET @date_fin = '2026-12-31';


INSERT INTO salaire_journalier (
    date_salaire,
    moto_id,
    livreur_id,
    versement_total,
    minimum_applique,
    taux_applique,
    montant_salaire
)
SELECT
    r.date_jour,
    r.moto_id,
    a.livreur_id,
    r.versement_total,
    m.versement_minimum,

    CASE
        WHEN r.versement_total >= m.versement_minimum
        THEN t.taux_haut
        ELSE t.taux_bas
    END,

    r.versement_total *
    CASE
        WHEN r.versement_total >= m.versement_minimum
        THEN t.taux_haut
        ELSE t.taux_bas
    END

FROM (
    SELECT
        DATE(date_debut) AS date_jour,
        moto_id,
        SUM(recette) AS versement_total
    FROM tournee
    WHERE DATE(date_debut) BETWEEN @date_debut AND @date_fin
    GROUP BY DATE(date_debut), moto_id
) r

JOIN (
    SELECT DISTINCT
        DATE(date_debut) AS date_jour,
        moto_id,
        livreur_id
    FROM tournee
    WHERE DATE(date_debut) BETWEEN @date_debut AND @date_fin
) a
    ON a.date_jour = r.date_jour
    AND a.moto_id = r.moto_id

JOIN moto m
    ON m.id_moto = r.moto_id

JOIN taux_salaire t
    ON t.date_debut = (
        SELECT MAX(t2.date_debut)
        FROM taux_salaire t2
        WHERE t2.date_debut <= r.date_jour
    )

WHERE NOT EXISTS (
    SELECT 1
    FROM salaire_journalier s
    WHERE s.date_salaire = r.date_jour
      AND s.moto_id = r.moto_id
      AND s.livreur_id = a.livreur_id
);


SELECT
    s.date_salaire,
    l.nom,
    l.prenom,
    m.immatriculation,
    s.versement_total,
    s.minimum_applique,
    s.taux_applique * 100 AS pourcentage,
    s.montant_salaire

FROM salaire_journalier s

JOIN livreur l
    ON l.id_livreur = s.livreur_id

JOIN moto m
    ON m.id_moto = s.moto_id

ORDER BY s.date_salaire, l.nom;


SELECT
    date_debut,
    taux_bas * 100 AS taux_bas_pourcent,
    taux_haut * 100 AS taux_haut_pourcent,
    commentaire
FROM taux_salaire
ORDER BY date_debut;

SELECT
    date_salaire,
    moto_id,
    livreur_id,
    versement_total,
    minimum_applique,
    taux_applique * 100 AS pourcentage_applique,
    montant_salaire
FROM salaire_journalier
ORDER BY date_salaire, moto_id, livreur_id;
