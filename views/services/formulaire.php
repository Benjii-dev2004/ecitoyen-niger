<div class="bg-white rounded-lg shadow-sm p-6 max-w-2xl mx-auto">
    <div class="mb-4">
        <a href="/ecitoyen-niger/public/services" class="text-sm text-gray-600 hover:underline">← Retour à la liste</a>
    </div>

    <h2 class="text-2xl font-bold mb-6 pb-4 border-b"><?= htmlspecialchars($titre) ?></h2>

    <?php if (!empty($erreur)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4">
            <p class="text-sm text-red-700"><?= htmlspecialchars($erreur) ?></p>
        </div>
    <?php endif; ?>

    <form method="<?= $methode ?>" action="/ecitoyen-niger/public/<?= ltrim($action, '/') ?>" class="space-y-4">
        
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                Nom du service <span class="text-red-500">*</span>
            </label>
            <input 
                type="text" 
                name="nom" 
                value="<?= htmlspecialchars($service['nom'] ?? '') ?>"
                required
                maxlength="150"
                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
            >
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
            <textarea 
                name="description" 
                rows="4"
                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
            ><?= htmlspecialchars($service['description'] ?? '') ?></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email de contact</label>
                <input 
                    type="email" 
                    name="contact_email" 
                    value="<?= htmlspecialchars($service['contact_email'] ?? '') ?>"
                    maxlength="150"
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
                >
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Téléphone</label>
                <input 
                    type="tel" 
                    name="contact_telephone" 
                    value="<?= htmlspecialchars($service['contact_telephone'] ?? '') ?>"
                    maxlength="20"
                    placeholder="+227 20 XX XX XX"
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
                >
            </div>
        </div>

        <div class="flex justify-end space-x-3 pt-4 border-t">
            <a href="/ecitoyen-niger/public/services" class="btn-secondary">Annuler</a>
            <button type="submit" class="btn-primary">
                <?= isset($service['id_service']) ? 'Mettre à jour' : 'Créer le service' ?>
            </button>
        </div>
    </form>
</div>