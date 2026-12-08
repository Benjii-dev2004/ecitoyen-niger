<?php
// Libellés + couleurs des barres par statut de soumission
$libellesStatut = [
    'soumis'         => 'Nouveau',
    'en_instruction' => 'En instruction',
    'affecte'        => 'Affecté',
    'valide'         => 'Validé',
    'en_cours'       => 'En cours',
    'termine'        => 'Terminé',
    'rejete'         => 'Rejeté',
];
$couleursBarre = [
    'soumis'         => 'bg-gray-400',
    'en_instruction' => 'bg-orange-400',
    'affecte'        => 'bg-blue-400',
    'valide'         => 'bg-teal-400',
    'en_cours'       => 'bg-indigo-400',
    'termine'        => 'bg-green-500',
    'rejete'         => 'bg-red-400',
];
$ordreStatut = ['soumis', 'en_instruction', 'affecte', 'valide', 'en_cours', 'termine', 'rejete'];
$totalSoumissions = array_sum($parStatut);

// KYC
$libellesKyc = [
    'en_attente'            => 'En attente',
    'en_cours_verification' => 'En vérification',
    'verifie'               => 'Vérifiés',
    'rejete'                => 'Rejetés',
];
$couleursKyc = [
    'en_attente'            => 'text-orange-600',
    'en_cours_verification' => 'text-blue-600',
    'verifie'               => 'text-green-600',
    'rejete'                => 'text-red-600',
];
$ordreKyc = ['en_attente', 'en_cours_verification', 'verifie', 'rejete'];

$maxService = !empty($parService) ? max($parService) : 0;
?>
<div class="max-w-5xl mx-auto px-4 py-8">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Statistiques</h1>
        <a href="<?= $base ?>/admin" class="text-red-600 hover:underline text-sm">← Tableau de bord</a>
    </div>

    <!-- Total + répartition par type -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow-sm p-6 text-center">
            <p class="text-4xl font-bold text-gray-800"><?= (int) $totalSoumissions ?></p>
            <p class="text-gray-600 text-sm mt-1">Soumissions au total</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-6 text-center">
            <p class="text-4xl font-bold" style="color: var(--niger-orange);"><?= (int) ($parType['doleance'] ?? 0) ?></p>
            <p class="text-gray-600 text-sm mt-1">Doléances</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-6 text-center">
            <p class="text-4xl font-bold" style="color: var(--niger-vert);"><?= (int) ($parType['projet'] ?? 0) ?></p>
            <p class="text-gray-600 text-sm mt-1">Projets</p>
        </div>
    </div>

    <!-- Soumissions par statut (barres) -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Soumissions par statut</h2>
        <?php if ($totalSoumissions === 0): ?>
            <p class="text-gray-500 text-sm">Aucune soumission pour le moment.</p>
        <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($ordreStatut as $st): ?>
                    <?php
                        $n   = (int) ($parStatut[$st] ?? 0);
                        $pct = $totalSoumissions > 0 ? (int) round($n / $totalSoumissions * 100) : 0;
                    ?>
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-700"><?= htmlspecialchars($libellesStatut[$st]) ?></span>
                            <span class="text-gray-500"><?= $n ?> (<?= $pct ?>%)</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded h-3">
                            <div class="<?= $couleursBarre[$st] ?> h-3 rounded" style="width: <?= $pct ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Charge par service (barres) -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Charge par service</h2>
        <?php if (empty($parService)): ?>
            <p class="text-gray-500 text-sm">Aucune donnée.</p>
        <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($parService as $nomService => $n): ?>
                    <?php $pct = $maxService > 0 ? (int) round($n / $maxService * 100) : 0; ?>
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-700"><?= htmlspecialchars($nomService) ?></span>
                            <span class="text-gray-500"><?= (int) $n ?></span>
                        </div>
                        <div class="w-full bg-gray-100 rounded h-3">
                            <div class="bg-blue-500 h-3 rounded" style="width: <?= max($pct, 3) ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Vérifications KYC -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Vérifications KYC</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <?php foreach ($ordreKyc as $k): ?>
                <div class="text-center">
                    <p class="text-3xl font-bold <?= $couleursKyc[$k] ?>"><?= (int) ($kycParStatut[$k] ?? 0) ?></p>
                    <p class="text-gray-600 text-xs mt-1"><?= htmlspecialchars($libellesKyc[$k]) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</div>
