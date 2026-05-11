<div class="max-w-3xl mx-auto px-4 py-8">
    <!-- En-tête -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">
            📝 Soumettre une doléance
        </h1>
        <p class="text-gray-600">
            Signalez un problème dans votre quartier. Aucune inscription requise.
            Conservez bien la référence qui vous sera donnée pour suivre votre dossier.
        </p>
    </div>

    <!-- Message d'erreur éventuel -->
    <?php if (isset($erreur)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded">
            <p class="text-red-800">⚠️ <?= htmlspecialchars($erreur) ?></p>
        </div>
    <?php endif; ?>

    <!-- Formulaire -->
    <form method="POST" action="<?= $base ?>/doleances" class="bg-white rounded-lg shadow-md p-8 space-y-6">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

        <!-- ============================================ -->
        <!-- SECTION 1 : Vos coordonnées                  -->
        <!-- ============================================ -->
        <div>
            <h2 class="text-xl font-semibold mb-4 pb-2 border-b">
                1. Vos coordonnées
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="contact_nom" class="block text-sm font-medium text-gray-700 mb-1">
                        Nom complet <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="contact_nom"
                        name="contact_nom"
                        required
                        maxlength="150"
                        value="<?= htmlspecialchars($donnees['contact_nom'] ?? '') ?>"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    >
                </div>

                <div>
                    <label for="contact_telephone" class="block text-sm font-medium text-gray-700 mb-1">
                        Téléphone <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="tel"
                        id="contact_telephone"
                        name="contact_telephone"
                        required
                        maxlength="20"
                        placeholder="Ex : 90 12 34 56"
                        value="<?= htmlspecialchars($donnees['contact_telephone'] ?? '') ?>"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    >
                </div>

                <div class="md:col-span-2">
                    <label for="contact_email" class="block text-sm font-medium text-gray-700 mb-1">
                        Email <span class="text-gray-400 text-xs">(facultatif)</span>
                    </label>
                    <input
                        type="email"
                        id="contact_email"
                        name="contact_email"
                        maxlength="150"
                        value="<?= htmlspecialchars($donnees['contact_email'] ?? '') ?>"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    >
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- SECTION 2 : Description du problème          -->
        <!-- ============================================ -->
        <div>
            <h2 class="text-xl font-semibold mb-4 pb-2 border-b">
                2. Description du problème
            </h2>

            <div class="space-y-4">
                <div>
                    <label for="titre" class="block text-sm font-medium text-gray-700 mb-1">
                        Titre <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="titre"
                        name="titre"
                        required
                        maxlength="255"
                        placeholder="Ex : Lampadaire éteint depuis 2 semaines"
                        value="<?= htmlspecialchars($donnees['titre'] ?? '') ?>"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    >
                </div>

                <div>
                    <label for="id_categorie" class="block text-sm font-medium text-gray-700 mb-1">
                        Catégorie <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="id_categorie"
                        name="id_categorie"
                        required
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    >
                        <option value="">-- Choisir une catégorie --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option
                                value="<?= $cat['id_categorie'] ?>"
                                <?= (($donnees['id_categorie'] ?? null) == $cat['id_categorie']) ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($cat['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                        Description détaillée <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        required
                        rows="5"
                        placeholder="Décrivez précisément le problème : depuis quand, ce qui se passe, l'impact sur le quartier..."
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    ><?= htmlspecialchars($donnees['description'] ?? '') ?></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Niveau d'urgence
                    </label>
                    <div class="flex flex-wrap gap-3">
                        <?php
                        $urgences = [
                            'faible'   => '🟢 Faible',
                            'moyenne'  => '🟡 Moyenne',
                            'haute'    => '🟠 Haute',
                            'critique' => '🔴 Critique',
                        ];
                        $urgenceChoisie = $donnees['urgence'] ?? 'moyenne';
                        foreach ($urgences as $valeur => $libelle):
                        ?>
                            <label class="flex items-center cursor-pointer">
                                <input
                                    type="radio"
                                    name="urgence"
                                    value="<?= $valeur ?>"
                                    <?= ($urgenceChoisie === $valeur) ? 'checked' : '' ?>
                                    class="mr-2"
                                >
                                <span><?= $libelle ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- SECTION 3 : Localisation                     -->
        <!-- ============================================ -->
        <div>
            <h2 class="text-xl font-semibold mb-4 pb-2 border-b">
                3. Localisation
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="region" class="block text-sm font-medium text-gray-700 mb-1">
                        Région <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="region"
                        name="region"
                        required
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    >
                        <option value="">-- Choisir une région --</option>
                        <?php foreach ($regions as $reg): ?>
                            <option
                                value="<?= htmlspecialchars($reg) ?>"
                                <?= (($donnees['region'] ?? null) === $reg) ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($reg) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="commune" class="block text-sm font-medium text-gray-700 mb-1">
                        Commune <span class="text-gray-400 text-xs">(facultatif)</span>
                    </label>
                    <input
                        type="text"
                        id="commune"
                        name="commune"
                        maxlength="100"
                        placeholder="Ex : Niamey IV"
                        value="<?= htmlspecialchars($donnees['commune'] ?? '') ?>"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    >
                </div>

                <div class="md:col-span-2">
                    <label for="quartier" class="block text-sm font-medium text-gray-700 mb-1">
                        Quartier <span class="text-gray-400 text-xs">(facultatif)</span>
                    </label>
                    <input
                        type="text"
                        id="quartier"
                        name="quartier"
                        maxlength="150"
                        placeholder="Ex : Plateau, Yantala, Boukoki..."
                        value="<?= htmlspecialchars($donnees['quartier'] ?? '') ?>"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    >
                </div>
            </div>

            <div class="mt-4 bg-blue-50 border-l-4 border-blue-400 p-3 rounded text-sm text-blue-800">
                ℹ️ <strong>Bientôt</strong> : une carte interactive vous permettra de placer un point précis sur la localisation du problème.
            </div>
        </div>

        <!-- ============================================ -->
        <!-- BOUTONS                                      -->
        <!-- ============================================ -->
        <div class="flex justify-between items-center pt-6 border-t">
            <a href="<?= $base ?>/" class="text-gray-600 hover:underline">
                ← Annuler
            </a>
            <button type="submit" class="btn-primary">
                📤 Soumettre la doléance
            </button>
        </div>

    </form>
</div>