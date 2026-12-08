
<div class="max-w-4xl mx-auto px-4 py-8">

    <h1 class="text-3xl font-bold text-gray-900 mb-1">Bonjour <?= htmlspecialchars($prenom) ?></h1>
    <p class="text-gray-600 mb-8">
        Espace agent
        <?php if (!empty($nomService)): ?>
            · Service <strong><?= htmlspecialchars($nomService) ?></strong>
        <?php endif; ?>
    </p>

    <?php if ($estAffectation): ?>
        <!-- ===== Dashboard DISPATCHER ===== -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow-sm p-6 text-center">
                <p class="text-4xl font-bold text-orange-600"><?= (int) $compteurs['a_instruire'] ?></p>
                <p class="text-gray-600 text-sm mt-1">À instruire</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6 text-center">
                <p class="text-4xl font-bold text-gray-700"><?= (int) $compteurs['nouveaux'] ?></p>
                <p class="text-gray-600 text-sm mt-1">Nouvelles</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6 text-center">
                <p class="text-4xl font-bold text-blue-600"><?= (int) $compteurs['en_instruction'] ?></p>
                <p class="text-gray-600 text-sm mt-1">En instruction</p>
            </div>
        </div>
        <a href="<?= $base ?>/agent/soumissions" class="btn-primary inline-flex items-center gap-2"><?= icone('dossier', 'w-5 h-5') ?> Ouvrir la file d'instruction</a>

    <?php else: ?>
        <!-- ===== Dashboard SERVICE ===== -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow-sm p-6 text-center">
                <p class="text-4xl font-bold text-blue-600"><?= (int) $compteurs['a_traiter'] ?></p>
                <p class="text-gray-600 text-sm mt-1">À traiter</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6 text-center">
                <p class="text-4xl font-bold text-gray-700"><?= (int) $compteurs['affectes'] ?></p>
                <p class="text-gray-600 text-sm mt-1">Affectés</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6 text-center">
                <p class="text-4xl font-bold text-indigo-600"><?= (int) $compteurs['en_cours'] ?></p>
                <p class="text-gray-600 text-sm mt-1">En cours</p>
            </div>
        </div>
        <a href="<?= $base ?>/agent/service" class="btn-primary inline-flex items-center gap-2"><?= icone('batiment', 'w-5 h-5') ?> Ouvrir ma file de service</a>

    <?php endif; ?>

</div>