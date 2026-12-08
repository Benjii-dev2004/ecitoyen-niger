<div class="max-w-md mx-auto mt-8">
    <div class="bg-white rounded-lg shadow-sm p-8">
        <h2 class="text-2xl font-bold mb-2 inline-flex items-center justify-center gap-2 w-full" style="color: var(--niger-orange);">
            <?= icone('cle', 'w-6 h-6') ?> Changer mon mot de passe
        </h2>

        <?php if (!empty($force)): ?>
            <div class="bg-orange-50 border-l-4 border-orange-400 p-4 mb-5 text-sm text-orange-800">
                Pour votre sécurité, vous devez définir un nouveau mot de passe avant d'accéder à la plateforme.
            </div>
        <?php else: ?>
            <p class="text-gray-500 text-sm text-center mb-5">Choisissez un nouveau mot de passe.</p>
        <?php endif; ?>

        <?php if (!empty($flashErreur)): ?>
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4">
                <p class="text-sm text-red-700 inline-flex items-center gap-2"><?= icone('alerte', 'w-4 h-4') ?> <?= htmlspecialchars($flashErreur) ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= $base ?>/profil/mot-de-passe" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Nouveau mot de passe <span class="text-red-500">*</span>
                </label>
                <input type="password" name="mot_de_passe" required minlength="8"
                       class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
                       placeholder="8 caractères min., lettres + chiffres">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Confirmer le mot de passe <span class="text-red-500">*</span>
                </label>
                <input type="password" name="mot_de_passe_confirm" required minlength="8"
                       class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500">
            </div>

            <p class="text-xs text-gray-500">Au moins 8 caractères, avec au moins une lettre et un chiffre.</p>

            <button type="submit" class="btn-primary w-full inline-flex items-center justify-center gap-2">
                <?= icone('check', 'w-5 h-5') ?> Enregistrer le nouveau mot de passe
            </button>
        </form>
    </div>
</div>
