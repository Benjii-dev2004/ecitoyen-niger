<?php
// ============================================================
// FONCTIONS UTILITAIRES LOCALES DE LA VUE
// ============================================================

/**
 * Tronque un texte au mot le plus proche (sans couper un mot en deux).
 */
function tronquerMot(string $texte, int $longueurMax = 200): string {
    if (strlen($texte) <= $longueurMax) {
        return $texte;
    }
    $tronque = substr($texte, 0, $longueurMax);
    $dernierEspace = strrpos($tronque, ' ');
    return ($dernierEspace !== false)
        ? substr($tronque, 0, $dernierEspace) . '…'
        : $tronque . '…';
}

/**
 * Affichage relatif du temps écoulé ("il y a 2 jours", etc.).
 */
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

/**
 * Anonymise le nom du soumetteur ("Ousmane Maiga" → "Ousmane M.")
 */
function anonymiserNom(?string $nomComplet): string {
    if (empty($nomComplet)) return 'Anonyme';
    $parties = explode(' ', trim($nomComplet), 2);
    $prenom = $parties[0];
    $initiale = isset($parties[1]) ? ' ' . strtoupper(substr($parties[1], 0, 1)) . '.' : '';
    return $prenom . $initiale;
}

/**
 * Construit une URL en conservant les filtres actuels mais en remplaçant un paramètre.
 */
function construireUrl(string $base, array $filtreActuel, array $modifications = [], int $page = 1): string {
    $params = array_filter([
        'categorie' => $filtreActuel['id_categorie'] ?? null,
        'statut'    => $filtreActuel['statut'] ?? null,
        'tri'       => $filtreActuel['tri'] ?? null,
    ], fn($v) => $v !== null && $v !== '');

    $params = array_merge($params, $modifications);
    $params['page'] = $page;

    $query = http_build_query($params);
    return $base . '/doleances' . ($query ? '?' . $query : '');
}

// Mapping des badges
$couleursStatut = [
    'soumis'         => 'bg-gray-200 text-gray-800',
    'en_instruction' => 'bg-orange-100 text-orange-800',
    'affecte'        => 'bg-blue-100 text-blue-800',
    'valide'         => 'bg-teal-100 text-teal-800',
    'en_cours'       => 'bg-indigo-100 text-indigo-800',
    'termine'        => 'bg-green-100 text-green-800',
];

$libellesStatut = [
    'soumis'         => 'Nouvelle',
    'en_instruction' => 'En instruction',
    'affecte'        => 'Affectée',
    'valide'         => 'Validée',
    'en_cours'       => 'En cours',
    'termine'        => 'Terminée',
];

$couleursUrgence = [
    'faible'   => 'bg-green-100 text-green-800',
    'moyenne'  => 'bg-yellow-100 text-yellow-800',
    'haute'    => 'bg-orange-100 text-orange-800',
    'critique' => 'bg-red-100 text-red-800',
];

$libellesUrgence = [
    'faible'   => 'Faible',
    'moyenne'  => 'Moyenne',
    'haute'    => 'Haute',
    'critique' => 'Critique',
];

// Liseré gauche de la carte selon l'urgence (lecture rapide).
// Style inline car Tailwind v2 ne gère pas les couleurs de bordure par côté.
$bordureUrgence = [
    'faible'   => '#4ade80',
    'moyenne'  => '#facc15',
    'haute'    => '#E05206',
    'critique' => '#ef4444',
];
?>

