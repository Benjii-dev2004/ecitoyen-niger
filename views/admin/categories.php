<?php
[$badgeDoleance, $badgeProjet] = ['bg-orange-100 text-orange-800', 'bg-green-100 text-green-800'];
?>
<div class="max-w-5xl mx-auto px-4 py-8">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Gestion des catégories</h1>
            <p class="text-gray-600 mt-1"><?= count($categories) ?> catégorie<?= count($categories) > 1 ? 's' : '' ?></p>
        </div>
        <a href="<?= $base ?>/admin/categories/creer" class="btn-primary text-center">Nouvelle catégorie</a>
    </div>

    <?php if (!empty($flashSucces)): ?>
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-3 rounded mb-4"><?= htmlspecialchars($flashSucces) ?></div>
    <?php endif; ?>
    <?php if (!empty($flashErreur)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-3 rounded mb-4"><?= htmlspecialchars($flashErreur) ?></div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b text-left text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Nom</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Service</th>
                    <th class="px-4 py-3">État</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($categories as $c): ?>
                    <tr class="hover:bg-gray-50 <?= !$c['actif'] ? 'opacity-50' : '' ?>">
                        <td class="px-4 py-3 text-gray-900 font-medium"><?= htmlspecialchars($c['nom']) ?></td>
                        <td class="px-4 py-3">
                            <span class="<?= $c['type'] === 'projet' ? $badgeProjet : $badgeDoleance ?> px-2 py-1 rounded text-xs font-medium">
                                <?= $c['type'] === 'projet' ? 'Projet' : 'Doléance' ?>
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-600"><?= htmlspecialchars($c['service_nom'] ?? '—') ?></td>
                        <td class="px-4 py-3">
                            <?php if ($c['actif']): ?>
                                <span class="text-green-600 text-xs font-medium">Active</span>
                            <?php else: ?>
                                <span class="text-gray-400 text-xs font-medium">Désactivée</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="<?= $base ?>/admin/categories/<?= $c['id_categorie'] ?>/modifier" class="text-blue-600 hover:underline text-xs font-medium mr-3">Modifier</a>
                            <form method="POST" action="<?= $base ?>/admin/categories/<?= $c['id_categorie'] ?>/toggle" class="inline">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                <?php if ($c['actif']): ?>
                                    <button type="submit" class="text-red-600 hover:underline text-xs font-medium">Désactiver</button>
                                <?php else: ?>
                                    <button type="submit" class="text-green-600 hover:underline text-xs font-medium">Réactiver</button>
                                <?php endif; ?>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>