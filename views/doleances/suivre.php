<div class="max-w-2xl mx-auto px-4 py-12">

    <!-- En-tête -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-3">
            Suivre votre doléance
        </h1>
        <p class="text-gray-600">
            Saisissez votre référence pour consulter l'état d'avancement de votre dossier.
        </p>
    </div>

    <!-- Carte du formulaire -->
    <div class="bg-white rounded-lg shadow-md p-6 md:p-8">

        <!-- Message d'erreur éventuel -->
        <?php if (!empty($erreur)): ?>
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded">
                <p class="text-red-800"><?= htmlspecialchars($erreur) ?></p>
            </div>
        <?php endif; ?>

        <!-- Formulaire -->
        <form method="POST" action="<?= $base ?>/doleances/suivre" class="space-y-4">

            <div>
                <label for="reference" class="block text-sm font-medium text-gray-700 mb-1">
                    Référence de votre doléance
                </label>
                <input
                    type="text"
                    id="reference"
                    name="reference"
                    required
                    autofocus
                    placeholder="Ex : DOL-2026-00042"
                    value="<?= htmlspecialchars($referenceSaisie ?? '') ?>"
                    class="w-full border border-gray-300 rounded px-3 py-2 font-mono uppercase focus:outline-none focus:ring-2 focus:ring-orange-500"
                >
                <p class="text-xs text-gray-500 mt-1">
                    Cette référence vous a été communiquée lors de la soumission.
                </p>
            </div>

            <button type="submit" class="btn-primary w-full sm:w-auto">
                Rechercher
            </button>

        </form>

    </div>

    <!-- Aide en bas -->
    <div class="bg-blue-50 border-l-4 border-blue-400 rounded p-4 mt-6 text-sm">
        <p class="text-blue-900">
            <strong>Vous n'avez pas votre référence ?</strong>
        </p>
        <p class="text-blue-800 mt-1">
            Consultez le 
            <a href="<?= $base ?>/doleances" class="font-semibold underline hover:text-blue-900">
                fil public des doléances
            </a>
            pour retrouver votre signalement.
        </p>
    </div>

</div>