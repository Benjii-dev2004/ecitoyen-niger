<?php
// ============================================================
// FONCTIONS / MAPPINGS LOCAUX
// ============================================================

function tempsRelatif(string $dateSql): string {
    $timestamp = strtotime($dateSql);
    $diff = time() - $timestamp;
    if ($diff < 60)        return "à l'instant";
    if ($diff < 3600)      return 'il y a ' . floor($diff / 60) . ' min';
    if ($diff < 86400)     return 'il y a ' . floor($diff / 3600) . ' h';
    if ($diff < 604800)    return 'il y a ' . floor($diff / 86400) . ' jour' . (floor($diff / 86400) > 1 ? 's' : '');
    return date('d/m/Y à H:i', $timestamp);
}

// Badges pour TOUS les statuts (cette page peut afficher n'importe quel statut)
$couleursStatut = [
    'soumis'         => 'bg-gray-200 text-gray-800',
    'en_instruction' => 'bg-orange-100 text-orange-800',
    'affecte'        => 'bg-blue-100 text-blue-800',
    'valide'         => 'bg-teal-100 text-teal-800',
    'rejete'         => 'bg-red-100 text-red-800',
    'en_cours'       => 'bg-indigo-100 text-indigo-800',
    'termine'        => 'bg-green-100 text-green-800',
];
$libellesStatut = [
    'soumis'         => 'Nouveau',
    'en_instruction' => 'En instruction',
    'affecte'        => 'Affecté',
    'valide'         => 'Validé',
    'rejete'         => 'Rejeté',
    'en_cours'       => 'En cours',
    'termine'        => 'Terminé',
];

// Type → libellé + couleur
[$typeLibelle, $typeBadge] = $dossier['type'] === 'projet'
    ? ['Projet',   'bg-green-100 text-green-800']
    : ['Doléance', 'bg-orange-100 text-orange-800'];
?>

