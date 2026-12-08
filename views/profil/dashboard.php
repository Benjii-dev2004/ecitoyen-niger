<div class="max-w-5xl mx-auto px-4 py-8">

    <!-- En-tête -->
    <div class="bg-white rounded-xl shadow-sm p-8 mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-1">Bonjour <?= htmlspecialchars($prenom) ?></h1>
        <p class="text-gray-600">Bienvenue sur votre espace citoyen.</p>
    </div>

    <!-- Actions principales -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
        <a href="<?= $base ?>/doleances/creer" class="block p-6 bg-white border-2 border-orange-500 rounded-xl hover:bg-orange-50 transition">
            <div class="flex items-center gap-3 mb-2" style="color: var(--niger-orange);">
                <?= icone('document', 'w-7 h-7') ?>
                <h3 class="font-bold text-lg">Soumettre une doléance</h3>
            </div>
            <p class="text-sm text-gray-600">Signalez un problème de proximité, sans formalité.</p>
        </a>
        <a href="<?= $base ?>/projets/creer" class="block p-6 bg-white border-2 border-green-600 rounded-xl hover:bg-green-50 transition">
            <div class="flex items-center gap-3 mb-2" style="color: var(--niger-vert);">
                <?= icone('ampoule', 'w-7 h-7') ?>
                <h3 class="font-bold text-lg">Proposer un projet</h3>
            </div>
            <p class="text-sm text-gray-600">Portez une initiative pour votre communauté (KYC requis).</p>
        </a>
    </div>

    <!-- Raccourcis -->
    <h2 class="text-lg font-semibold text-gray-900 mb-4">Mon espace</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php
        $liens = [
            ['/profil/doleances',    'document',  'Mes doléances',        'Suivre mes signalements'],
            ['/profil/projets',      'ampoule',   'Mes projets',          'Suivre mes projets citoyens'],
            ['/profil/kyc',          'identite',  'Vérifier mon identité', 'Statut et envoi des pièces (KYC)'],
            ['/carte',               'carte',     'Carte',                'Voir les soumissions géolocalisées'],
            ['/profil/mot-de-passe', 'cle',       'Mot de passe',          'Changer mon mot de passe'],
        ];
        foreach ($liens as [$url, $ic, $titreLien, $desc]):
        ?>
            <a href="<?= $base ?><?= $url ?>" class="block bg-white rounded-lg shadow-sm p-5 hover:shadow-md transition">
                <p class="font-semibold text-gray-900 inline-flex items-center gap-2">
                    <span class="text-gray-500"><?= icone($ic, 'w-5 h-5') ?></span>
                    <?= htmlspecialchars($titreLien) ?>
                </p>
                <p class="text-gray-500 text-sm mt-1"><?= htmlspecialchars($desc) ?></p>
            </a>
        <?php endforeach; ?>
    </div>
</div>
