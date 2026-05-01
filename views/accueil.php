<div class="bg-white rounded-lg shadow-sm p-8">
    <h2 class="text-3xl font-bold mb-4" style="color: var(--niger-orange);">
        🇳🇪 Bienvenue sur <?= $titre ?>
    </h2>
    <p class="text-lg text-gray-700 mb-6"><?= $message ?></p>
    
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
        <p class="font-semibold text-green-800">✅ Plateforme opérationnelle</p>
        <ul class="mt-2 text-sm text-green-700">
            <?php foreach ($composants as $composant): ?>
                <li>• <?= $composant ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-8">
        <a href="/ecitoyen-niger/public/services" class="block p-6 bg-white border-2 border-orange-500 rounded-lg hover:bg-orange-50 transition">
            <h3 class="font-bold text-lg" style="color: var(--niger-orange);">📋 Soumettre une doléance</h3>
            <p class="text-sm text-gray-600 mt-2">Signalez un problème de proximité (eau, électricité, voirie...). Sans inscription.</p>
        </a>
        <a href="/ecitoyen-niger/public/projets/creer" class="block p-6 bg-white border-2 border-green-600 rounded-lg hover:bg-green-50 transition">
            <h3 class="font-bold text-lg" style="color: var(--niger-vert);">🚀 Proposer un projet</h3>
            <p class="text-sm text-gray-600 mt-2">Initiative structurante pour votre communauté. Inscription requise.</p>
        </a>
    </div>
</div>