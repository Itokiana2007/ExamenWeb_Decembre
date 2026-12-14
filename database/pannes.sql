INSERT INTO panne (moto_id, date_debut, date_fin, motif)
VALUES (4, '2026-11-25', '2026-12-03', 'Probleme moteur');

SET @date_recherche = '2026-11-28';

SELECT
    m.id_moto,
    m.immatriculation,
    m.marque
FROM moto m
WHERE NOT EXISTS (
    SELECT 1
    FROM panne p
    WHERE p.moto_id = m.id_moto
      AND p.date_debut <= @date_recherche
      AND (p.date_fin IS NULL OR p.date_fin >= @date_recherche)
)
ORDER BY m.id_moto;

SET @date_debut = '2026-11-01';
SET @date_fin = '2026-12-31';

WITH RECURSIVE mois AS (
    SELECT DATE_FORMAT(@date_debut, '%Y-%m-01') AS debut_mois

    UNION ALL

    SELECT DATE_ADD(debut_mois, INTERVAL 1 MONTH)
    FROM mois
    WHERE DATE_ADD(debut_mois, INTERVAL 1 MONTH)
          <= DATE_FORMAT(@date_fin, '%Y-%m-01')
),
jours_panne AS (
    SELECT
        m.id_moto,
        m.immatriculation,
        mois.debut_mois,
        SUM(
            DATEDIFF(
                LEAST(
                    COALESCE(p.date_fin, @date_fin),
                    LAST_DAY(mois.debut_mois),
                    @date_fin
                ),
                GREATEST(p.date_debut, mois.debut_mois, @date_debut)
            ) + 1
        ) AS nombre_jours_panne
    FROM moto m
    CROSS JOIN mois
    LEFT JOIN panne p
        ON p.moto_id = m.id_moto
       AND p.date_debut <= LAST_DAY(mois.debut_mois)
       AND (p.date_fin IS NULL OR p.date_fin >= mois.debut_mois)
       AND p.date_debut <= @date_fin
       AND (p.date_fin IS NULL OR p.date_fin >= @date_debut)
    GROUP BY
        m.id_moto,
        m.immatriculation,
        mois.debut_mois
)

SELECT
    id_moto,
    immatriculation,
    DATE_FORMAT(debut_mois, '%Y-%m') AS mois,
    COALESCE(nombre_jours_panne, 0) AS jours_panne,
    25 AS jours_travail,
    ROUND(COALESCE(nombre_jours_panne, 0) / 25 * 100, 2)
        AS taux_panne
FROM jours_panne
ORDER BY id_moto, debut_mois;


SELECT
    moto_id,
    date_debut,
    date_fin,
    DATEDIFF(
        LEAST(date_fin, '2026-11-30'),
        GREATEST(date_debut, '2026-11-01')
    ) + 1 AS jours_novembre,
    DATEDIFF(
        LEAST(date_fin, '2026-12-31'),
        GREATEST(date_debut, '2026-12-01')
    ) + 1 AS jours_decembre
FROM panne
WHERE moto_id = 4
  AND date_debut <= '2026-12-31'
  AND date_fin >= '2026-11-01';
