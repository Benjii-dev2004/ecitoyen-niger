<?php
// ============================================================
// FONCTIONS UTILITAIRES LOCALES
// (dupliquées — dette notée, à factoriser globalement)
// ============================================================

function tempsRelatif(string $dateSql): string {
    $timestamp = strtotime($dateSql);
    $diff = time() - $timestamp;
    if ($diff < 60)        return "à l'instant";
    if ($diff < 3600)      return 'il y a ' . floor($diff / 60) . ' min';
    if ($diff < 86400)     return 'il y a ' . floor($diff / 3600) . ' h';
    if ($diff < 604800)    return 'il y a ' . floor($diff / 86400) . ' jour' . (floor($diff / 86400) > 1 ? 's' : '');
    if ($diff < 2592000)   return 'il y a ' . floor($diff / 604800) . ' sem.';
    return date('d/m/Y', $timestamp);
}

// Mapping badges statut — INCLUT 'rejete' (cette page affiche les rejetés)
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
    'soumis'         => 'Nouvelle',      // ← adapté (féminin : "une doléance")
    'en_instruction' => 'En instruction',
    'affecte'        => 'Affectée',      // ← adapté
    'valide'         => 'Validée',       // ← adapté
    'rejete'         => 'Rejetée',       // ← adapté
    'en_cours'       => 'En cours',
    'termine'        => 'Terminée',      // ← adapté
];

// ← adapté : mapping de l'urgence (spécifique aux doléances)
$couleursUrgence = [
    'faible'   => 'bg-gray-100 text-gray-700',
    'moyenne'  => 'bg-yellow-100 text-yellow-800',
    'elevee'   => 'bg-orange-100 text-orange-800',
    'critique' => 'bg-red-100 text-red-800',
];
?>

<div class="max-w-4xl mx-auto px-4 py-8">

    <!-- En-tête -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Mes doléances</h1>  <!-- ← adapté -->
            <p class="text-gray-600 mt-1">
                <?= count($doleances) ?> doléance<?= count($doleances) > 1 ? 's' : '' ?> soumise<?= count($doleances) > 1 ? 's' : '' ?>  <!-- ← adapté -->
            </p>
        </div>
        <a href="<?= $base ?>/profil" class="text-green-600 hover:underline text-sm">
            ← Retour au tableau de bord
        </a>
    </div>

    <!-- ÉTAT VIDE -->
    <?php if (empty($doleances)): ?>                                        <!-- ← adapté -->
        <div class="bg-white rounded-lg shadow-sm p-12 text-center">
            <p class="text-5xl mb-4"></p>
            <p class="text-gray-700 text-lg mb-2">Vous n'avez pas encore soumis de doléance.</p>  <!-- ← adapté -->
            <p class="text-gray-500 mb-6">
                Signalez un problème dans votre quartier dès maintenant.
            </p>
            <a href="<?= $base ?>/doleances/creer" class="btn-primary">     <!-- ← adapté -->
                Soumettre une doléance
            </a>
        </div>
    <?php else: ?>

        <!-- LISTE DES DOLÉANCES DU PORTEUR -->
        <div class="space-y-4">
            <?php foreach ($doleances as $dol): ?>                          <!-- ← adapté -->
                <article class="bg-white rounded-lg shadow-sm hover:shadow-md transition p-5 relative group">

                    <!-- Lien stretched -->
                    <a href="<?= $base ?>/doleances/<?= $dol['id_soumission'] ?>"  <!-- ← adapté -->
                       class="absolute inset-0 z-10"
                       aria-label="Voir la doléance <?= htmlspecialchars($dol['reference']) ?>">
                    </a>

                    <!-- Ligne 1 : référence + badge statut + badge urgence -->
                    <div class="flex flex-wrap items-center gap-2 mb-3 text-xs">
                        <span class="font-mono font-semibold text-gray-700">
                            <?= htmlspecialchars($dol['reference']) ?>
                        </span>
                        <span class="text-gray-400">•</span>
                        <span class="<?= $couleursStatut[$dol['statut']] ?? 'bg-gray-200' ?> px-2 py-1 rounded font-medium">
                            <?= htmlspecialchars($libellesStatut[$dol['statut']] ?? $dol['statut']) ?>
                        </span>
                        <?php if (!empty($dol['urgence'])): ?>              <!-- ← adapté : badge urgence -->
                            <span class="<?= $couleursUrgence[$dol['urgence']] ?? 'bg-gray-100' ?> px-2 py-1 rounded font-medium">
                                <?= htmlspecialchars(ucfirst($dol['urgence'])) ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Titre -->
                    <h2 class="text-xl font-semibold text-gray-900 mb-2 group-hover:text-orange-600 transition">  <!-- ← adapté couleur -->
                        <?= htmlspecialchars($dol['titre']) ?>
                    </h2>

                    <!-- Métadonnées : catégorie + localisation -->
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-gray-600 mb-3">
                        <span><?= htmlspecialchars($dol['categorie_nom'] ?? 'Sans catégorie') ?></span>
                        <span class="text-gray-400">•</span>
                        <span><?= htmlspecialchars($dol['region']) ?></span>
                    </div>

                    <!-- Pied : date + soutiens -->
                    <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-gray-100 text-sm">
                        <span class="text-gray-500">
                            Soumise <?= tempsRelatif($dol['created_at']) ?>  <!-- ← adapté -->
                        </span>
                        <span class="text-orange-600 font-semibold">       <!-- ← adapté couleur -->
                            <?= (int) $dol['nb_soutiens'] ?> soutien<?= $dol['nb_soutiens'] > 1 ? 's' : '' ?>
                        </span>
                    </div>

                </article>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>

</div>