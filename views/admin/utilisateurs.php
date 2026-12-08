<?php
function badgeRole(string $role): string {
    return match ($role) {
        'admin'          => '<span class="bg-red-100 text-red-800 px-2 py-0.5 rounded text-xs font-semibold">Admin</span>',
        'responsable'    => '<span class="bg-purple-100 text-purple-800 px-2 py-0.5 rounded text-xs font-semibold">Responsable</span>',
        'agent'          => '<span class="bg-blue-100 text-blue-800 px-2 py-0.5 rounded text-xs font-semibold">Agent</span>',
        'porteur_projet' => '<span class="bg-green-100 text-green-800 px-2 py-0.5 rounded text-xs font-semibold">Porteur</span>',
        default          => '',
    };
}
?>
<div class="max-w-6xl mx-auto px-4 py-8">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Gestion des utilisateurs</h1>
            <p class="text-gray-600 mt-1"><?= count($utilisateurs) ?> compte<?= count($utilisateurs) > 1 ? 's' : '' ?></p>
        </div>
        <a href="<?= $base ?>/admin/utilisateurs/creer" class="btn-primary text-center">Nouveau compte</a>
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
                    <th class="px-4 py-3">Rôle</th>
                    <th class="px-4 py-3">Service</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">État</th>
                    <th class="px-4 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($utilisateurs as $u): ?>
                    <tr class="hover:bg-gray-50 <?= !$u['actif'] ? 'opacity-50' : '' ?>">
                        <td class="px-4 py-3 text-gray-900 font-medium"><?= htmlspecialchars($u['prenom']) ?> <?= htmlspecialchars($u['nom']) ?></td>
                        <td class="px-4 py-3"><?= badgeRole($u['role']) ?></td>
                        <td class="px-4 py-3 text-gray-600"><?= htmlspecialchars($u['service_nom'] ?? '—') ?></td>
                        <td class="px-4 py-3 text-gray-600"><?= htmlspecialchars($u['email']) ?></td>
                        <td class="px-4 py-3">
                            <?php if ($u['actif']): ?>
                                <span class="text-green-600 text-xs font-medium">Actif</span>
                            <?php else: ?>
                                <span class="text-gray-400 text-xs font-medium">Désactivé</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="<?= $base ?>/admin/utilisateurs/<?= $u['id_user'] ?>/toggle" class="inline">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                <?php if ($u['actif']): ?>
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