<div class="max-w-5xl mx-auto px-4 py-8">

    <!-- ============================================ -->
    <!-- EN-TÊTE                                       -->
    <!-- ============================================ -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                Fil des doléances
            </h1>
            <p class="text-gray-600 mt-1">
                <?= $totalDoleances ?> doléance<?= $totalDoleances > 1 ? 's' : '' ?> au total
            </p>
        </div>
        <a href="<?= $base ?>/doleances/creer" class="btn-primary text-center">
            Soumettre une doléance
        </a>
    </div>

    <!-- ============================================ -->
    <!-- FILTRES + TRI                                 -->
    <!-- ============================================ -->
    <form method="GET" action="<?= $base ?>/doleances" class="bg-white rounded-lg shadow-sm p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
            <!-- Filtre catégorie -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                <select name="categorie" class="w-full border border-gray-300 rounded px-3 py-2">
                    <option value="">Toutes</option>
                    <?php foreach ($categories as $cat): ?>
                        <option
                            value="<?= $cat['id_categorie'] ?>"
                            <?= ($filtreActuel['id_categorie'] == $cat['id_categorie']) ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($cat['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Filtre statut -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                <select name="statut" class="w-full border border-gray-300 rounded px-3 py-2">
                    <option value="">Tous</option>
                    <?php foreach ($libellesStatut as $valeur => $libelle): ?>
                        <option
                            value="<?= $valeur ?>"
                            <?= ($filtreActuel['statut'] === $valeur) ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($libelle) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Tri -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Trier par</label>
                <select name="tri" class="w-full border border-gray-300 rounded px-3 py-2">
                    <option value="date" <?= ($filtreActuel['tri'] === 'date') ? 'selected' : '' ?>>Plus récentes</option>
                    <option value="popularite" <?= ($filtreActuel['tri'] === 'popularite') ? 'selected' : '' ?>>Plus populaires</option>
                </select>
            </div>

            <!-- Boutons -->
            <div class="flex gap-2">
                <button type="submit" class="btn-primary flex-1">Appliquer</button>
                <a href="<?= $base ?>/doleances" class="btn-secondary flex-1 text-center">Reset</a>
            </div>
        </div>
    </form>

    <!-- ============================================ -->
    <!-- LISTE DES DOLÉANCES                           -->
    <!-- ============================================ -->
    <?php if (empty($doleances)): ?>
        <div class="bg-white rounded-lg shadow-sm p-12 text-center">
            <p class="text-gray-500 text-lg">
                Aucune doléance ne correspond à votre recherche.
            </p>
            <a href="<?= $base ?>/doleances" class="text-orange-600 hover:underline mt-3 inline-block">
                ← Voir toutes les doléances
            </a>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($doleances as $dol): ?>
              <article class="bg-white rounded-xl shadow-sm hover:shadow-md transition p-5 relative group border border-gray-100"
                       style="border-left: 4px solid <?= $bordureUrgence[$dol['urgence']] ?? '#d1d5db' ?>;">

    <!-- Lien "stretched" : couvre toute la carte, invisible mais cliquable -->
    <a href="<?= $base ?>/doleances/<?= $dol['id_soumission'] ?>"
       class="absolute inset-0 z-10"
       aria-label="Voir la doléance <?= htmlspecialchars($dol['reference']) ?>">
    </a>

    <!-- Ligne 1 : référence + badges -->
    <div class="flex flex-wrap items-center gap-2 mb-3 text-xs">
        <span class="font-mono font-semibold text-gray-700">
            <?= htmlspecialchars($dol['reference']) ?>
        </span>
        <span class="text-gray-400">•</span>
        <span class="<?= $couleursStatut[$dol['statut']] ?? 'bg-gray-200' ?> px-2 py-1 rounded font-medium">
            <?= htmlspecialchars($libellesStatut[$dol['statut']] ?? $dol['statut']) ?>
        </span>
        <span class="<?= $couleursUrgence[$dol['urgence']] ?? 'bg-gray-200' ?> px-2 py-1 rounded font-medium">
            <?= htmlspecialchars($libellesUrgence[$dol['urgence']] ?? $dol['urgence']) ?>
        </span>
    </div>

    <!-- Titre (plus de balise <a>, c'est la carte qui est cliquable maintenant) -->
    <h2 class="text-xl font-semibold text-gray-900 mb-2 group-hover:text-orange-600 transition">
        <?= htmlspecialchars($dol['titre']) ?>
    </h2>

    <!-- Extrait description -->
    <p class="text-gray-700 mb-3">
        <?= htmlspecialchars(tronquerMot($dol['description'], 200)) ?>
    </p>

    <!-- Métadonnées : localisation + catégorie -->
    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-gray-600 mb-3">
        <span><?= htmlspecialchars($dol['region']) ?><?= !empty($dol['quartier']) ? ', ' . htmlspecialchars($dol['quartier']) : '' ?></span>
        <span class="text-gray-400">•</span>
        <span><?= htmlspecialchars($dol['categorie_nom'] ?? 'Sans catégorie') ?></span>
    </div>

    <!-- Pied : soumetteur + temps + soutiens -->
    <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-gray-100 text-sm">
        <span class="text-gray-500">
            Soumis par <strong class="text-gray-700"><?= htmlspecialchars(anonymiserNom($dol['contact_nom'])) ?></strong>
            • <?= tempsRelatif($dol['created_at']) ?>
        </span>
        <span class="text-orange-600 font-semibold">
            <?= (int) $dol['nb_soutiens'] ?> soutien<?= $dol['nb_soutiens'] > 1 ? 's' : '' ?>
        </span>
    </div>

</article>  
            <?php endforeach; ?>
        </div>

        <!-- ============================================ -->
        <!-- PAGINATION                                    -->
        <!-- ============================================ -->
        <?php if ($totalPages > 1): ?>
            <nav class="flex flex-wrap items-center justify-center gap-2 mt-8">

                <!-- Précédent -->
                <?php if ($page > 1): ?>
                    <a href="<?= construireUrl($base, $filtreActuel, [], $page - 1) ?>"
                       class="px-3 py-2 bg-white border border-gray-300 rounded hover:bg-gray-50">
                        ← Précédent
                    </a>
                <?php else: ?>
                    <span class="px-3 py-2 bg-gray-100 text-gray-400 rounded">← Précédent</span>
                <?php endif; ?>

                <!-- Numéros de page (fenêtre glissante) -->
                <?php
                $debut = max(1, $page - 2);
                $fin = min($totalPages, $page + 2);
                for ($p = $debut; $p <= $fin; $p++):
                ?>
                    <?php if ($p === $page): ?>
                        <span class="px-3 py-2 bg-orange-600 text-white rounded font-semibold"><?= $p ?></span>
                    <?php else: ?>
                        <a href="<?= construireUrl($base, $filtreActuel, [], $p) ?>"
                           class="px-3 py-2 bg-white border border-gray-300 rounded hover:bg-gray-50">
                            <?= $p ?>
                        </a>
                    <?php endif; ?>
                <?php endfor; ?>

                <!-- Suivant -->
                <?php if ($page < $totalPages): ?>
                    <a href="<?= construireUrl($base, $filtreActuel, [], $page + 1) ?>"
                       class="px-3 py-2 bg-white border border-gray-300 rounded hover:bg-gray-50">
                        Suivant →
                    </a>
                <?php else: ?>
                    <span class="px-3 py-2 bg-gray-100 text-gray-400 rounded">Suivant →</span>
                <?php endif; ?>

            </nav>

            <p class="text-center text-sm text-gray-500 mt-2">
                Page <?= $page ?> sur <?= $totalPages ?>
            </p>
        <?php endif; ?>

    <?php endif; ?>

</div>