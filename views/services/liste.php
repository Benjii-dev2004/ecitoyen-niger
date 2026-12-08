<div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex justify-between items-center mb-6 pb-4 border-b">
        <div>
            <h2 class="text-2xl font-bold">Services administratifs</h2>
            <p class="text-sm text-gray-600 mt-1"><?= $total ?> service<?= $total > 1 ? 's' : '' ?> enregistré<?= $total > 1 ? 's' : '' ?></p>
        </div>
        <a href="/ecitoyen-niger/public/services/creer" class="btn-primary">
            Nouveau service
        </a>
    </div>

    <?php if (empty($services)): ?>
        <div class="text-center py-12 text-gray-500">
            <p>Aucun service enregistré pour le moment.</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-50 border-b">
                        <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">ID</th>
                        <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Nom du service</th>
                        <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Email</th>
                        <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Téléphone</th>
                        <th class="text-right px-4 py-3 text-sm font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($services as $service): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm text-gray-600">#<?= $service['id_service'] ?></td>
                            <td class="px-4 py-3">
                                <a href="/ecitoyen-niger/public/services/<?= $service['id_service'] ?>" 
                                   class="font-semibold hover:underline" 
                                   style="color: var(--niger-orange);">
                                    <?= htmlspecialchars($service['nom']) ?>
                                </a>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600"><?= htmlspecialchars($service['contact_email'] ?? '—') ?></td>
                            <td class="px-4 py-3 text-sm text-gray-600"><?= htmlspecialchars($service['contact_telephone'] ?? '—') ?></td>
                            <td class="px-4 py-3 text-right">
                                <a href="/ecitoyen-niger/public/services/<?= $service['id_service'] ?>" class="text-sm text-blue-600 hover:underline mr-3">Voir</a>
                                <a href="/ecitoyen-niger/public/services/<?= $service['id_service'] ?>/modifier" class="text-sm text-orange-600 hover:underline mr-3">Modifier</a>
                                <form method="POST" action="/ecitoyen-niger/public/services/<?= $service['id_service'] ?>/supprimer" class="inline" onsubmit="return confirm('Confirmer la suppression ?');">
                                    <button type="submit" class="text-sm text-red-600 hover:underline">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>