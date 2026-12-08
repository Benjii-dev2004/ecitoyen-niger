<?php
// Utilitaire local (dette de duplication notée, cf. CLAUDE.md §4.3)
function tempsRelatif(string $d): string {
    $t = strtotime($d); $x = time() - $t;
    if ($x < 86400)  return "aujourd'hui";
    if ($x < 604800) return 'il y a ' . floor($x / 86400) . ' j';
    return date('d/m/Y', $t);
}

$couleursStatut = [
    'soumis'         => 'bg-gray-200 text-gray-800',
    'en_instruction' => 'bg-orange-100 text-orange-800',
    'affecte'        => 'bg-blue-100 text-blue-800',
    'valide'         => 'bg-teal-100 text-teal-800',
    'en_cours'       => 'bg-indigo-100 text-indigo-800',
    'termine'        => 'bg-green-100 text-green-800',
    'rejete'         => 'bg-red-100 text-red-800',
];
$libellesStatut = [
    'soumis'         => 'Nouveau',
    'en_instruction' => 'En instruction',
    'affecte'        => 'Affecté',
    'valide'         => 'Validé',
    'en_cours'       => 'En cours',
    'termine'        => 'Terminé',
    'rejete'         => 'Rejeté',
];
?>
<div class="max-w-6xl mx-auto px-4 py-8">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Toutes les soumissions</h1>
        <a href="<?= $base ?>/admin" class="text-red-600 hover:underline text-sm">← Tableau de bord</a>
    </div>

    <!-- Barre de filtres (GET) -->
    <form method="GET" action="<?= $base ?>/admin/soumissions" class="bg-white rounded-lg shadow-sm p-4 mb-6 flex flex-wrap items-end gap-4">
        <div>
            <label class="block text-xs font-medium text-gray-600 uppercase mb-1">Type</label>
            <select name="type" class="border rounded px-3 py-2 text-sm">
                <option value="">Tous les types</option>
                <option value="doleance" <?= ($filtreType ?? null) === 'doleance' ? 'selected' : '' ?>>Doléances</option>
                <option value="projet"   <?= ($filtreType ?? null) === 'projet'   ? 'selected' : '' ?>>Projets</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 uppercase mb-1">Statut</label>
            <select name="statut" class="border rounded px-3 py-2 text-sm">
                <option value="">Tous les statuts</option>
                <?php foreach ($libellesStatut as $cle => $libelle): ?>
                    <option value="<?= $cle ?>" <?= ($filtreStatut ?? null) === $cle ? 'selected' : '' ?>>
                        <?= htmlspecialchars($libelle) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn-primary">Filtrer</button>
        <a href="<?= $base ?>/admin/soumissions" class="btn-secondary">Réinitialiser</a>
    </form>

    <p class="text-gray-600 mb-4"><?= count($soumissions) ?> soumission<?= count($soumissions) > 1 ? 's' : '' ?></p>

    <?php if (empty($soumissions)): ?>
        <div class="bg-white rounded-lg shadow-sm p-12 text-center text-gray-500">
            Aucune soumission ne correspond à ces critères.
        </div>
    <?php else: ?>
        <div class="bg-white rounded-lg shadow-sm overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b text-left text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">Référence</th>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3">Titre</th>
                        <th class="px-4 py-3">Catégorie</th>
                        <th class="px-4 py-3">Service affecté</th>
                        <th class="px-4 py-3">Statut</th>
                        <th class="px-4 py-3">Créé</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($soumissions as $s): ?>
                        <?php [$typeLibelle, $typeBadge] = $s['type'] === 'projet'
                            ? ['Projet',   'bg-green-100 text-green-800']
                            : ['Doléance', 'bg-orange-100 text-orange-800']; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-mono text-gray-700 whitespace-nowrap"><?= htmlspecialchars($s['reference']) ?></td>
                            <td class="px-4 py-3"><span class="<?= $typeBadge ?> px-2 py-1 rounded text-xs font-medium"><?= $typeLibelle ?></span></td>
                            <td class="px-4 py-3 text-gray-900"><?= htmlspecialchars($s['titre']) ?></td>
                            <td class="px-4 py-3 text-gray-600"><?= htmlspecialchars($s['categorie_nom'] ?? '—') ?></td>
                            <td class="px-4 py-3 text-gray-600"><?= htmlspecialchars($s['service_nom'] ?? '—') ?></td>
                            <td class="px-4 py-3"><span class="<?= $couleursStatut[$s['statut']] ?? 'bg-gray-200' ?> px-2 py-1 rounded text-xs font-medium whitespace-nowrap"><?= htmlspecialchars($libellesStatut[$s['statut']] ?? $s['statut']) ?></span></td>
                            <td class="px-4 py-3 text-gray-500 whitespace-nowrap"><?= tempsRelatif($s['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
