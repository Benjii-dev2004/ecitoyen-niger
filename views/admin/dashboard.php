<div class="max-w-5xl mx-auto px-4 py-8">
    <!-- En-tête admin -->
    <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-lg shadow-md p-8 mb-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Bonjour <?= htmlspecialchars($prenom) ?></h1>
        <p class="text-red-100">Espace d'administration — e-Citoyen Niger</p>
    </div>

    <!-- Compteurs globaux -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow-sm p-5 text-center">
            <p class="text-3xl font-bold text-gray-800"><?= (int) $totalSoumissions ?></p>
            <p class="text-gray-600 text-xs mt-1">Soumissions</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-5 text-center">
            <p class="text-3xl font-bold" style="color: var(--niger-orange);"><?= (int) $nbDoleances ?></p>
            <p class="text-gray-600 text-xs mt-1">Doléances</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-5 text-center">
            <p class="text-3xl font-bold" style="color: var(--niger-vert);"><?= (int) $nbProjets ?></p>
            <p class="text-gray-600 text-xs mt-1">Projets</p>
        </div>
        <a href="<?= $base ?>/admin/kyc" class="bg-white rounded-lg shadow-sm p-5 text-center hover:shadow-md transition">
            <p class="text-3xl font-bold text-orange-600"><?= (int) $kycEnAttente ?></p>
            <p class="text-gray-600 text-xs mt-1">KYC en attente</p>
        </a>
        <div class="bg-white rounded-lg shadow-sm p-5 text-center">
            <p class="text-3xl font-bold text-gray-800"><?= (int) $nbUtilisateurs ?></p>
            <p class="text-gray-600 text-xs mt-1">Utilisateurs actifs</p>
        </div>
    </div>

    <!-- Accès rapides -->
    <h2 class="text-lg font-semibold text-gray-900 mb-4">Gestion</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php
        $liens = [
            ['/admin/utilisateurs', 'utilisateur', 'Utilisateurs',  'Créer, activer / désactiver les comptes'],
            ['/admin/categories',   'etiquette',   'Catégories',    'Catégories de doléances et projets'],
            ['/services',           'batiment',    'Services',      'Services administratifs'],
            ['/admin/soumissions',  'document',    'Soumissions',   'Vue globale de toutes les soumissions'],
            ['/admin/statistiques', 'graphique',   'Statistiques',  'Agrégats de la plateforme'],
            ['/admin/kyc',          'identite',    'KYC à valider', "Vérifier les pièces d'identité"],
        ];
        foreach ($liens as [$url, $ic, $titreLien, $desc]):
        ?>
            <a href="<?= $base ?><?= $url ?>" class="block bg-white rounded-lg shadow-sm p-5 hover:shadow-md transition">
                <p class="font-semibold text-gray-900 inline-flex items-center gap-2">
                    <span class="text-red-600"><?= icone($ic, 'w-5 h-5') ?></span>
                    <?= htmlspecialchars($titreLien) ?>
                </p>
                <p class="text-gray-500 text-sm mt-1"><?= htmlspecialchars($desc) ?></p>
            </a>
        <?php endforeach; ?>
    </div>
</div>
