<div class="bg-white rounded-lg shadow-sm p-8 max-w-2xl mx-auto mt-8">
    <h2 class="text-2xl font-bold mb-2" style="color: var(--niger-orange);">
        Vérification d'identité
    </h2>
    <p class="text-sm text-gray-600 mb-6">
        Pour soumettre des projets citoyens, vous devez vérifier votre identité.
    </p>

    <?php if (!empty($erreur)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4">
            <p class="text-sm text-red-700"><?= htmlspecialchars($erreur) ?></p>
        </div>
    <?php endif; ?>

    <?php if (!empty($verification)): ?>
        <!-- Si une vérification existe déjà : afficher le statut -->
        <?php
            $couleurs = [
                'en_attente' => 'yellow',
                'en_cours_verification' => 'blue',
                'verifie' => 'green',
                'rejete' => 'red',
            ];
            $couleur = $couleurs[$verification['statut']] ?? 'gray';
        ?>
        <div class="bg-<?= $couleur ?>-50 border-l-4 border-<?= $couleur ?>-500 p-6 mb-4">
            <h3 class="font-bold text-lg mb-2">Statut : <?= htmlspecialchars($verification['statut']) ?></h3>
            <p class="text-sm">Type de pièce : <strong><?= htmlspecialchars($verification['type_piece']) ?></strong></p>
            <p class="text-sm">Numéro : <strong><?= htmlspecialchars($verification['numero_piece']) ?></strong></p>
            <?php if ($verification['statut'] === 'rejete' && !empty($verification['motif_rejet'])): ?>
                <p class="text-sm mt-3"><strong>Motif du rejet :</strong> <?= htmlspecialchars($verification['motif_rejet']) ?></p>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <!-- Sinon : formulaire d'upload -->
        <form method="POST" action="/ecitoyen-niger/public/profil/kyc" enctype="multipart/form-data" class="space-y-4">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Type de pièce <span class="text-red-500">*</span>
                </label>
                <select name="type_piece" required class="w-full px-3 py-2 border border-gray-300 rounded">
                    <option value="">— Choisir —</option>
                    <option value="cni">Carte Nationale d'Identité (CNI)</option>
                    <option value="passeport">Passeport</option>
                    <option value="permis_conduire">Permis de conduire</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Numéro de la pièce <span class="text-red-500">*</span>
                </label>
                <input type="text" name="numero_piece" required minlength="5" maxlength="50"
                    class="w-full px-3 py-2 border border-gray-300 rounded">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Photo recto <span class="text-red-500">*</span>
                </label>
                <input type="file" name="piece_recto" required accept="image/jpeg,image/png,application/pdf"
                    class="w-full px-3 py-2 border border-gray-300 rounded">
                <p class="text-xs text-gray-500 mt-1">JPG, PNG ou PDF — 5 Mo max</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Photo verso (sauf passeport)
                </label>
                <input type="file" name="piece_verso" accept="image/jpeg,image/png,application/pdf"
                    class="w-full px-3 py-2 border border-gray-300 rounded">
            </div>

            <button type="submit" class="btn-primary w-full">Soumettre la vérification</button>
        </form>
    <?php endif; ?>
</div>