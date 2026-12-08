<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6"><?= htmlspecialchars($titre ?? 'KYC en attente') ?></h1>

    <?php if (!empty($flashSucces)): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6">
            <?= htmlspecialchars($flashSucces) ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($flashErreur)): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6">
            <?= htmlspecialchars($flashErreur) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($kycs)): ?>
        <p class="text-gray-600">Aucune demande KYC en attente.</p>
    <?php else: ?>
        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Porteur</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type pièce</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Numéro</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Recto</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Verso</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($kycs as $kyc): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?= htmlspecialchars($kyc['prenom'] . ' ' . $kyc['nom']) ?>
                                <div class="text-sm text-gray-500"><?= htmlspecialchars($kyc['email']) ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?= htmlspecialchars($kyc['type_piece']) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?= htmlspecialchars($kyc['numero_piece']) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if (!empty($kyc['piece_identite_recto'])): ?>
                                    <a href="<?= $base ?>/fichier/identite/<?= (int) $kyc['id_verification'] ?>/recto" target="_blank" rel="noopener" class="text-blue-600 hover:underline">Voir</a>
                                <?php else: ?>
                                    <span class="text-gray-400">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if (!empty($kyc['piece_identite_verso'])): ?>
                                    <a href="<?= $base ?>/fichier/identite/<?= (int) $kyc['id_verification'] ?>/verso" target="_blank" rel="noopener" class="text-blue-600 hover:underline">Voir</a>
                                <?php else: ?>
                                    <span class="text-gray-400">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap space-y-2">
                                <form action="<?= $base ?>/admin/kyc/valider/<?= (int) $kyc['id_verification'] ?>" method="POST" class="inline-block">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm">Valider</button>
                                </form>
                                <form action="<?= $base ?>/admin/kyc/rejeter/<?= (int) $kyc['id_verification'] ?>" method="POST" class="inline-block" onsubmit="return confirm('Confirmer le rejet ?');">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                    <input type="text" name="motif_rejet" placeholder="Motif" required class="border px-2 py-1 rounded text-sm w-32">
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">Rejeter</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
