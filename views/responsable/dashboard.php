<?php
function badgeRole(string $role): string {
    return match ($role) {
        'responsable' => '<span class="bg-purple-100 text-purple-800 px-2 py-0.5 rounded text-xs font-semibold">Responsable</span>',
        'agent'       => '<span class="bg-blue-100 text-blue-800 px-2 py-0.5 rounded text-xs font-semibold">Agent</span>',
        default       => '',
    };
}
?>

<div class="max-w-4xl mx-auto px-4 py-8">

    <h1 class="text-3xl font-bold text-gray-900 mb-1">Bonjour <?= htmlspecialchars($prenom) ?></h1>
    <p class="text-gray-600 mb-8">
        Espace responsable
        <?php if (!empty($nomService)): ?>
            · Service <strong><?= htmlspecialchars($nomService) ?></strong>
        <?php endif; ?>
    </p>

    <?php if (!empty($sansService)): ?>
        <div class="bg-yellow-50 border-l-4 border-yellow-400 rounded p-4 text-sm text-yellow-800 flex items-start gap-2">
            <span class="flex-shrink-0 mt-0.5"><?= icone('alerte', 'w-4 h-4') ?></span>
            <span>Votre compte n'est rattaché à aucun service. Contactez un administrateur.</span>
        </div>
    <?php else: ?>

        <!-- Compteurs du service -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow-sm p-6 text-center">
                <p class="text-4xl font-bold text-blue-600"><?= (int) $compteurs['affectes'] ?></p>
                <p class="text-gray-600 text-sm mt-1">Affectés</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6 text-center">
                <p class="text-4xl font-bold text-indigo-600"><?= (int) $compteurs['en_cours'] ?></p>
                <p class="text-gray-600 text-sm mt-1">En cours</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6 text-center">
                <p class="text-4xl font-bold text-green-600"><?= (int) $compteurs['termines'] ?></p>
                <p class="text-gray-600 text-sm mt-1">Terminés</p>
            </div>
        </div>

        <!-- Aperçu équipe -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900 inline-flex items-center gap-2"><?= icone('equipe', 'w-5 h-5') ?> Mon équipe</h2>
                <span class="text-sm text-gray-500"><?= count($equipe) ?> membre<?= count($equipe) > 1 ? 's' : '' ?></span>
            </div>

            <?php if (empty($equipe)): ?>
                <p class="text-gray-500 text-sm">Aucun membre dans ce service.</p>
            <?php else: ?>
                <ul class="divide-y divide-gray-100">
                    <?php foreach ($equipe as $membre): ?>
                        <li class="flex items-center justify-between py-3">
                            <div>
                                <span class="text-gray-900 font-medium">
                                    <?= htmlspecialchars($membre['prenom']) ?> <?= htmlspecialchars($membre['nom']) ?>
                                </span>
                                <span class="ml-2"><?= badgeRole($membre['role']) ?></span>
                            </div>
                            <span class="text-sm text-gray-500"><?= htmlspecialchars($membre['email']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

    <?php endif; ?>

</div>