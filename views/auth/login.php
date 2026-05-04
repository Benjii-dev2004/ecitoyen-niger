<div class="bg-white rounded-lg shadow-sm p-8 max-w-md mx-auto mt-8">
    <h2 class="text-2xl font-bold mb-6 text-center" style="color: var(--niger-orange);">
        🔐 Connexion
    </h2>

    <?php if (!empty($erreur)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4">
            <p class="text-sm text-red-700">⚠️ <?= htmlspecialchars($erreur) ?></p>
        </div>
    <?php endif; ?>

    <form method="POST" action="/ecitoyen-niger/public/login" class="space-y-4">
        
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                Email <span class="text-red-500">*</span>
            </label>
            <input 
                type="email" 
                name="email" 
                value="<?= htmlspecialchars($email ?? '') ?>"
                required
                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
                placeholder="votre.email@exemple.ne"
            >
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                Mot de passe <span class="text-red-500">*</span>
            </label>
            <input 
                type="password" 
                name="mot_de_passe" 
                required
                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
            >
        </div>

        <div class="pt-4">
            <button type="submit" class="btn-primary w-full text-center">
                🔓 Se connecter
            </button>
        </div>

        <div class="text-center text-sm text-gray-600 pt-4 border-t">
            <p>Pas encore de compte ?</p>
            <a href="/ecitoyen-niger/public/register" class="text-orange-600 font-semibold hover:underline">
                Créer un compte
            </a>
        </div>
    </form>
</div>