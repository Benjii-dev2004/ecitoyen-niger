<?php
// Objectifs de l'ANSI (source : ansi.ne — stratégie « Niger 2.0 »)
$objectifs = [
    "Étendre les infrastructures et l'accès au numérique sur tout le territoire.",
    "Développer des solutions numériques pour l'administration publique (e-gouvernance).",
    "Démocratiser les TIC au service de l'intérêt général (e-Takara, Villages Intelligents).",
    "Promouvoir les champions locaux du numérique (« made in Niger »).",
    "Améliorer la qualité des services publics par l'interaction numérique.",
    "Renforcer la transparence et la participation citoyenne.",
];
?>

<!-- ============================ HERO ============================ -->
<section class="bg-white rounded-xl shadow-sm overflow-hidden mb-8">
    <div class="bandeau-drapeau">
        <div class="bandeau-orange"></div>
        <div class="bandeau-blanc"></div>
        <div class="bandeau-vert"></div>
    </div>
    <div class="px-6 py-12 md:px-12 md:py-16 text-center">
        <p class="text-xs uppercase tracking-widest text-gray-500 mb-3">République du Niger · ANSI</p>
        <h1 class="text-3xl md:text-5xl font-bold text-gray-900 leading-tight mb-4">
            La voix des citoyens,
            <span style="color: var(--niger-orange);">au cœur</span>
            de l'action publique
        </h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
            e-Citoyen Niger est la plateforme nationale de gouvernance citoyenne :
            signalez vos doléances, proposez vos projets et suivez leur traitement en toute transparence.
        </p>
    </div>
</section>

<!-- ===================== DEUX VOIES CITOYENNES (points d'entrée) ===================== -->
<section class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-10">
    <a href="<?= $base ?>/doleances/creer" class="block p-6 bg-white border-2 border-orange-500 rounded-xl hover:bg-orange-50 transition">
        <div class="flex items-center gap-3 mb-2" style="color: var(--niger-orange);">
            <?= icone('document', 'w-7 h-7') ?>
            <h3 class="font-bold text-lg">Soumettre une doléance</h3>
        </div>
        <p class="text-sm text-gray-600">Signalez un problème de proximité (eau, électricité, voirie…). Sans inscription, de façon anonyme.</p>
    </a>

    <a href="<?= $base ?>/projets/creer" class="block p-6 bg-white border-2 border-green-600 rounded-xl hover:bg-green-50 transition">
        <div class="flex items-center gap-3 mb-2" style="color: var(--niger-vert);">
            <?= icone('ampoule', 'w-7 h-7') ?>
            <h3 class="font-bold text-lg">Proposer un projet</h3>
        </div>
        <p class="text-sm text-gray-600">Portez une initiative structurante pour votre communauté. Inscription et vérification d'identité requises.</p>
    </a>
</section>

<!-- ===================== À PROPOS DE L'ANSI ===================== -->
<section class="bg-white rounded-xl shadow-sm p-8 mb-10">
    <div class="flex items-start gap-4 mb-6">
        <span class="flex-shrink-0" style="color: var(--niger-orange);"><?= icone('globe', 'w-9 h-9') ?></span>
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Une initiative de l'ANSI</h2>
            <p class="text-gray-600 mt-2 leading-relaxed">
                L'<strong>Agence Nationale pour la Société de l'Information</strong> (ANSI) met en œuvre la stratégie
                nationale de transformation numérique « <strong>Niger 2.0</strong> » et développe l'administration
                électronique (e-gouvernance) pour rapprocher l'État des citoyens et moderniser les services publics.
            </p>
        </div>
    </div>

    <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-500 mb-4">Nos objectifs</h3>
    <ul class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3">
        <?php foreach ($objectifs as $obj): ?>
            <li class="flex items-start gap-3 text-gray-700">
                <span class="flex-shrink-0 mt-0.5 text-green-600"><?= icone('check', 'w-5 h-5') ?></span>
                <span class="text-sm leading-relaxed"><?= htmlspecialchars($obj) ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</section>

<!-- ===================== FONCTIONNALITÉS ===================== -->
<section class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900 text-center mb-2">Ce que la plateforme permet</h2>
    <p class="text-gray-500 text-center mb-8">Des outils simples pour une administration plus proche et plus transparente.</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <span class="inline-flex items-center justify-center w-12 h-12 rounded-lg mb-4 text-orange-600" style="background: rgba(224,82,6,0.10);">
                <?= icone('loupe', 'w-6 h-6') ?>
            </span>
            <h3 class="font-semibold text-gray-900 mb-1">Suivi transparent</h3>
            <p class="text-sm text-gray-600">Suivez l'état de votre dossier en temps réel grâce à sa référence unique.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <span class="inline-flex items-center justify-center w-12 h-12 rounded-lg mb-4 text-green-600" style="background: rgba(13,176,43,0.10);">
                <?= icone('carte', 'w-6 h-6') ?>
            </span>
            <h3 class="font-semibold text-gray-900 mb-1">Carte interactive</h3>
            <p class="text-sm text-gray-600">Visualisez les signalements et projets géolocalisés partout au Niger.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <span class="inline-flex items-center justify-center w-12 h-12 rounded-lg mb-4 text-gray-700" style="background: rgba(107,114,128,0.12);">
                <?= icone('graphique', 'w-6 h-6') ?>
            </span>
            <h3 class="font-semibold text-gray-900 mb-1">Données ouvertes</h3>
            <p class="text-sm text-gray-600">Consultez les statistiques publiques de la plateforme (open data).</p>
        </div>
    </div>

    <div class="text-center mt-8 flex flex-col sm:flex-row gap-3 justify-center">
        <a href="<?= $base ?>/carte" class="btn-secondary inline-flex items-center justify-center gap-2">
            <?= icone('carte', 'w-5 h-5') ?> Voir la carte
        </a>
        <a href="<?= $base ?>/statistiques" class="btn-secondary inline-flex items-center justify-center gap-2">
            <?= icone('graphique', 'w-5 h-5') ?> Statistiques publiques
        </a>
    </div>
</section>
