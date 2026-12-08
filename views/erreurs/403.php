<div class="bg-white rounded-lg shadow-sm p-12 text-center max-w-2xl mx-auto">

    <!-- Code d'erreur 403 -->
    <h1 class="text-6xl font-bold mb-4" style="color: var(--niger-orange);">403</h1>

    <!-- Titre dynamique (avec fallback) -->
    <h2 class="text-2xl font-semibold mb-4">
        <?= htmlspecialchars($titre ?? 'Accès refusé') ?>
    </h2>

    <!-- Message dynamique (avec fallback) -->
    <p class="text-gray-600 mb-8">
        <?= htmlspecialchars($message ?? "Vous n'avez pas les permissions nécessaires pour accéder à cette page.") ?>
    </p>

    <!-- Bouton CTA contextuel (si fourni) + retour accueil -->
    <div class="flex flex-col sm:flex-row gap-3 justify-center">
        <?php if (!empty($lienCta) && !empty($libelleCta)): ?>
            <a href="<?= $base ?><?= htmlspecialchars($lienCta) ?>" class="btn-primary">
                <?= htmlspecialchars($libelleCta) ?>
            </a>
        <?php endif; ?>

        <a href="<?= $base ?>/" class="btn-secondary">
            Retour à l'accueil
        </a>
    </div>

</div>