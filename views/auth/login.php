<div class="max-w-md mx-auto mt-10 mb-10">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">

        <!-- Bandeau aux couleurs du Niger -->
        <div class="bandeau-drapeau">
            <div class="bandeau-orange"></div>
            <div class="bandeau-blanc"></div>
            <div class="bandeau-vert"></div>
        </div>

        <div class="p-8">
            <!-- En-tête -->
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-full mb-3"
                     style="background: rgba(224,82,6,0.10); color: var(--niger-orange);">
                    <?= icone('cadenas', 'w-7 h-7') ?>
                </div>
                <h2 class="text-2xl font-bold text-gray-900">Connexion</h2>
                <p class="text-sm text-gray-500 mt-1">Accédez à votre espace e-Citoyen Niger</p>
            </div>

            <?php if (!empty($erreur)): ?>
                <div class="bg-red-50 border-l-4 border-red-500 p-3 mb-4 rounded">
                    <p class="text-sm text-red-700 inline-flex items-center gap-2"><?= icone('alerte', 'w-4 h-4') ?> <?= htmlspecialchars($erreur) ?></p>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= $base ?>/login" class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>"
                           required autofocus
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                           placeholder="votre.email@exemple.ne">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Mot de passe <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="mot_de_passe" required
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                           placeholder="••••••••">
                </div>

                <button type="submit" class="btn-primary w-full inline-flex items-center justify-center gap-2" style="padding-top:10px;padding-bottom:10px;">
                    <?= icone('connexion', 'w-5 h-5') ?> Se connecter
                </button>
            </form>

            <div class="text-center text-sm text-gray-600 pt-5 mt-5 border-t">
                Pas encore de compte ?
                <a href="<?= $base ?>/register" class="text-orange-600 font-semibold hover:underline">Créer un compte</a>
            </div>
        </div>
    </div>

    <p class="text-center text-xs text-gray-400 mt-4">
        Plateforme officielle — République du Niger · ANSI
    </p>
</div>
