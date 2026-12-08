<?php
// ============================================================
// FONCTIONS UTILITAIRES LOCALES
// (dupliquées des vues doléances — dette notée, à factoriser après 3B)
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

function anonymiserNom(?string $nomComplet): string {
    if (empty($nomComplet)) return 'Anonyme';
    $parties = explode(' ', trim($nomComplet), 2);
    $prenom = $parties[0];
    $initiale = isset($parties[1]) ? ' ' . strtoupper(substr($parties[1], 0, 1)) . '.' : '';
    return $prenom . $initiale;
}

// Mapping badges statut — libellés au MASCULIN (un projet)
$couleursStatut = [
    'soumis'         => 'bg-gray-200 text-gray-800',
    'en_instruction' => 'bg-orange-100 text-orange-800',
    'affecte'        => 'bg-blue-100 text-blue-800',
    'valide'         => 'bg-teal-100 text-teal-800',
    'en_cours'       => 'bg-indigo-100 text-indigo-800',
    'termine'        => 'bg-green-100 text-green-800',
];

$libellesStatut = [
    'soumis'         => 'Nouveau',
    'en_instruction' => 'En instruction',
    'affecte'        => 'Affecté',
    'valide'         => 'Validé',
    'en_cours'       => 'En cours',
    'termine'        => 'Terminé',
];

// Nom du porteur affiché : organisation si renseignée, sinon prénom + initiale
$porteurAffiche = !empty($projet['organisation_porteuse'])
    ? $projet['organisation_porteuse']
    : anonymiserNom($projet['contact_nom']);
?>

