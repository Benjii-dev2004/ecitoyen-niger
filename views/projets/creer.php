<div class="max-w-3xl mx-auto px-4 py-8">
    <!-- En-tête -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">
            Soumettre un projet citoyen
        </h1>
        <p class="text-gray-600">
            Présentez votre initiative pour qu'elle puisse être étudiée et accompagnée.
            Conservez bien la référence qui vous sera donnée pour suivre votre dossier.
        </p>
    </div>

    <!-- Message d'erreur éventuel -->
    <?php if (isset($erreur)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded">
            <p class="text-red-800"><?= htmlspecialchars($erreur) ?></p>
        </div>
    <?php endif; ?>

    <!-- Formulaire -->
    <form method="POST" action="<?= $base ?>/projets" enctype="multipart/form-data" class="bg-white rounded-lg shadow-md p-8 space-y-6">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

        <!-- ============================================ -->
        <!-- SECTION 1 : Présentation du projet           -->
        <!-- ============================================ -->
        <div>
            <h2 class="text-xl font-semibold mb-4 pb-2 border-b">
                1. Présentation du projet
            </h2>

            <div class="space-y-4">
                <div>
                    <label for="titre" class="block text-sm font-medium text-gray-700 mb-1">
                        Titre du projet <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="titre"
                        name="titre"
                        required
                        maxlength="255"
                        placeholder="Ex : Création d'une bibliothèque de quartier"
                        value="<?= htmlspecialchars($donnees['titre'] ?? '') ?>"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    >
                </div>

                <div>
                    <label for="id_categorie" class="block text-sm font-medium text-gray-700 mb-1">
                        Catégorie <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="id_categorie"
                        name="id_categorie"
                        required
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    >
                        <option value="">-- Choisir une catégorie --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option
                                value="<?= $cat['id_categorie'] ?>"
                                <?= (($donnees['id_categorie'] ?? null) == $cat['id_categorie']) ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($cat['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                        Description du projet <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        required
                        rows="5"
                        placeholder="Décrivez votre projet : son objectif principal, le problème qu'il résout, le contexte..."
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    ><?= htmlspecialchars($donnees['description'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- SECTION 2 : Détails du projet                -->
        <!-- ============================================ -->
        <div>
            <h2 class="text-xl font-semibold mb-4 pb-2 border-b">
                2. Détails du projet
                <span class="text-sm font-normal text-gray-500 block mt-1">
                    Renseignez au moins un champ pour qu'on puisse étudier votre dossier.
                </span>
            </h2>

            <div class="space-y-4">
                <div>
                    <label for="organisation_porteuse" class="block text-sm font-medium text-gray-700 mb-1">
                        Organisation porteuse
                        <span class="text-gray-400 text-xs">(facultatif)</span>
                    </label>
                    <input
                        type="text"
                        id="organisation_porteuse"
                        name="organisation_porteuse"
                        maxlength="200"
                        placeholder="Ex : Association des Jeunes du Plateau"
                        value="<?= htmlspecialchars($donnees['organisation_porteuse'] ?? '') ?>"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    >
                    <p class="text-xs text-gray-500 mt-1">
                        Si vous portez le projet en votre nom propre, laissez vide.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="budget_estime" class="block text-sm font-medium text-gray-700 mb-1">
                            Budget estimé (XOF)
                        </label>
                        <input
                            type="number"
                            id="budget_estime"
                            name="budget_estime"
                            min="0"
                            step="1000"
                            placeholder="Ex : 1500000"
                            value="<?= htmlspecialchars($donnees['budget_estime'] ?? '') ?>"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                        >
                    </div>

                    <div>
                        <label for="duree_mois" class="block text-sm font-medium text-gray-700 mb-1">
                            Durée (mois)
                        </label>
                        <input
                            type="number"
                            id="duree_mois"
                            name="duree_mois"
                            min="1"
                            max="60"
                            placeholder="Ex : 6"
                            value="<?= htmlspecialchars($donnees['duree_mois'] ?? '') ?>"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                        >
                    </div>

                    <div>
                        <label for="beneficiaires_estimes" class="block text-sm font-medium text-gray-700 mb-1">
                            Bénéficiaires estimés
                        </label>
                        <input
                            type="number"
                            id="beneficiaires_estimes"
                            name="beneficiaires_estimes"
                            min="1"
                            placeholder="Ex : 250"
                            value="<?= htmlspecialchars($donnees['beneficiaires_estimes'] ?? '') ?>"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                        >
                    </div>
                </div>

                <div>
                    <label for="impact_attendu" class="block text-sm font-medium text-gray-700 mb-1">
                        Impact attendu
                    </label>
                    <textarea
                        id="impact_attendu"
                        name="impact_attendu"
                        rows="3"
                        maxlength="2000"
                        placeholder="Quels changements concrets votre projet apportera-t-il à la communauté ?"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    ><?= htmlspecialchars($donnees['impact_attendu'] ?? '') ?></textarea>
                </div>

                <div>
                    <label for="plan_mise_en_oeuvre" class="block text-sm font-medium text-gray-700 mb-1">
                        Plan de mise en œuvre
                    </label>
                    <textarea
                        id="plan_mise_en_oeuvre"
                        name="plan_mise_en_oeuvre"
                        rows="4"
                        maxlength="2000"
                        placeholder="Comment comptez-vous procéder ? Étapes, jalons, ressources nécessaires..."
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    ><?= htmlspecialchars($donnees['plan_mise_en_oeuvre'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- SECTION 3 : Localisation                     -->
        <!-- ============================================ -->
        <div>
            <h2 class="text-xl font-semibold mb-4 pb-2 border-b">
                3. Localisation
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="region" class="block text-sm font-medium text-gray-700 mb-1">
                        Région <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="region"
                        name="region"
                        required
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    >
                        <option value="">-- Choisir une région --</option>
                        <?php foreach ($regions as $reg): ?>
                            <option
                                value="<?= htmlspecialchars($reg) ?>"
                                <?= (($donnees['region'] ?? null) === $reg) ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($reg) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="commune" class="block text-sm font-medium text-gray-700 mb-1">
                        Commune <span class="text-gray-400 text-xs">(facultatif)</span>
                    </label>
                    <input
                        type="text"
                        id="commune"
                        name="commune"
                        maxlength="100"
                        placeholder="Ex : Niamey IV"
                        value="<?= htmlspecialchars($donnees['commune'] ?? '') ?>"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    >
                </div>

                <div class="md:col-span-2">
                    <label for="quartier" class="block text-sm font-medium text-gray-700 mb-1">
                        Quartier <span class="text-gray-400 text-xs">(facultatif)</span>
                    </label>
                    <input
                        type="text"
                        id="quartier"
                        name="quartier"
                        maxlength="150"
                        placeholder="Ex : Plateau, Yantala, Boukoki..."
                        value="<?= htmlspecialchars($donnees['quartier'] ?? '') ?>"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    >
                </div>
            </div>

            <!-- Carte interactive Leaflet -->
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Position précise sur la carte
                    <span class="text-gray-400 text-xs font-normal">(facultatif)</span>
                </label>

                <p class="text-xs text-gray-600 mb-2">
                    Cliquez sur la carte pour placer un marqueur à l'endroit du projet.
                </p>

                <div id="map" 
                     style="height: 400px;" 
                     class="rounded border border-gray-300 shadow-sm">
                </div>

                <p id="coordonnees-affichage" class="text-xs text-gray-600 mt-2 italic">
                    Aucune position sélectionnée pour l'instant.
                </p>

                <input type="hidden" id="latitude" name="latitude" value="<?= htmlspecialchars($donnees['latitude'] ?? '') ?>">
                <input type="hidden" id="longitude" name="longitude" value="<?= htmlspecialchars($donnees['longitude'] ?? '') ?>">
            </div>
        </div>

        <!-- ============================================ -->
        <!-- SECTION 4 : Photos (facultatif)              -->
        <!-- ============================================ -->
        <div>
            <h2 class="text-xl font-semibold mb-4 pb-2 border-b">
                4. Photos <span class="text-gray-400 text-sm font-normal">(facultatif)</span>
            </h2>

            <div class="space-y-3">
                <label for="photos" class="block text-sm font-medium text-gray-700">
                    Ajoutez jusqu'à 3 photos pour illustrer votre projet
                </label>

                <input
                    type="file"
                    id="photos"
                    name="photos[]"
                    multiple
                    accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                    class="block w-full text-sm text-gray-700 
                           file:mr-4 file:py-2 file:px-4 
                           file:rounded file:border-0 
                           file:text-sm file:font-semibold 
                           file:bg-orange-50 file:text-orange-700 
                           hover:file:bg-orange-100 cursor-pointer">

                <p class="text-xs text-gray-500">
                    Formats acceptés : JPEG, PNG &nbsp;•&nbsp;
                    Taille max : 5 Mo par photo &nbsp;•&nbsp;
                    Maximum : 3 photos
                </p>

                <div id="apercu-photos" class="hidden mt-3 grid grid-cols-3 gap-3"></div>
                <p id="erreur-photos" class="hidden text-sm text-red-600 mt-2"></p>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- BOUTONS                                      -->
        <!-- ============================================ -->
        <div class="flex justify-between items-center pt-6 border-t">
            <a href="<?= $base ?>/profil" class="text-gray-600 hover:underline">
                ← Annuler
            </a>
            <button type="submit" class="btn-primary">
                Soumettre le projet
            </button>
        </div>

    </form>
</div>

<?php
// ============================================================
// CSS LEAFLET — injecté dans le <head> du layout
// ============================================================
$cssAdditionnel = <<<HTML
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
HTML;

// ============================================================
// JS LEAFLET + UPLOAD APERÇU — injectés avant </body>
// ============================================================
$scriptAdditionnel = <<<HTML
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Script de la carte interactive -->
<script>
(function () {
    "use strict";

    const LAT_NIAMEY = 13.5128;
    const LNG_NIAMEY = 2.1128;
    const ZOOM_DEFAUT = 6;
    const ZOOM_CIBLE  = 13;

    const carte = L.map("map").setView([LAT_NIAMEY, LNG_NIAMEY], ZOOM_DEFAUT);

    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(carte);

    const inputLat = document.getElementById("latitude");
    const inputLng = document.getElementById("longitude");
    const affichage = document.getElementById("coordonnees-affichage");

    let marqueurCourant = null;

    if (inputLat.value && inputLng.value) {
        const latInitiale = parseFloat(inputLat.value);
        const lngInitiale = parseFloat(inputLng.value);
        placerMarqueur(latInitiale, lngInitiale);
        carte.setView([latInitiale, lngInitiale], ZOOM_CIBLE);
    }

    carte.on("click", function (e) {
        placerMarqueur(e.latlng.lat, e.latlng.lng);
    });

    function placerMarqueur(lat, lng) {
        if (marqueurCourant !== null) {
            carte.removeLayer(marqueurCourant);
        }
        marqueurCourant = L.marker([lat, lng]).addTo(carte);

        const latFmt = lat.toFixed(7);
        const lngFmt = lng.toFixed(7);

        inputLat.value = latFmt;
        inputLng.value = lngFmt;

        affichage.textContent = "Position sélectionnée : " + latFmt + ", " + lngFmt;
        affichage.classList.remove("italic", "text-gray-600");
        affichage.classList.add("text-green-700", "font-medium");
    }

})();
</script>

<!-- Script d'aperçu et validation client des photos -->
<script>
(function () {
    "use strict";

    const NB_MAX_PHOTOS = 3;
    const TAILLE_MAX_OCTETS = 5 * 1024 * 1024;
    const TYPES_ACCEPTES = ["image/jpeg", "image/png"];

    const inputPhotos = document.getElementById("photos");
    const apercu = document.getElementById("apercu-photos");
    const erreurZone = document.getElementById("erreur-photos");

    inputPhotos.addEventListener("change", function () {
        const fichiers = Array.from(inputPhotos.files);
        erreurZone.classList.add("hidden");
        apercu.innerHTML = "";

        if (fichiers.length > NB_MAX_PHOTOS) {
            afficherErreur("Maximum " + NB_MAX_PHOTOS + " photos. Vous en avez sélectionné " + fichiers.length + ".");
            inputPhotos.value = "";
            return;
        }

        for (const fichier of fichiers) {
            if (!TYPES_ACCEPTES.includes(fichier.type)) {
                afficherErreur("Format non accepté : « " + fichier.name + " ». Utilisez JPEG ou PNG.");
                inputPhotos.value = "";
                return;
            }
            if (fichier.size > TAILLE_MAX_OCTETS) {
                const tailleMo = (fichier.size / 1024 / 1024).toFixed(2);
                afficherErreur("« " + fichier.name + " » fait " + tailleMo + " Mo. Maximum : 5 Mo.");
                inputPhotos.value = "";
                return;
            }
        }

        if (fichiers.length > 0) {
            apercu.classList.remove("hidden");
            fichiers.forEach(function (fichier) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const div = document.createElement("div");
                    div.className = "relative";
                    div.innerHTML = '<img src="' + e.target.result + '" class="w-full h-32 object-cover rounded border border-gray-300">' +
                                    '<p class="text-xs text-gray-600 mt-1 truncate">' + fichier.name + '</p>';
                    apercu.appendChild(div);
                };
                reader.readAsDataURL(fichier);
            });
        } else {
            apercu.classList.add("hidden");
        }
    });

    function afficherErreur(message) {
        erreurZone.textContent = "" + message;
        erreurZone.classList.remove("hidden");
        apercu.classList.add("hidden");
    }

})();
</script>
HTML;
?>