<div class="max-w-4xl mx-auto px-4 py-8">

    <!-- Retour à la file -->
    <a href="<?= $base ?>/agent/soumissions" class="text-blue-600 hover:underline text-sm mb-4 inline-block">
        ← Retour à la file d'instruction
    </a>

    <!-- Flash messages -->
    <?php if (!empty($flashSucces)): ?>
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-3 rounded mb-4">
            <?= htmlspecialchars($flashSucces) ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($flashErreur)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-3 rounded mb-4">
            <?= htmlspecialchars($flashErreur) ?>
        </div>
    <?php endif; ?>

    <!-- ============================================ -->
    <!-- BLOC 1 : DÉTAILS DU DOSSIER                   -->
    <!-- ============================================ -->
    <article class="bg-white rounded-lg shadow-md p-6 md:p-8 mb-6">

        <!-- Référence + badges -->
        <div class="flex flex-wrap items-center gap-2 mb-4 text-sm">
            <span class="font-mono font-semibold text-gray-700"><?= htmlspecialchars($dossier['reference']) ?></span>
            <span class="<?= $typeBadge ?> px-3 py-1 rounded font-medium"><?= $typeLibelle ?></span>
            <span class="<?= $couleursStatut[$dossier['statut']] ?? 'bg-gray-200' ?> px-3 py-1 rounded font-medium">
                <?= htmlspecialchars($libellesStatut[$dossier['statut']] ?? $dossier['statut']) ?>
            </span>
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-4"><?= htmlspecialchars($dossier['titre']) ?></h1>

        <!-- Métadonnées -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6 pb-6 border-b text-sm">
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Localisation</p>
                <p class="text-gray-800">
                    <?= htmlspecialchars($dossier['region']) ?>
                    <?= !empty($dossier['commune']) ? ', ' . htmlspecialchars($dossier['commune']) : '' ?>
                    <?= !empty($dossier['quartier']) ? ' — ' . htmlspecialchars($dossier['quartier']) : '' ?>
                </p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Catégorie</p>
                <p class="text-gray-800"><?= htmlspecialchars($dossier['categorie_nom'] ?? 'Sans catégorie') ?></p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Contact citoyen</p>
                <p class="text-gray-800">
                    <?= htmlspecialchars($dossier['contact_nom'] ?? '—') ?>
                    <?php if (!empty($dossier['contact_telephone'])): ?>
                        <br><span class="text-gray-600"><?= htmlspecialchars($dossier['contact_telephone']) ?></span>
                    <?php endif; ?>
                </p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Reçu</p>
                <p class="text-gray-800"><?= tempsRelatif($dossier['created_at']) ?></p>
            </div>
        </div>

        <!-- Champs métier selon le type -->
        <?php if ($dossier['type'] === 'doleance' && !empty($dossier['urgence'])): ?>
            <div class="mb-4">
                <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Urgence déclarée</p>
                <p class="text-gray-800"><?= htmlspecialchars(ucfirst($dossier['urgence'])) ?></p>
            </div>
        <?php endif; ?>

        <?php if ($dossier['type'] === 'projet'): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4 text-sm">
                <?php if (!empty($dossier['organisation_porteuse'])): ?>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Organisation</p>
                        <p class="text-gray-800"><?= htmlspecialchars($dossier['organisation_porteuse']) ?></p>
                    </div>
                <?php endif; ?>
                <?php if (!empty($dossier['budget_estime'])): ?>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Budget estimé</p>
                        <p class="text-gray-800"><?= number_format((float) $dossier['budget_estime'], 0, ',', ' ') ?> XOF</p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Description -->
        <div>
            <p class="text-xs uppercase tracking-wide text-gray-500 mb-2">Description</p>
            <p class="text-gray-800 whitespace-pre-line leading-relaxed"><?= htmlspecialchars($dossier['description']) ?></p>
        </div>

    </article>

    <!-- ============================================ -->
    <!-- BLOC IA : suggestion de catégorie (Claude)    -->
    <!-- ============================================ -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-3">Assistant IA</h2>

        <?php if (!empty($dossier['categorie_suggeree_nom'])): ?>
            <p class="text-sm text-gray-800 mb-3">
                Catégorie suggérée :
                <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded font-medium">
                    <?= htmlspecialchars($dossier['categorie_suggeree_nom']) ?>
                </span>
                <span class="text-gray-400 text-xs">(à valider par vous)</span>
            </p>
        <?php else: ?>
            <p class="text-sm text-gray-500 mb-3">Aucune suggestion pour l'instant.</p>
        <?php endif; ?>

        <form method="POST" action="<?= $base ?>/agent/soumissions/<?= $dossier['id_soumission'] ?>/categoriser">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
            <button type="submit" class="btn-secondary">Suggérer une catégorie (IA)</button>
        </form>
    </div>

    <!-- ============================================ -->
    <!-- BLOC 2 : ACTIONS D'INSTRUCTION                -->
    <!-- (boutons selon la machine à états)            -->
    <!-- ============================================ -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Actions d'instruction</h2>

        <?php if ($dossier['statut'] === 'soumis'): ?>
            <!-- Dossier nouveau : prendre en charge OU rejeter -->
            <div class="flex flex-wrap gap-3">
                <form method="POST" action="<?= $base ?>/agent/soumissions/<?= $dossier['id_soumission'] ?>/traiter">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                    <input type="hidden" name="action" value="prendre_en_charge">
                    <button type="submit" class="btn-primary">Prendre en charge</button>
                </form>
                <form method="POST" action="<?= $base ?>/agent/soumissions/<?= $dossier['id_soumission'] ?>/traiter">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                    <input type="hidden" name="action" value="rejeter">
                    <button type="submit" class="btn-danger">Rejeter</button>
                </form>
            </div>

        <?php elseif ($dossier['statut'] === 'en_instruction'): ?>
            <!-- En instruction : affecter à un service OU rejeter -->
            <form method="POST" action="<?= $base ?>/agent/soumissions/<?= $dossier['id_soumission'] ?>/traiter" class="mb-4">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                <input type="hidden" name="action" value="affecter">
                <label class="block text-sm font-medium text-gray-700 mb-2">Affecter à un service</label>
                <div class="flex flex-wrap gap-3 items-end">
                    <select name="id_service" required class="border border-gray-300 rounded px-3 py-2 min-w-[220px]">
                        <option value="">— Choisir un service —</option>
                        <?php foreach ($services as $serv): ?>
                            <option value="<?= $serv['id_service'] ?>"><?= htmlspecialchars($serv['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn-primary">Affecter</button>
                </div>
            </form>
            <form method="POST" action="<?= $base ?>/agent/soumissions/<?= $dossier['id_soumission'] ?>/traiter">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                <input type="hidden" name="action" value="rejeter">
                <button type="submit" class="btn-danger">Rejeter</button>
            </form>

        <?php else: ?>
            <!-- Aucun statut actionnable par l'agent -->
            <p class="text-gray-600 text-sm">
                Ce dossier est au statut «&nbsp;<strong><?= htmlspecialchars($libellesStatut[$dossier['statut']] ?? $dossier['statut']) ?></strong>&nbsp;».
                Aucune action d'instruction n'est disponible à ce stade.
            </p>
        <?php endif; ?>
    </div>

    <!-- ============================================ -->
    <!-- BLOC 3 : TIMELINE DE L'HISTORIQUE             -->
    <!-- ============================================ -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Historique du dossier</h2>

        <?php if (empty($historique)): ?>
            <p class="text-gray-500 text-sm">
                Aucun changement enregistré — ce dossier vient d'arriver et n'a pas encore été traité.
            </p>
        <?php else: ?>
            <ol class="space-y-4">
                <?php foreach ($historique as $h): ?>
                    <li class="flex gap-3">
                        <div class="flex-shrink-0 w-2 h-2 mt-2 rounded-full bg-blue-500"></div>
                        <div class="text-sm">
                            <p class="text-gray-800">
                                <span class="<?= $couleursStatut[$h['ancien_statut']] ?? 'bg-gray-100' ?> px-2 py-0.5 rounded text-xs">
                                    <?= htmlspecialchars($libellesStatut[$h['ancien_statut']] ?? ($h['ancien_statut'] ?? '—')) ?>
                                </span>
                                →
                                <span class="<?= $couleursStatut[$h['nouveau_statut']] ?? 'bg-gray-100' ?> px-2 py-0.5 rounded text-xs">
                                    <?= htmlspecialchars($libellesStatut[$h['nouveau_statut']] ?? $h['nouveau_statut']) ?>
                                </span>
                            </p>
                            <?php if (!empty($h['commentaire'])): ?>
                                <p class="text-gray-600 mt-1 italic">« <?= htmlspecialchars($h['commentaire']) ?> »</p>
                            <?php endif; ?>
                            <p class="text-gray-400 text-xs mt-1">
                                <?php
                                $auteur = !empty($h['modificateur_prenom'])
                                    ? $h['modificateur_prenom'] . ' ' . $h['modificateur_nom']
                                    : 'Système';
                                ?>
                                <?= htmlspecialchars($auteur) ?> • <?= tempsRelatif($h['created_at']) ?>
                            </p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>
    </div>

</div>