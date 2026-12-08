<div class="max-w-xl mx-auto px-4 py-8">
    <a href="<?= $base ?>/admin/categories" class="text-red-600 hover:underline text-sm mb-4 inline-block">← Retour aux catégories</a>
    <h1 class="text-3xl font-bold text-gray-900 mb-6"><?= htmlspecialchars($titre) ?></h1>

    <form method="POST" action="<?= $base ?>/admin/categories" class="bg-white rounded-lg shadow-sm p-6 space-y-4">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
        <?php if ($categorie !== null): ?>
            <input type="hidden" name="id_categorie" value="<?= (int) $categorie['id_categorie'] ?>">
        <?php endif; ?>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
            <input type="text" name="nom" required
                   value="<?= htmlspecialchars($categorie['nom'] ?? '') ?>"
                   class="w-full border border-gray-300 rounded px-3 py-2">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description <span class="text-gray-400 text-xs">(optionnelle)</span></label>
            <textarea name="description" rows="2"
                      class="w-full border border-gray-300 rounded px-3 py-2"><?= htmlspecialchars($categorie['description'] ?? '') ?></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
            <select name="type" required class="w-full border border-gray-300 rounded px-3 py-2">
                <option value="doleance" <?= (($categorie['type'] ?? '') === 'doleance') ? 'selected' : '' ?>>Doléance</option>
                <option value="projet"   <?= (($categorie['type'] ?? '') === 'projet') ? 'selected' : '' ?>>Projet</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Service <span class="text-gray-400 text-xs">(optionnel)</span></label>
            <select name="id_service" class="w-full border border-gray-300 rounded px-3 py-2">
                <option value="">— Aucun —</option>
                <?php foreach ($services as $serv): ?>
                    <option value="<?= $serv['id_service'] ?>" <?= (($categorie['id_service'] ?? null) == $serv['id_service']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($serv['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn-primary w-full">Enregistrer</button>
    </form>
</div>