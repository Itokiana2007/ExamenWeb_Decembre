<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Liste des livreurs</h2>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Téléphone</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($livreurs)): ?>

                        <?php foreach ($livreurs as $livreur): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($livreur['id_livreur']) ?>
                                </td>

                                <td>
                                    <strong>
                                        <?= htmlspecialchars($livreur['nom']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= htmlspecialchars($livreur['prenom']) ?>
                                </td>

                                <td>
                                    <?= !empty($livreur['telephone'])
                                        ? htmlspecialchars($livreur['telephone'])
                                        : '<span class="text-muted">Non renseigné</span>' ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Aucun livreur enregistré.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>
    </div>

</div>