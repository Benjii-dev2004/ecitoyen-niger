<?php
function tempsRelatif(string $d): string {
    $t = strtotime($d); $x = time() - $t;
    if ($x < 86400) return "aujourd'hui";
    if ($x < 604800) return 'il y a ' . floor($x/86400) . ' j';
    return date('d/m/Y', $t);
}
$couleursStatut = [
    'soumis'=>'bg-gray-200 text-gray-800','en_instruction'=>'bg-orange-100 text-orange-800',
    'affecte'=>'bg-blue-100 text-blue-800','valide'=>'bg-teal-100 text-teal-800',
    'en_cours'=>'bg-indigo-100 text-indigo-800','termine'=>'bg-green-100 text-green-800','rejete'=>'bg-red-100 text-red-800',
];
$libellesStatut = [
    'soumis'=>'Nouveau','en_instruction'=>'En instruction','affecte'=>'Affecté','valide'=>'Validé',
    'en_cours'=>'En cours','termine'=>'Terminé','rejete'=>'Rejeté',
];
?>
<div class="max-w-5xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Dossiers du service</h1>
        <a href="<?= $base ?>/responsable" class="text-purple-600 hover:underline text-sm">← Tableau de bord</a>
    </div>
    <p class="text-gray-600 mb-6">Service <strong><?= htmlspecialchars($nomService ?? '—') ?></strong> · <?= count($soumissions) ?> dossier<?= count($soumissions) > 1 ? 's' : '' ?></p>

    <?php if (empty($soumissions)): ?>
        <div class="bg-white rounded-lg shadow-sm p-12 text-center text-gray-500">Aucun dossier affecté à ce service.</div>
    <?php else: ?>
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b text-left text-gray-600 uppercase text-xs">
                    <tr><th class="px-4 py-3">Référence</th><th class="px-4 py-3">Type</th><th class="px-4 py-3">Titre</th><th class="px-4 py-3">Statut</th><th class="px-4 py-3">Créé</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($soumissions as $s): ?>
                        <?php [$tl,$tb] = $s['type']==='projet' ? ['Projet','bg-green-100 text-green-800'] : ['Doléance','bg-orange-100 text-orange-800']; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-mono text-gray-700 whitespace-nowrap"><?= htmlspecialchars($s['reference']) ?></td>
                            <td class="px-4 py-3"><span class="<?= $tb ?> px-2 py-1 rounded text-xs font-medium"><?= $tl ?></span></td>
                            <td class="px-4 py-3 text-gray-900"><?= htmlspecialchars($s['titre']) ?></td>
                            <td class="px-4 py-3"><span class="<?= $couleursStatut[$s['statut']] ?? 'bg-gray-200' ?> px-2 py-1 rounded text-xs font-medium whitespace-nowrap"><?= htmlspecialchars($libellesStatut[$s['statut']] ?? $s['statut']) ?></span></td>
                            <td class="px-4 py-3 text-gray-500 whitespace-nowrap"><?= tempsRelatif($s['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>