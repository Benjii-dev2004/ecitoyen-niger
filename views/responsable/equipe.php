<?php
function badgeRole(string $role): string {
    return match ($role) {
        'responsable' => '<span class="bg-purple-100 text-purple-800 px-2 py-0.5 rounded text-xs font-semibold">Responsable</span>',
        'agent'       => '<span class="bg-blue-100 text-blue-800 px-2 py-0.5 rounded text-xs font-semibold">Agent</span>',
        default       => '',
    };
}
?>
<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Mon équipe</h1>
        <a href="<?= $base ?>/responsable" class="text-purple-600 hover:underline text-sm">← Tableau de bord</a>
    </div>
    <p class="text-gray-600 mb-6">Service <strong><?= htmlspecialchars($nomService ?? '—') ?></strong> · <?= count($equipe) ?> membre<?= count($equipe) > 1 ? 's' : '' ?></p>

    <?php if (empty($equipe)): ?>
        <div class="bg-white rounded-lg shadow-sm p-12 text-center text-gray-500">Aucun membre dans ce service.</div>
    <?php else: ?>
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b text-left text-gray-600 uppercase text-xs">
                    <tr><th class="px-4 py-3">Nom</th><th class="px-4 py-3">Rôle</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Téléphone</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($equipe as $m): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-900 font-medium"><?= htmlspecialchars($m['prenom']) ?> <?= htmlspecialchars($m['nom']) ?></td>
                            <td class="px-4 py-3"><?= badgeRole($m['role']) ?></td>
                            <td class="px-4 py-3 text-gray-600"><?= htmlspecialchars($m['email']) ?></td>
                            <td class="px-4 py-3 text-gray-600"><?= htmlspecialchars($m['telephone']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>