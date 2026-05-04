<div class="bg-white rounded-lg shadow-sm p-8 max-w-2xl mx-auto mt-8">
    <h2 class="text-2xl font-bold mb-2 text-center" style="color: var(--niger-orange);">
        🚀 Créer un compte
    </h2>
    <p class="text-center text-sm text-gray-600 mb-6">
        Rejoignez la plateforme pour proposer vos projets citoyens
    </p>

    <?php if (!empty($erreur)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4">
            <p class="text-sm text-red-700">⚠️ <?= htmlspecialchars($erreur) ?></p>
        </div>
    <?php endif; ?>

    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
        <p class="text-sm text-blue-700">
            <strong>ℹ️ Information :</strong> Pour soumettre un projet, vous devrez ensuite vérifier votre identité (CNI, passeport ou permis de conduire).
        </p>
    </div>

    <form method="POST" action="/ecitoyen-niger/public/register" class="space-y-4">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Prénom <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="prenom" 
                    value="<?= htmlspecialchars($donnees['prenom'] ?? '') ?>"
                    required
                    maxlength="100"
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
                >
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Nom <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="nom" 
                    value="<?= htmlspecialchars($donnees['nom'] ?? '') ?>"
                    required
                    maxlength="100"
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
                >
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                Email <span class="text-red-500">*</span>
            </label>
            <input 
                type="email" 
                name="email" 
                value="<?= htmlspecialchars($donnees['email'] ?? '') ?>"
                required
                maxlength="150"
                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
                placeholder="votre.email@exemple.ne"
            >
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                Téléphone <span class="text-red-500">*</span>
            </label>
            <input 
                type="tel" 
                name="telephone" 
                value="<?= htmlspecialchars($donnees['telephone'] ?? '') ?>"
                required
                maxlength="20"
                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
                placeholder="+227 XX XX XX XX"
            >
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Mot de passe <span class="text-red-500">*</span>
                </label>
                <input 
                    type="password" 
                    name="mot_de_passe" 
                    required
                    minlength="8"
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
                >
                <p class="text-xs text-gray-500 mt-1">8 caractères min., lettres + chiffres</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Confirmer le mot de passe <span class="text-red-500">*</span>
                </label>
                <input 
                    type="password" 
                    name="mot_de_passe_confirm" 
                    required
                    minlength="8"
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
                >
            </div>
        </div>

        <div class="pt-4">
            <button type="submit" class="btn-primary w-full text-center">
                ✅ Créer mon compte
            </button>
        </div>

        <div class="text-center text-sm text-gray-600 pt-4 border-t">
            <p>Déjà un compte ?</p>
            <a href="/ecitoyen-niger/public/login" class="text-orange-600 font-semibold hover:underline">
                Se connecter
            </a>
        </div>
    </form>
</div>