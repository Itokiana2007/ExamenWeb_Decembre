<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Liste des tournées</h2>
        <a href="/tournees/ajout" class="btn btn-primary">
            Nouvelle tournée
        </a>
    </div>


    <table class="table table-bordered table-striped" border="1" style="border-collapse: collapse;" width="1500">

        <thead>

            <tr>
                <th>Date</th>
                <th>Livreur</th>
                <th>Moto</th>
                <th>Dépôt</th>
                <th>Zone</th>
                <th>Distance (km)</th>
                <th>Recette (Ar)</th>
                <th>Carburant (Ar)</th>
            </tr>

        </thead>


        <tbody>

            <?php foreach ($tournees as $tournee): ?>

                <tr>

                    <td>
                        <?= htmlspecialchars($tournee['date_debut']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($tournee['nom_livreur'] . ' ' . $tournee['prenom_livreur']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($tournee['immatriculation']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($tournee['nom_depot']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($tournee['nom_zone']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($tournee['distance_km']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($tournee['recette']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($tournee['carburant']) ?>
                    </td>

                </tr>

            <?php endforeach; ?>


            <?php if (empty($tournees)): ?>

                <tr>
                    <td colspan="8" class="text-center">
                        Aucune tournée enregistrée.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</div>