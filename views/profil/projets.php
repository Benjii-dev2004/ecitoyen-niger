<?php
// ============================================================
// FONCTIONS UTILITAIRES LOCALES
// (dupliquées des vues fil public — dette notée, à factoriser globalement)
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
    'rejete'         => 'bg-red-100 text-red-800',     // absent du fil public
    'en_cours'       => 'bg-indigo-100 text-indigo-800',
    'termine'        => 'bg-green-100 text-green-800',
];

$libellesStatut = [
    'soumis'         => 'Nouveau',
    'en_instruction' => 'En instruction',
    'affecte'        => 'Affecté',
    'valide'         => 'Validé',
    'rejete'         => 'Rejeté',                       // 
    'en_cours'       => 'En cours',
    'termine'        => 'Terminé',
];
?>

<div class="max-w-4xl mx-auto px-4 py-8">

    <!-- En-tête -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Mes projets</h1>
            <p class="text-gray-600 mt-1">
                <?= count($projets) ?> projet<?= count($projets) > 1 ? 's' : '' ?> soumis
            </p>
        </div>
        <a href="<?= $base ?>/profil" class="text-green-600 hover:underline text-sm">
            ← Retour au tableau de bord
        </a>
    </div>

    <!-- ============================================ -->
    <!-- ÉTAT VIDE : aucun projet soumis              -->
    <!-- ============================================ -->
    <?php if (empty($projets)): ?>
        <div class="bg-white rounded-lg shadow-sm p-12 text-center">
            <p class="text-5xl mb-4"></p>
            <p class="text-gray-700 text-lg mb-2">Vous n'avez pas encore soumis de projet.</p>
            <p class="text-gray-500 mb-6">
                Lancez votre première initiative citoyenne dès maintenant.
            </p>
            <a href="<?= $base ?>/projets/creer" class="btn-primary">
                Soumettre un projet
            </a>
        </div>
    <?php else: ?>

        <!-- ============================================ -->
        <!-- LISTE DES PROJETS DU PORTEUR                 -->
        <!-- ============================================ -->
        <div class="space-y-4">
            <?php foreach ($projets as $proj): ?>
                <article class="bg-white rounded-lg shadow-sm hover:shadow-md transition p-5 relative group">

                    <!-- Lien stretched : toute la carte cliquable -->
                    <a href="<?= $base ?>/projets/<?= $proj['id_soumission'] ?>"
                       class="absolute inset-0 z-10"
                       aria-label="Voir le projet <?= htmlspecialchars($proj['reference']) ?>">
                    </a>

                    <!-- Ligne 1 : référence + badge statut -->
                    <div class="flex flex-wrap items-center gap-2 mb-3 text-xs">
                        <span class="font-mono font-semibold text-gray-700">
                            <?= htmlspecialchars($proj['reference']) ?>
                        </span>
                        <span class="text-gray-400">•</span>
                        <span class="<?= $couleursStatut[$proj['statut']] ?? 'bg-gray-200' ?> px-2 py-1 rounded font-medium">
                            <?= htmlspecialchars($libellesStatut[$proj['statut']] ?? $proj['statut']) ?>
                        </span>
                    </div>

                    <!-- Titre -->
                    <h2 class="text-xl font-semibold text-gray-900 mb-2 group-hover:text-green-600 transition">
                        <?= htmlspecialchars($proj['titre']) ?>
                    </h2>

                    <!-- Métadonnées : catégorie + localisation -->
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-gray-600 mb-3">
                        <span><?= htmlspecialchars($proj['categorie_nom'] ?? 'Sans catégorie') ?></span>
                        <span class="text-gray-400">•</span>
                        <span><?= htmlspecialchars($proj['region']) ?></span>
                        <?php if (!empty($proj['organisation'])): ?>
                            <span class="text-gray-400">•</span>
                            <span><?= htmlspecialchars($proj['organisation']) ?></span>
                        <?php endif; ?>
                    </div>

                    <!-- Pied : date + soutiens -->
                    <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-gray-100 text-sm">
                        <span class="text-gray-500">
                            Soumis <?= tempsRelatif($proj['created_at']) ?>
                        </span>
                        <span class="text-green-600 font-semibold">
                            <?= (int) $proj['nb_soutiens'] ?> soutien<?= $proj['nb_soutiens'] > 1 ? 's' : '' ?>
                        </span>
                    </div>

                </article>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>

</div>