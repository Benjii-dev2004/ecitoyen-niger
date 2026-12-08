<?php
// ============================================================
// FONCTIONS UTILITAIRES LOCALES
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

// Mapping badges (identique à index.php — sera factorisé plus tard si besoin)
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
?>

<div class="max-w-4xl mx-auto px-4 py-8">

    <!-- Lien retour -->
    <a href="<?= $base ?>/doleances" class="text-orange-600 hover:underline text-sm mb-4 inline-block">
        ← Retour au fil des doléances
    </a>
    <!-- Bandeau spécifique si doléance rejetée (visible uniquement via suivi) -->
<?php if (!empty($venuParSuivi) && $doleance['statut'] === 'rejete'): ?>
    <div class="bg-red-50 border-l-4 border-red-500 rounded-lg p-4 mb-6">
        <h3 class="font-semibold text-red-900 mb-2">
            Votre doléance a été rejetée
        </h3>
        <p class="text-red-800 text-sm">
            Cette doléance n'a pas été retenue pour traitement. 
            Cela peut être dû à un doublon avec un autre signalement, 
            à un manque d'informations, ou à un motif administratif.
        </p>
        <p class="text-red-800 text-sm mt-2">
            Pour plus d'informations, vous pouvez resoummettre une nouvelle doléance 
            en précisant davantage le problème.
        </p>
    </div>
<?php endif; ?>

    <!-- ============================================ -->
    <!-- EN-TÊTE                                       -->
    <!-- ============================================ -->
    <article class="bg-white rounded-xl shadow-md p-6 md:p-8 mb-6">

        <!-- Référence + badges -->
        <div class="flex flex-wrap items-center gap-2 mb-4 text-sm">
            <span class="font-mono font-semibold text-gray-700">
                <?= htmlspecialchars($doleance['reference']) ?>
            </span>
            <span class="text-gray-400">•</span>
            <span class="<?= $couleursStatut[$doleance['statut']] ?? 'bg-gray-200' ?> px-3 py-1 rounded font-medium">
                <?= htmlspecialchars($libellesStatut[$doleance['statut']] ?? $doleance['statut']) ?>
            </span>
            <span class="<?= $couleursUrgence[$doleance['urgence']] ?? 'bg-gray-200' ?> px-3 py-1 rounded font-medium">
                <?= htmlspecialchars($libellesUrgence[$doleance['urgence']] ?? $doleance['urgence']) ?>
            </span>
        </div>

        <!-- Titre -->
        <h1 class="text-3xl font-bold text-gray-900 mb-3">
            <?= htmlspecialchars($doleance['titre']) ?>
        </h1>

        <!-- Soumetteur + temps -->
        <div class="text-sm text-gray-600 mb-6">
            Soumis par <strong class="text-gray-800"><?= htmlspecialchars(anonymiserNom($doleance['contact_nom'])) ?></strong>
            • <?= tempsRelatif($doleance['created_at']) ?>
            <?php if ($doleance['updated_at'] !== $doleance['created_at']): ?>
                • Dernière mise à jour : <?= date('d/m/Y', strtotime($doleance['updated_at'])) ?>
            <?php endif; ?>
        </div>

        <!-- Métadonnées -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 pb-6 border-b">
            <div>
                <h3 class="text-xs uppercase tracking-wide text-gray-500 mb-1">Localisation</h3>
                <p class="text-gray-800">
                    <?= htmlspecialchars($doleance['region']) ?>
                    <?php if (!empty($doleance['commune'])): ?>
                        , <?= htmlspecialchars($doleance['commune']) ?>
                    <?php endif; ?>
                    <?php if (!empty($doleance['quartier'])): ?>
                        — <?= htmlspecialchars($doleance['quartier']) ?>
                    <?php endif; ?>
                </p>
            </div>
            <div>
                <h3 class="text-xs uppercase tracking-wide text-gray-500 mb-1">Catégorie</h3>
                <p class="text-gray-800">
                    <?= htmlspecialchars($doleance['categorie_nom'] ?? 'Sans catégorie') ?>
                </p>
            </div>
        </div>
        <!-- ============================================ -->
        <!-- MINI-CARTE DE LOCALISATION (si coordonnées)   -->
        <!-- ============================================ -->
        <?php if (!empty($doleance['latitude']) && !empty($doleance['longitude'])): ?>
            <div class="mb-6">
                <h3 class="text-xs uppercase tracking-wide text-gray-500 mb-2">
                    Position sur la carte
                </h3>
                <div id="map-detail" 
                     style="height: 300px;" 
                     class="rounded border border-gray-300 shadow-sm"
                     data-lat="<?= htmlspecialchars($doleance['latitude']) ?>"
                     data-lng="<?= htmlspecialchars($doleance['longitude']) ?>">
                </div>
            </div>
        <?php endif; ?>

        <!-- Description complète -->
        <div class="mb-6">
            <h3 class="text-xs uppercase tracking-wide text-gray-500 mb-2">Description</h3>
            <p class="text-gray-800 whitespace-pre-line leading-relaxed">
                <?= htmlspecialchars($doleance['description']) ?>
            </p>
        </div>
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
                                 alt="Photo illustrant la doléance"
                                 loading="lazy"
                                 class="w-full h-40 object-cover rounded border border-gray-300 group-hover:opacity-90 transition">
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Section suivi (si affecté) -->
        <?php if (!empty($doleance['service_nom']) || !empty($doleance['agent_prenom'])): ?>
            <div class="bg-blue-50 border-l-4 border-blue-400 rounded p-4 mb-6">
                <h3 class="font-semibold text-blue-900 mb-2 inline-flex items-center gap-2"><?= icone('info', 'w-4 h-4') ?> Suivi du dossier</h3>
                <div class="space-y-1 text-sm text-blue-800">
                    <?php if (!empty($doleance['service_nom'])): ?>
                        <p>
                            <strong>Service traitant :</strong>
                            <?= htmlspecialchars($doleance['service_nom']) ?>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($doleance['agent_prenom'])): ?>
                        <p>
                            <strong>Agent instructeur :</strong>
                            <?= htmlspecialchars(anonymiserNom($doleance['agent_prenom'] . ' ' . $doleance['agent_nom'])) ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="bg-gray-50 border-l-4 border-gray-300 rounded p-4 mb-6 text-sm text-gray-600">
                Cette doléance n'a pas encore été affectée à un service.
            </div>
        <?php endif; ?>

        <!-- Section soutiens -->
