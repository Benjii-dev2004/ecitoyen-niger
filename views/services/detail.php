<div class="bg-white rounded-lg shadow-sm p-6">
    <div class="mb-4">
        <a href="/ecitoyen-niger/public/services" class="text-sm text-gray-600 hover:underline">← Retour à la liste</a>
    </div>

    <div class="flex justify-between items-start mb-6 pb-4 border-b">
        <div>
            <p class="text-xs text-gray-500 uppercase tracking-wide">Service administratif</p>
            <h2 class="text-2xl font-bold mt-1"><?= htmlspecialchars($service['nom']) ?></h2>
            <p class="text-sm text-gray-600 mt-1">Identifiant : #<?= $service['id_service'] ?></p>
        </div>
        <div>
            <a href="/ecitoyen-niger/public/services/<?= $service['id_service'] ?>/modifier" class="btn-primary">
                Modifier
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h3 class="font-semibold text-gray-700 mb-2">Description</h3>
            <p class="text-gray-600">
                <?= htmlspecialchars($service['description'] ?? 'Aucune description disponible.') ?>
            </p>
        </div>
        
        <div>
            <h3 class="font-semibold text-gray-700 mb-2">Contact</h3>
            <ul class="space-y-2 text-sm">
                <li>
                    <span class="text-gray-500">Email :</span>
                    <span class="ml-2"><?= htmlspecialchars($service['contact_email'] ?? '—') ?></span>
                </li>
                <li>
                    <span class="text-gray-500">Téléphone :</span>
                    <span class="ml-2"><?= htmlspecialchars($service['contact_telephone'] ?? '—') ?></span>
                </li>
            </ul>
        </div>
    </div>

    <div class="mt-8 pt-4 border-t text-xs text-gray-500">
        <p>Créé le : <?= date('d/m/Y à H:i', strtotime($service['created_at'])) ?></p>
        <?php if ($service['updated_at'] !== $service['created_at']): ?>
            <p>Dernière modification : <?= date('d/m/Y à H:i', strtotime($service['updated_at'])) ?></p>
        <?php endif; ?>
    </div>
</div>