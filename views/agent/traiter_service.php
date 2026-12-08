<?php
function tempsRelatif(string $dateSql): string {
    $t = strtotime($dateSql); $d = time() - $t;
    if ($d < 60) return "à l'instant";
    if ($d < 3600) return 'il y a ' . floor($d/60) . ' min';
    if ($d < 86400) return 'il y a ' . floor($d/3600) . ' h';
    if ($d < 604800) return 'il y a ' . floor($d/86400) . ' j';
    return date('d/m/Y à H:i', $t);
}
$couleursStatut = [
    'affecte'  => 'bg-blue-100 text-blue-800',
    'valide'   => 'bg-teal-100 text-teal-800',
    'en_cours' => 'bg-indigo-100 text-indigo-800',
    'termine'  => 'bg-green-100 text-green-800',
    'rejete'   => 'bg-red-100 text-red-800',
    'soumis'         => 'bg-gray-200 text-gray-800',
    'en_instruction' => 'bg-orange-100 text-orange-800',
];
$libellesStatut = [
    'affecte'  => 'Affecté', 'valide' => 'Validé', 'en_cours' => 'En cours',
    'termine'  => 'Terminé', 'rejete' => 'Rejeté',
    'soumis'   => 'Nouveau', 'en_instruction' => 'En instruction',
];
[$typeLibelle, $typeBadge] = $dossier['type'] === 'projet'
    ? ['Projet', 'bg-green-100 text-green-800']
    : ['Doléance', 'bg-orange-100 text-orange-800'];
?>

<div class="max-w-4xl mx-auto px-4 py-8">

    <a href="<?= $base ?>/agent/service" class="text-blue-600 hover:underline text-sm mb-4 inline-block">← Retour à mon service</a>

    <?php if (!empty($flashSucces)): ?>
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-3 rounded mb-4"><?= htmlspecialchars($flashSucces) ?></div>
    <?php endif; ?>
    <?php if (!empty($flashErreur)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-3 rounded mb-4"><?= htmlspecialchars($flashErreur) ?></div>
    <?php endif; ?>

    <!-- Détails -->
    <article class="bg-white rounded-lg shadow-md p-6 md:p-8 mb-6">
        <div class="flex flex-wrap items-center gap-2 mb-4 text-sm">
            <span class="font-mono font-semibold text-gray-700"><?= htmlspecialchars($dossier['reference']) ?></span>
            <span class="<?= $typeBadge ?> px-3 py-1 rounded font-medium"><?= $typeLibelle ?></span>
            <span class="<?= $couleursStatut[$dossier['statut']] ?? 'bg-gray-200' ?> px-3 py-1 rounded font-medium">
                <?= htmlspecialchars($libellesStatut[$dossier['statut']] ?? $dossier['statut']) ?>
            </span>
        </div>
        <h1 class="text-2xl font-bold text-gray-900 mb-4"><?= htmlspecialchars($dossier['titre']) ?></h1>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6 text-sm">
            <div><p class="text-xs uppercase text-gray-500 mb-1">Localisation</p>
                <p class="text-gray-800"><?= htmlspecialchars($dossier['region']) ?><?= !empty($dossier['quartier']) ? ' — ' . htmlspecialchars($dossier['quartier']) : '' ?></p></div>
            <div><p class="text-xs uppercase text-gray-500 mb-1">Contact</p>
                <p class="text-gray-800"><?= htmlspecialchars($dossier['contact_nom'] ?? '—') ?><?= !empty($dossier['contact_telephone']) ? ' · ' . htmlspecialchars($dossier['contact_telephone']) : '' ?></p></div>
        </div>
        <div><p class="text-xs uppercase text-gray-500 mb-2">Description</p>
            <p class="text-gray-800 whitespace-pre-line leading-relaxed"><?= htmlspecialchars($dossier['description']) ?></p></div>
    </article>

    <!-- Actions du service -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Traitement</h2>
        <?php if ($dossier['statut'] === 'affecte'): ?>
            <div class="flex flex-wrap gap-3">
                <form method="POST" action="<?= $base ?>/agent/service/<?= $dossier['id_soumission'] ?>/traiter">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                    <input type="hidden" name="action" value="demarrer">
                    <button type="submit" class="btn-primary">Démarrer les travaux</button>
                </form>
                <form method="POST" action="<?= $base ?>/agent/service/<?= $dossier['id_soumission'] ?>/traiter">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                    <input type="hidden" name="action" value="rejeter">
                    <button type="submit" class="btn-danger">Rejeter</button>
                </form>
            </div>
        <?php elseif ($dossier['statut'] === 'en_cours'): ?>
            <div class="flex flex-wrap gap-3">
                <form method="POST" action="<?= $base ?>/agent/service/<?= $dossier['id_soumission'] ?>/traiter">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                    <input type="hidden" name="action" value="terminer">
                    <button type="submit" class="btn-primary">Marquer comme terminé</button>
                </form>
                <form method="POST" action="<?= $base ?>/agent/service/<?= $dossier['id_soumission'] ?>/traiter">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                    <input type="hidden" name="action" value="rejeter">
                    <button type="submit" class="btn-danger">Abandonner</button>
                </form>
            </div>
        <?php else: ?>
            <p class="text-gray-600 text-sm">Dossier au statut « <strong><?= htmlspecialchars($libellesStatut[$dossier['statut']] ?? $dossier['statut']) ?></strong> ». Aucune action disponible.</p>
        <?php endif; ?>
    </div>

    <!-- Historique -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Historique</h2>
        <?php if (empty($historique)): ?>
            <p class="text-gray-500 text-sm">Aucun changement enregistré.</p>
        <?php else: ?>
            <ol class="space-y-4">
                <?php foreach ($historique as $h): ?>
                    <li class="flex gap-3">
                        <div class="flex-shrink-0 w-2 h-2 mt-2 rounded-full bg-blue-500"></div>
                        <div class="text-sm">
                            <p class="text-gray-800">
                                <span class="<?= $couleursStatut[$h['ancien_statut']] ?? 'bg-gray-100' ?> px-2 py-0.5 rounded text-xs"><?= htmlspecialchars($libellesStatut[$h['ancien_statut']] ?? ($h['ancien_statut'] ?? '—')) ?></span>
                                → <span class="<?= $couleursStatut[$h['nouveau_statut']] ?? 'bg-gray-100' ?> px-2 py-0.5 rounded text-xs"><?= htmlspecialchars($libellesStatut[$h['nouveau_statut']] ?? $h['nouveau_statut']) ?></span>
                            </p>
                            <p class="text-gray-400 text-xs mt-1">
                                <?php $auteur = !empty($h['modificateur_prenom']) ? $h['modificateur_prenom'] . ' ' . $h['modificateur_nom'] : 'Système'; ?>
                                <?= htmlspecialchars($auteur) ?> • <?= tempsRelatif($h['created_at']) ?>
                            </p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>
    </div>

</div>