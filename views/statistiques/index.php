<?php
// Libellés statuts (rejete exclu côté public)
$libellesStatut = [
    'soumis'         => 'Reçues',
    'en_instruction' => 'En instruction',
    'affecte'        => 'Affectées',
    'valide'         => 'Validées',
    'en_cours'       => 'En cours',
    'termine'        => 'Terminées',
];
$couleursBarre = [
    'soumis'         => 'bg-gray-400',
    'en_instruction' => 'bg-orange-400',
    'affecte'        => 'bg-blue-400',
    'valide'         => 'bg-teal-400',
    'en_cours'       => 'bg-indigo-400',
    'termine'        => 'bg-green-500',
];
$ordreStatut = ['soumis', 'en_instruction', 'affecte', 'valide', 'en_cours', 'termine'];

$maxRegion = !empty($parRegion) ? max($parRegion) : 0;
?>
<div class="max-w-5xl mx-auto px-4 py-8">

    <h1 class="text-3xl font-bold text-gray-900 mb-1">Statistiques publiques</h1>
    <p class="text-gray-600 mb-8">Données ouvertes — soumissions citoyennes traitées par la plateforme (hors dossiers rejetés).</p>

    <!-- Total + par type -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow-sm p-6 text-center">
            <p class="text-4xl font-bold text-gray-800"><?= (int) $total ?></p>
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

    <?php if ($total === 0): ?>
        <div class="bg-white rounded-lg shadow-sm p-12 text-center text-gray-500">
            Aucune donnée publique disponible pour le moment.
        </div>
    <?php else: ?>

        <!-- Par statut -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Avancement du traitement</h2>
            <div class="space-y-3">
                <?php foreach ($ordreStatut as $st): ?>
                    <?php
                        $n   = (int) ($parStatut[$st] ?? 0);
                        $pct = $total > 0 ? (int) round($n / $total * 100) : 0;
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
        </div>

        <!-- Par région -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Répartition par région</h2>
            <?php if (empty($parRegion)): ?>
                <p class="text-gray-500 text-sm">Aucune donnée.</p>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($parRegion as $region => $n): ?>
                        <?php $pct = $maxRegion > 0 ? (int) round($n / $maxRegion * 100) : 0; ?>
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="text-gray-700"><?= htmlspecialchars($region) ?></span>
                                <span class="text-gray-500"><?= (int) $n ?></span>
                            </div>
                            <div class="w-full bg-gray-100 rounded h-3">
                                <div class="bg-green-500 h-3 rounded" style="width: <?= max($pct, 3) ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    <?php endif; ?>

</div>