<div class="flex flex-wrap items-center justify-between gap-3 pt-6 border-t">
    <div class="text-lg">
        <span class="font-bold text-orange-600">
            <?= (int) $doleance['nb_soutiens'] ?>
        </span>
        <span class="text-gray-600">
            soutien<?= $doleance['nb_soutiens'] > 1 ? 's' : '' ?>
        </span>
    </div>

    <?php if (isset($_SESSION['id_user'])): ?>
        <!-- Utilisateur connecté : formulaire POST -->
        <form method="POST" action="<?= $base ?>/doleances/<?= $doleance['id_soumission'] ?>/soutenir" class="inline">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

            <?php if ($aDejaSoutenu): ?>
                <button type="submit"
                        class="bg-orange-100 text-orange-700 border border-orange-300 px-4 py-2 rounded font-medium hover:bg-orange-200 transition">
                    Vous soutenez — Retirer
                </button>
            <?php else: ?>
                <button type="submit" class="btn-primary">
                    Soutenir cette doléance
                </button>
            <?php endif; ?>
        </form>
   <?php else: ?>
    <!-- Visiteur non connecté : ouvre la modal de connexion au clic -->
    <button type="button"
            onclick="ouvrirModalConnexion('Pour soutenir cette doléance, vous devez être connecté ou créer un compte.')"
            class="btn-primary">
        Soutenir cette doléance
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
        <!-- Utilisateur connecté : formulaire actif -->
        <form method="POST" 
              action="<?= $base ?>/doleances/<?= $doleance['id_soumission'] ?>/commenter" 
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
                      placeholder="Partagez votre avis, votre expérience, ou apportez des informations complémentaires..."
                      class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"></textarea>
            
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
        <!-- Visiteur non connecté : appel à se connecter -->
        <div class="bg-gray-50 rounded p-4 mb-6 text-center">
            <p class="text-gray-700 mb-3">
                Rejoignez la discussion
            </p>
            <button type="button"
                    onclick="ouvrirModalConnexion('Pour commenter cette doléance, vous devez être connecté ou créer un compte.')"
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
                    
                    <!-- En-tête : auteur + rôle + date -->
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

                    <!-- Contenu -->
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
if (!empty($doleance['latitude']) && !empty($doleance['longitude'])) {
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

    // Initialisation de la carte (non éditable)
    const carte = L.map("map-detail", {
        scrollWheelZoom: false,  // Évite de scroller la page accidentellement
        dragging: true,
        zoomControl: true
    }).setView([lat, lng], 15);

    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(carte);

    // Marqueur fixe à la position de la doléance
    L.marker([lat, lng]).addTo(carte)
        .bindPopup("Localisation signalée")
        .openPopup();

})();
</script>
HTML;
}
?>