<div class="max-w-2xl mx-auto px-4 py-12">

    <!-- Bandeau succès -->
    <div class="bg-green-50 border-l-4 border-green-500 rounded-lg p-6 mb-6">
        <div class="flex items-center mb-3">
            <span class="text-green-600 mr-3 flex-shrink-0"><?= icone('check', 'w-9 h-9') ?></span>
            <h1 class="text-2xl font-bold text-green-900">
                Doléance enregistrée avec succès !
            </h1>
        </div>
        <p class="text-green-800">
            Votre signalement a bien été transmis aux services compétents.
            Vous serez recontacté(e) par téléphone si nécessaire.
        </p>
    </div>

    <!-- Référence à conserver (l'élément central de la page) -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-6 text-center">
        <p class="text-sm uppercase tracking-wide text-gray-500 mb-2">
            Votre référence de suivi
        </p>
        <div class="text-4xl font-bold tracking-wider mb-4" style="color: var(--niger-orange);">
            <?= htmlspecialchars($reference) ?>
        </div>
        <div class="bg-yellow-50 border border-yellow-300 rounded p-3 text-sm text-yellow-800">
            <strong>Conservez précieusement cette référence.</strong><br>
            Elle vous permettra de suivre l'avancement de votre doléance.
        </div>
    </div>

    <!-- Prochaines étapes -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-semibold mb-3">Prochaines étapes</h2>
        <ol class="space-y-2 text-gray-700">
            <li class="flex">
                <span class="font-bold text-orange-600 mr-2">1.</span>
                <span>Un agent va examiner votre doléance dans les prochains jours.</span>
            </li>
            <li class="flex">
                <span class="font-bold text-orange-600 mr-2">2.</span>
                <span>Vous pourrez suivre son évolution depuis la page <a href="<?= $base ?>/doleances/suivre" class="text-orange-600 hover:underline">Suivre ma doléance</a> en saisissant votre référence.</span>
            </li>
            <li class="flex">
                <span class="font-bold text-orange-600 mr-2">3.</span>
                <span>Vous serez contacté(e) par téléphone si des informations complémentaires sont nécessaires.</span>
            </li>
        </ol>
    </div>

    <!-- Boutons d'action -->
    <div class="flex flex-col sm:flex-row gap-3 justify-center">
        <a href="<?= $base ?>/doleances/creer" class="btn-secondary text-center">
            Soumettre une autre doléance
        </a>
        <a href="<?= $base ?>/" class="btn-primary text-center">
            Retour à l'accueil
        </a>
    </div>

</div>