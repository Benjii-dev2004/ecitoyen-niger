<?php
function tempsRelatif(string $dateSql): string {
    $timestamp = strtotime($dateSql);
    $diff = time() - $timestamp;
    if ($diff < 60)     return "à l'instant";
    if ($diff < 3600)   return 'il y a ' . floor($diff / 60) . ' min';
    if ($diff < 86400)  return 'il y a ' . floor($diff / 3600) . ' h';
    if ($diff < 604800) return 'il y a ' . floor($diff / 86400) . ' j';
    return date('d/m/Y', $timestamp);
}
$couleursStatut = [
    'affecte'  => 'bg-blue-100 text-blue-800',
    'valide'   => 'bg-teal-100 text-teal-800',
    'en_cours' => 'bg-indigo-100 text-indigo-800',
];
$libellesStatut = [
    'affecte'  => 'Affecté',
    'valide'   => 'Validé',
    'en_cours' => 'En cours',
];
?>

<div class="max-w-5xl mx-auto px-4 py-8">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Mon service</h1>
            <p class="text-gray-600 mt-1">
                <?= count($soumissions) ?> dossier<?= count($soumissions) > 1 ? 's' : '' ?> à traiter
            </p>
        </div>
        <a href="<?= $base ?>/agent" class="text-blue-600 hover:underline text-sm">← Tableau de bord</a>
    </div>

    <?php if (!empty($sansService)): ?>
        <div class="bg-yellow-50 border-l-4 border-yellow-400 rounded p-4 text-sm text-yellow-800">
            Votre compte n'est rattaché à aucun service. Contactez un administrateur.
        </div>
    <?php elseif (empty($soumissions)): ?>
        <div class="bg-white rounded-lg shadow-sm p-12 text-center">
            <p class="text-5xl mb-4"></p>
            <p class="text-gray-700 text-lg">Aucun dossier affecté à votre service.</p>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b text-left text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">Référence</th>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3">Titre</th>
                        <th class="px-4 py-3">Statut</th>
                        <th class="px-4 py-3">Reçu</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($soumissions as $s): ?>
                        <?php
                        [$typeLibelle, $typeBadge] = $s['type'] === 'projet'
                            ? ['Projet', 'bg-green-100 text-green-800']
                            : ['Doléance', 'bg-orange-100 text-orange-800'];
                        ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-mono text-gray-700 whitespace-nowrap"><?= htmlspecialchars($s['reference']) ?></td>
                            <td class="px-4 py-3"><span class="<?= $typeBadge ?> px-2 py-1 rounded text-xs font-medium"><?= $typeLibelle ?></span></td>
                            <td class="px-4 py-3 text-gray-900"><?= htmlspecialchars($s['titre']) ?></td>
                            <td class="px-4 py-3"><span class="<?= $couleursStatut[$s['statut']] ?? 'bg-gray-200' ?> px-2 py-1 rounded text-xs font-medium whitespace-nowrap"><?= htmlspecialchars($libellesStatut[$s['statut']] ?? $s['statut']) ?></span></td>
                            <td class="px-4 py-3 text-gray-500 whitespace-nowrap"><?= tempsRelatif($s['created_at']) ?></td>
                            <td class="px-4 py-3 text-right">
                            <a href="<?= $base ?>/agent/service/<?= $s['id_soumission'] ?>" class="text-blue-600 hover:underline font-medium whitespace-nowrap">Voir →</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

</div>