<div class="max-w-4xl mx-auto px-4 py-8">

    <!-- Lien retour -->
    <a href="<?= $base ?>/projets" class="text-green-600 hover:underline text-sm mb-4 inline-block">
        ← Retour au fil des projets
    </a>

    <!-- Bandeau spécifique si projet rejeté (visible uniquement via suivi) -->
    <?php if (!empty($venuParSuivi) && $projet['statut'] === 'rejete'): ?>
        <div class="bg-red-50 border-l-4 border-red-500 rounded-lg p-4 mb-6">
            <h3 class="font-semibold text-red-900 mb-2">
                Votre projet a été rejeté
            </h3>
            <p class="text-red-800 text-sm">
                Ce projet n'a pas été retenu. Cela peut être dû à un dossier incomplet,
                à un manque d'informations, ou à un motif administratif.
            </p>
            <p class="text-red-800 text-sm mt-2">
                Pour plus d'informations, vous pouvez soumettre un nouveau projet
                en précisant davantage votre démarche.
            </p>
        </div>
    <?php endif; ?>

    <!-- ============================================ -->
    <!-- EN-TÊTE                                       -->
    <!-- ============================================ -->
    <article class="bg-white rounded-xl shadow-md p-6 md:p-8 mb-6">

        <!-- Référence + badge statut (pas d'urgence pour les projets) -->
        <div class="flex flex-wrap items-center gap-2 mb-4 text-sm">
            <span class="font-mono font-semibold text-gray-700">
                <?= htmlspecialchars($projet['reference']) ?>
            </span>
            <span class="text-gray-400">•</span>
            <span class="<?= $couleursStatut[$projet['statut']] ?? 'bg-gray-200' ?> px-3 py-1 rounded font-medium">
                <?= htmlspecialchars($libellesStatut[$projet['statut']] ?? $projet['statut']) ?>
            </span>
        </div>

        <!-- Titre -->
        <h1 class="text-3xl font-bold text-gray-900 mb-3">
            <?= htmlspecialchars($projet['titre']) ?>
        </h1>

        <!-- Porteur + temps (porteur affiché EN CLAIR : KYC validé) -->
        <div class="text-sm text-gray-600 mb-6">
            Porté par <strong class="text-gray-800"><?= htmlspecialchars($porteurAffiche) ?></strong>
            • <?= tempsRelatif($projet['created_at']) ?>
            <?php if ($projet['updated_at'] !== $projet['created_at']): ?>
                • Dernière mise à jour : <?= date('d/m/Y', strtotime($projet['updated_at'])) ?>
            <?php endif; ?>
        </div>

        <!-- Métadonnées -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 pb-6 border-b">
            <div>
                <h3 class="text-xs uppercase tracking-wide text-gray-500 mb-1">Localisation</h3>
                <p class="text-gray-800">
                    <?= htmlspecialchars($projet['region']) ?>
                    <?php if (!empty($projet['commune'])): ?>
                        , <?= htmlspecialchars($projet['commune']) ?>
                    <?php endif; ?>
                    <?php if (!empty($projet['quartier'])): ?>
                        — <?= htmlspecialchars($projet['quartier']) ?>
                    <?php endif; ?>
                </p>
            </div>
            <div>
                <h3 class="text-xs uppercase tracking-wide text-gray-500 mb-1">Catégorie</h3>
                <p class="text-gray-800">
                    <?= htmlspecialchars($projet['categorie_nom'] ?? 'Sans catégorie') ?>
                </p>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- CARACTÉRISTIQUES DU PROJET                 -->
        <!-- Affichage conditionnel : chaque champ est optionnel -->
        <!-- ============================================ -->
        <?php
        // Au moins un des champs "encadré" est-il rempli ?
        $aDesInfosProjet = !empty($projet['organisation_porteuse'])
            || !empty($projet['budget_estime'])
            || !empty($projet['duree_mois'])
            || !empty($projet['beneficiaires_estimes']);
        ?>
        <?php if ($aDesInfosProjet): ?>
            <div class="bg-green-50 border border-green-200 rounded-lg p-5 mb-6">
                <h3 class="font-semibold text-green-900 mb-4">Caractéristiques du projet</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">

                    <?php if (!empty($projet['organisation_porteuse'])): ?>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-green-700 mb-1">Organisation porteuse</p>
                            <p class="text-gray-800"><?= htmlspecialchars($projet['organisation_porteuse']) ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($projet['budget_estime'])): ?>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-green-700 mb-1">Budget estimé</p>
                            <p class="text-gray-800">
                                <?= number_format((float) $projet['budget_estime'], 0, ',', ' ') ?> XOF
                            </p>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($projet['duree_mois'])): ?>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-green-700 mb-1">Durée estimée</p>
                            <p class="text-gray-800">
                                <?= (int) $projet['duree_mois'] ?> mois
                            </p>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($projet['beneficiaires_estimes'])): ?>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-green-700 mb-1">Bénéficiaires estimés</p>
                            <p class="text-gray-800">
                                <?= number_format((int) $projet['beneficiaires_estimes'], 0, ',', ' ') ?> personnes
                            </p>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        <?php endif; ?>

        <!-- ============================================ -->
        <!-- MINI-CARTE DE LOCALISATION (si coordonnées)   -->
        <!-- ============================================ -->
        <?php if (!empty($projet['latitude']) && !empty($projet['longitude'])): ?>
            <div class="mb-6">
                <h3 class="text-xs uppercase tracking-wide text-gray-500 mb-2">
                    Position sur la carte
                </h3>
                <div id="map-detail"
                     style="height: 300px;"
                     class="rounded border border-gray-300 shadow-sm"
                     data-lat="<?= htmlspecialchars($projet['latitude']) ?>"
                     data-lng="<?= htmlspecialchars($projet['longitude']) ?>">
                </div>
            </div>
        <?php endif; ?>

        <!-- Description complète -->
        <div class="mb-6">
            <h3 class="text-xs uppercase tracking-wide text-gray-500 mb-2">Description</h3>
            <p class="text-gray-800 whitespace-pre-line leading-relaxed">
                <?= htmlspecialchars($projet['description']) ?>
            </p>
        </div>

        <!-- Impact attendu (texte long, hors encadré) -->
        <?php if (!empty($projet['impact_attendu'])): ?>
            <div class="mb-6">
                <h3 class="text-xs uppercase tracking-wide text-gray-500 mb-2">Impact attendu</h3>
                <p class="text-gray-800 whitespace-pre-line leading-relaxed">
                    <?= htmlspecialchars($projet['impact_attendu']) ?>
                </p>
            </div>
        <?php endif; ?>

        <!-- Plan de mise en œuvre (texte long, hors encadré) -->
        <?php if (!empty($projet['plan_mise_en_oeuvre'])): ?>
            <div class="mb-6">
                <h3 class="text-xs uppercase tracking-wide text-gray-500 mb-2">Plan de mise en œuvre</h3>
                <p class="text-gray-800 whitespace-pre-line leading-relaxed">
                    <?= htmlspecialchars($projet['plan_mise_en_oeuvre']) ?>
                </p>
            </div>
        <?php endif; ?>

        <!-- ============================================ -->
        <!-- GALERIE DE PHOTOS (si présentes)              -->
        <!-- ============================================ -->
        <?php if (!empty($piecesJointes)): ?>
            <div class="mb-6">
                <h3 class="text-xs uppercase tracking-wide text-gray-500 mb-3">
                    Photos
                    <span class="text-gray-400 normal-case font-normal">
                        (<?= count($piecesJointes) ?>)
                    </span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <?php foreach ($piecesJointes as $photo): ?>
                        <a href="<?= $base ?>/<?= htmlspecialchars($photo['chemin']) ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="block group">
                            <img src="<?= $base ?>/<?= htmlspecialchars($photo['chemin']) ?>"
                                 alt="Photo illustrant le projet"
                                 loading="lazy"
                                 class="w-full h-40 object-cover rounded border border-gray-300 group-hover:opacity-90 transition">
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Section suivi (si affecté) -->
        <?php if (!empty($projet['service_nom']) || !empty($projet['agent_prenom'])): ?>
            <div class="bg-blue-50 border-l-4 border-blue-400 rounded p-4 mb-6">
                <h3 class="font-semibold text-blue-900 mb-2 inline-flex items-center gap-2"><?= icone('info', 'w-4 h-4') ?> Suivi du dossier</h3>
                <div class="space-y-1 text-sm text-blue-800">
                    <?php if (!empty($projet['service_nom'])): ?>
                        <p>
                            <strong>Service traitant :</strong>
                            <?= htmlspecialchars($projet['service_nom']) ?>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($projet['agent_prenom'])): ?>
                        <p>
                            <strong>Agent instructeur :</strong>
                            <?= htmlspecialchars(anonymiserNom($projet['agent_prenom'] . ' ' . $projet['agent_nom'])) ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="bg-gray-50 border-l-4 border-gray-300 rounded p-4 mb-6 text-sm text-gray-600">
                Ce projet n'a pas encore été affecté à un service.
            </div>
        <?php endif; ?>

        <!-- Section soutiens -->
        <div class="flex flex-wrap items-center justify-between gap-3 pt-6 border-t">
            <div class="text-lg">
                <span class="font-bold text-green-600">
                    <?= (int) $projet['nb_soutiens'] ?>
                </span>
                <span class="text-gray-600">
                    soutien<?= $projet['nb_soutiens'] > 1 ? 's' : '' ?>
                </span>
            </div>

            <?php if (isset($_SESSION['id_user'])): ?>
                <form method="POST" action="<?= $base ?>/projets/<?= $projet['id_soumission'] ?>/soutenir" class="inline">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

                    <?php if ($aDejaSoutenu): ?>
                        <button type="submit"
                                class="bg-green-100 text-green-700 border border-green-300 px-4 py-2 rounded font-medium hover:bg-green-200 transition">
                            Vous soutenez — Retirer
                        </button>
                    <?php else: ?>
                        <button type="submit" class="btn-primary">
                            Soutenir ce projet
                        </button>
                    <?php endif; ?>
                </form>
            <?php else: ?>
                <button type="button"
                        onclick="ouvrirModalConnexion('Pour soutenir ce projet, vous devez être connecté ou créer un compte.')"
                        class="btn-primary">
                    Soutenir ce projet
                </button>
            <?php endif; ?>
        </div>

    </article>

    <?php
    // ============================================
    // FONCTION UTILITAIRE LOCALE (badges de rôle)
    // ============================================
    function badgeRole(string $role): string {
        return match ($role) {
            'admin'          => '<span class="inline-block bg-red-100 text-red-800 px-2 py-0.5 rounded text-xs font-semibold ml-2">Admin</span>',
            'agent'          => '<span class="inline-block bg-blue-100 text-blue-800 px-2 py-0.5 rounded text-xs font-semibold ml-2">Agent</span>',
            'responsable'    => '<span class="inline-block bg-purple-100 text-purple-800 px-2 py-0.5 rounded text-xs font-semibold ml-2">Responsable</span>',
            'porteur_projet' => '<span class="inline-block bg-green-100 text-green-800 px-2 py-0.5 rounded text-xs font-semibold ml-2">Citoyen</span>',
            default          => '',
        };
    }
    ?>

    <!-- ============================================ -->
    <!-- SECTION COMMENTAIRES                          -->
    <!-- ============================================ -->
    <div id="commentaires" class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4 inline-flex items-center gap-2">
            <?= icone('chat', 'w-5 h-5') ?> Commentaires
            <span class="text-base font-normal text-gray-500">
                (<?= count($commentaires) ?>)
            </span>
        </h2>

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

        <!-- Formulaire de saisie (selon connexion) -->
        <?php if (isset($_SESSION['id_user'])): ?>
            <form method="POST"
                  action="<?= $base ?>/projets/<?= $projet['id_soumission'] ?>/commenter"
                  class="mb-6 pb-6 border-b">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

                <label for="contenu" class="block text-sm font-medium text-gray-700 mb-2">
                    Ajouter un commentaire
                </label>
                <textarea id="contenu"
                          name="contenu"
                          rows="3"
                          maxlength="1000"
                          required
                          placeholder="Partagez votre avis, posez une question, ou apportez votre soutien à ce projet..."
                          class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>

                <div class="flex justify-between items-center mt-2">
                    <p class="text-xs text-gray-500">
                        Entre 3 et 1000 caractères
                    </p>
                    <button type="submit" class="btn-primary">
                        Publier
                    </button>
                </div>
            </form>
        <?php else: ?>
            <div class="bg-gray-50 rounded p-4 mb-6 text-center">
                <p class="text-gray-700 mb-3">
                    Rejoignez la discussion
                </p>
                <button type="button"
                        onclick="ouvrirModalConnexion('Pour commenter ce projet, vous devez être connecté ou créer un compte.')"
                        class="btn-primary">
                    Se connecter pour commenter
                </button>
            </div>
        <?php endif; ?>

        <!-- Liste des commentaires -->
        <?php if (empty($commentaires)): ?>
            <p class="text-gray-500 text-center py-6">
                Aucun commentaire pour le moment. Soyez le premier à réagir !
            </p>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($commentaires as $com): ?>
                    <article class="border-b border-gray-100 pb-4 last:border-b-0">
                        <div class="flex flex-wrap items-baseline justify-between gap-2 mb-2">
                            <div>
                                <strong class="text-gray-900">
                                    <?= htmlspecialchars($com['auteur_prenom']) ?>
                                    <?= htmlspecialchars(strtoupper(substr($com['auteur_nom'], 0, 1))) ?>.
                                </strong>
                                <?= badgeRole($com['auteur_role']) ?>
                            </div>
                            <time class="text-xs text-gray-500" datetime="<?= htmlspecialchars($com['created_at']) ?>">
                                <?= tempsRelatif($com['created_at']) ?>
                            </time>
                        </div>
                        <p class="text-gray-800 whitespace-pre-line">
                            <?= htmlspecialchars($com['contenu']) ?>
                        </p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>

</div>

<?php
// ============================================================
// CSS ET JS LEAFLET — uniquement si on a des coordonnées
// ============================================================
if (!empty($projet['latitude']) && !empty($projet['longitude'])) {
    $cssAdditionnel = <<<HTML
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
HTML;

    $scriptAdditionnel = <<<HTML
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
(function () {
    "use strict";

    const conteneur = document.getElementById("map-detail");
    if (!conteneur) return;

    const lat = parseFloat(conteneur.dataset.lat);
    const lng = parseFloat(conteneur.dataset.lng);

    const carte = L.map("map-detail", {
        scrollWheelZoom: false,
        dragging: true,
        zoomControl: true
    }).setView([lat, lng], 15);

    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(carte);

    L.marker([lat, lng]).addTo(carte)
        .bindPopup("Localisation du projet")
        .openPopup();

})();
</script>
HTML;
}
?>