<div class="max-w-2xl mx-auto px-4 py-12">

    <!-- Bandeau succès -->
    <div class="bg-green-50 border-l-4 border-green-500 rounded-lg p-6 mb-6">
        <div class="flex items-center mb-3">
            <span class="text-green-600 mr-3 flex-shrink-0"><?= icone('check', 'w-9 h-9') ?></span>
            <h1 class="text-2xl font-bold text-green-900">
                Projet enregistré avec succès !
            </h1>
        </div>
        <p class="text-green-800">
            Votre proposition de projet citoyen a bien été transmise. 
            Elle va être étudiée par les services compétents qui vous recontacteront pour la suite.
        </p>
    </div>

    <!-- Référence à conserver -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-6 text-center">
        <p class="text-sm uppercase tracking-wide text-gray-500 mb-2">
            Votre référence de suivi
        </p>
        <div class="text-4xl font-bold tracking-wider mb-4" style="color: var(--niger-orange);">
            <?= htmlspecialchars($reference) ?>
        </div>
        <div class="bg-yellow-50 border border-yellow-300 rounded p-3 text-sm text-yellow-800">
            <strong>Conservez précieusement cette référence.</strong><br>
            Elle vous permettra de suivre l'avancement de votre projet.
        </div>
    </div>

    <!-- Prochaines étapes -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-semibold mb-3">Prochaines étapes</h2>
        <ol class="space-y-2 text-gray-700">
            <li class="flex">
                <span class="font-bold text-orange-600 mr-2">1.</span>
                <span>Votre projet apparaîtra dans le fil public où d'autres citoyens pourront le soutenir.</span>
            </li>
            <li class="flex">
                <span class="font-bold text-orange-600 mr-2">2.</span>
                <span>Un agent va examiner votre dossier et pourra vous contacter pour des précisions.</span>
            </li>
            <li class="flex">
                <span class="font-bold text-orange-600 mr-2">3.</span>
                <span>Vous pourrez suivre l'évolution depuis votre <a href="<?= $base ?>/profil" class="text-orange-600 hover:underline">tableau de bord</a> ou la page <a href="<?= $base ?>/projets/suivre" class="text-orange-600 hover:underline">Suivre mon projet</a>.</span>
            </li>
        </ol>
    </div>

    <!-- Boutons d'action -->
    <div class="flex flex-col sm:flex-row gap-3 justify-center">
        <a href="<?= $base ?>/projets/creer" class="btn-secondary text-center">
            Soumettre un autre projet
        </a>
        <a href="<?= $base ?>/profil" class="btn-primary text-center">
            Mon tableau de bord
        </a>
    </div>

</div>