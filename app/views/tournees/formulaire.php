<div class="container mt-4">

    <h2 class="mb-4">Nouvelle tournée</h2>
    <form action="/tournees/enregistrer" method="POST">
       <div class="row">
            <!-- Date de début -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Date et heure de début</label>
                <input
                    type="datetime-local"
                    name="date_debut"
                    class="form-control"
                    required
                >
            </div>
            <!-- Date de fin -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Date et heure de fin</label>
                <input
                    type="datetime-local"
                    name="date_fin"
                    class="form-control"
                    required>
            </div>
        <button type="submit" class="btn btn-primary">
            Enregistrer la tournée
        </button>
         <!-- Livreur -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Livreur</label>
                <select name="id_livreur" class="form-select" required>
                    <option value="">Choisir un livreur</option>
                    <?php foreach ($livreurs as $livreur): ?>
                        <option value="<?= htmlspecialchars($livreur['id_livreur']) ?>">
                            <?= htmlspecialchars($livreur['nom'] . ' ' . $livreur['prenom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>


            <!-- Moto -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Moto</label>
                <select name="id_moto" class="form-select" required>
                    <option value="">Choisir une moto</option>
                    <?php foreach ($motos as $moto): ?>
                        <option value="<?= htmlspecialchars($moto['id_moto']) ?>">
                            <?= htmlspecialchars($moto['immatriculation']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>


            <!-- Dépôt -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Dépôt de départ</label>
                <select name="id_depot" class="form-select" required>
                    <option value="">Choisir un dépôt</option>
                    <?php foreach ($depots as $depot): ?>
                        <option value="<?= htmlspecialchars($depot['id_depot']) ?>">
                            <?= htmlspecialchars($depot['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>


            <!-- Zone -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Zone de livraison</label>
                <select name="id_zone" class="form-select" required>
                    <option value="">Choisir une zone</option>
                    <?php foreach ($zones as $zone): ?>
                        <option value="<?= htmlspecialchars($zone['id_zone']) ?>">
                            <?= htmlspecialchars($zone['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <!-- Recette -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Recette (Ar)</label>
                <input
                    type="number"
                    name="recette"
                    class="form-control"
                    min="0"
                    step="0.01"
                    required
                >
            </div>
            <!-- Carburant -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Carburant (Ar)</label>
                <input
                    type="number"
                    name="carburant"
                    class="form-control"
                    min="0"
                    step="0.01"
                    required
                >
            </div>
        </div>
        <button type="submit" class="btn btn-primary">
            Enregistrer la tournée
        </button>
    </form>
</div>