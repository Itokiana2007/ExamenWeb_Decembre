<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Liste des motos</h2>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Immatriculation</th>
                        <th>Marque</th>
                        <th>Versement minimum</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($motos)): ?>

                        <?php foreach ($motos as $moto): ?>

                            <tr>
                                <td><?= htmlspecialchars($moto['id_moto']) ?></td>

                                <td>
                                    <strong><?= htmlspecialchars($moto['immatriculation']) ?></strong>
                                </td>

                                <td><?= htmlspecialchars($moto['marque']) ?></td>

                                <td>
                                    <?= number_format((float)$moto['versement_minimum'], 2, ',', ' ') ?> Ar
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Aucune moto enregistrée.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>
    </div>
</div>
