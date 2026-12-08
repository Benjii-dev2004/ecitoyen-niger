<div class="max-w-2xl mx-auto mt-10 mb-10">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">

        <!-- Bandeau aux couleurs du Niger -->
        <div class="bandeau-drapeau">
            <div class="bandeau-orange"></div>
            <div class="bandeau-blanc"></div>
            <div class="bandeau-vert"></div>
        </div>

        <div class="p-8">
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-full mb-3"
                     style="background: rgba(13,176,43,0.10); color: var(--niger-vert);">
                    <?= icone('creer-compte', 'w-7 h-7') ?>
                </div>
                <h2 class="text-2xl font-bold text-gray-900">Créer un compte</h2>
                <p class="text-sm text-gray-500 mt-1">Rejoignez la plateforme pour proposer vos projets citoyens</p>
            </div>

            <?php if (!empty($erreur)): ?>
                <div class="bg-red-50 border-l-4 border-red-500 p-3 mb-4 rounded">
                    <p class="text-sm text-red-700 inline-flex items-center gap-2"><?= icone('alerte', 'w-4 h-4') ?> <?= htmlspecialchars($erreur) ?></p>
                </div>
            <?php endif; ?>

            <div class="bg-blue-50 border-l-4 border-blue-500 p-3 mb-6 rounded">
                <p class="text-sm text-blue-700 flex items-start gap-2">
                    <span class="flex-shrink-0 mt-0.5"><?= icone('info', 'w-4 h-4') ?></span>
                    <span><strong>Information :</strong> Pour soumettre un projet, vous devrez ensuite vérifier votre identité (CNI, passeport ou permis de conduire).</span>
                </p>
            </div>

            <form method="POST" action="<?= $base ?>/register" class="space-y-4">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Prénom <span class="text-red-500">*</span></label>
                        <input type="text" name="prenom" value="<?= htmlspecialchars($donnees['prenom'] ?? '') ?>" required maxlength="100"
                               class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nom <span class="text-red-500">*</span></label>
                        <input type="text" name="nom" value="<?= htmlspecialchars($donnees['nom'] ?? '') ?>" required maxlength="100"
                               class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="<?= htmlspecialchars($donnees['email'] ?? '') ?>" required maxlength="150"
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                           placeholder="votre.email@exemple.ne">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Téléphone <span class="text-red-500">*</span></label>
                    <input type="tel" name="telephone" value="<?= htmlspecialchars($donnees['telephone'] ?? '') ?>" required maxlength="20"
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                           placeholder="+227 XX XX XX XX">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Mot de passe <span class="text-red-500">*</span></label>
                        <input type="password" name="mot_de_passe" required minlength="8"
                               class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        <p class="text-xs text-gray-500 mt-1">8 caractères min., lettres + chiffres</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Confirmer <span class="text-red-500">*</span></label>
                        <input type="password" name="mot_de_passe_confirm" required minlength="8"
                               class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full inline-flex items-center justify-center gap-2" style="padding-top:10px;padding-bottom:10px;">
                    <?= icone('creer-compte', 'w-5 h-5') ?> Créer mon compte
                </button>

                <div class="text-center text-sm text-gray-600 pt-5 mt-1 border-t">
                    Déjà un compte ?
                    <a href="<?= $base ?>/login" class="text-orange-600 font-semibold hover:underline">Se connecter</a>
                </div>
            </form>
        </div>
    </div>
</div>
