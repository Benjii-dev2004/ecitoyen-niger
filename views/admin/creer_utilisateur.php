<div class="max-w-xl mx-auto px-4 py-8">
    <a href="<?= $base ?>/admin/utilisateurs" class="text-red-600 hover:underline text-sm mb-4 inline-block">← Retour à la liste</a>
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Nouveau compte</h1>

    <form method="POST" action="<?= $base ?>/admin/utilisateurs" class="bg-white rounded-lg shadow-sm p-6 space-y-4">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Prénom</label>
                <input type="text" name="prenom" required class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                <input type="text" name="nom" required class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" required class="w-full border border-gray-300 rounded px-3 py-2">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
            <input type="text" name="telephone" required class="w-full border border-gray-300 rounded px-3 py-2">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Rôle</label>
            <select name="role" id="role" required class="w-full border border-gray-300 rounded px-3 py-2">
                <option value="porteur_projet">Porteur de projet (citoyen)</option>
                <option value="agent">Agent</option>
                <option value="responsable">Responsable</option>
                <option value="admin">Administrateur</option>
            </select>
        </div>

        <div id="bloc-service">
            <label class="block text-sm font-medium text-gray-700 mb-1">Service <span class="text-gray-400 text-xs">(requis pour agent/responsable)</span></label>
            <select name="id_service" class="w-full border border-gray-300 rounded px-3 py-2">
                <option value="">— Aucun —</option>
                <?php foreach ($services as $serv): ?>
                    <option value="<?= $serv['id_service'] ?>"><?= htmlspecialchars($serv['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="bg-blue-50 border-l-4 border-blue-400 rounded p-3 text-sm text-blue-800">
            Un mot de passe temporaire sera généré et affiché après la création. Notez-le pour le communiquer à l'utilisateur.
        </div>

        <button type="submit" class="btn-primary w-full">Créer le compte</button>
    </form>
</div>