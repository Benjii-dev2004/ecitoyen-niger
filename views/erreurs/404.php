<div class="bg-white rounded-lg shadow-sm p-12 text-center max-w-2xl mx-auto">
    <h1 class="text-6xl font-bold mb-4" style="color: var(--niger-orange);">404</h1>
    <h2 class="text-2xl font-semibold mb-4">Page non trouvée</h2>
    <p class="text-gray-600 mb-8">
        <?= htmlspecialchars($message ?? "La page demandée n'existe pas sur ce serveur.") ?>
    </p>
    <a href="<?= $base ?? '/ecitoyen-niger/public' ?>/" class="btn-primary">
        Retour à l'accueil
    </a>
</div>