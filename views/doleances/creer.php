<div class="max-w-3xl mx-auto px-4 py-8">
    <!-- En-tête -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">
            Soumettre une doléance
        </h1>
        <p class="text-gray-600">
            Signalez un problème dans votre quartier. Aucune inscription requise.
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
    <form method="POST" action="<?= $base ?>/doleances" enctype="multipart/form-data" class="bg-white rounded-lg shadow-md p-8 space-y-6">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

        <!-- ============================================ -->
        <!-- SECTION 1 : Vos coordonnées                  -->
        <!-- ============================================ -->
        <div>
            <h2 class="text-xl font-semibold mb-4 pb-2 border-b">
                1. Vos coordonnées
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="contact_nom" class="block text-sm font-medium text-gray-700 mb-1">
                        Nom complet <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="contact_nom"
                        name="contact_nom"
                        required
                        maxlength="150"
                        value="<?= htmlspecialchars($donnees['contact_nom'] ?? '') ?>"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    >
                </div>

                <div>
                    <label for="contact_telephone" class="block text-sm font-medium text-gray-700 mb-1">
                        Téléphone <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="tel"
                        id="contact_telephone"
                        name="contact_telephone"
                        required
                        maxlength="20"
                        placeholder="Ex : 90 12 34 56"
                        value="<?= htmlspecialchars($donnees['contact_telephone'] ?? '') ?>"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    >
                </div>

                <div class="md:col-span-2">
                    <label for="contact_email" class="block text-sm font-medium text-gray-700 mb-1">
                        Email <span class="text-gray-400 text-xs">(facultatif)</span>
                    </label>
                    <input
                        type="email"
                        id="contact_email"
                        name="contact_email"
                        maxlength="150"
                        value="<?= htmlspecialchars($donnees['contact_email'] ?? '') ?>"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    >
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- SECTION 2 : Description du problème          -->
        <!-- ============================================ -->
        <div>
            <h2 class="text-xl font-semibold mb-4 pb-2 border-b">
                2. Description du problème
            </h2>

            <div class="space-y-4">
                <div>
                    <label for="titre" class="block text-sm font-medium text-gray-700 mb-1">
                        Titre <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="titre"
                        name="titre"
                        required
                        maxlength="255"
                        placeholder="Ex : Lampadaire éteint depuis 2 semaines"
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
                        Description détaillée <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        required
                        rows="5"
                        placeholder="Décrivez précisément le problème : depuis quand, ce qui se passe, l'impact sur le quartier..."
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    ><?= htmlspecialchars($donnees['description'] ?? '') ?></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Niveau d'urgence
                    </label>
                    <div class="flex flex-wrap gap-3">
                        <?php
                        $urgences = [
                            'faible'   => 'Faible',
                            'moyenne'  => 'Moyenne',
                            'haute'    => 'Haute',
                            'critique' => 'Critique',
                        ];
                        $urgenceChoisie = $donnees['urgence'] ?? 'moyenne';
                        foreach ($urgences as $valeur => $libelle):
                        ?>
                            <label class="flex items-center cursor-pointer">
                                <input
                                    type="radio"
                                    name="urgence"
                                    value="<?= $valeur ?>"
                                    <?= ($urgenceChoisie === $valeur) ? 'checked' : '' ?>
                                    class="mr-2"
                                >
                                <span><?= $libelle ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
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

            <!-- ============================================ -->
            <!-- Carte interactive Leaflet                    -->
            <!-- ============================================ -->
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Position précise sur la carte
                    <span class="text-gray-400 text-xs font-normal">(facultatif)</span>
                </label>

                <p class="text-xs text-gray-600 mb-2">
                    Cliquez sur la carte pour placer un marqueur à l'endroit exact du problème.
                </p>

                <!-- Conteneur de la carte (hauteur fixe obligatoire) -->
                <div id="map" 
                     style="height: 400px;" 
                     class="rounded border border-gray-300 shadow-sm">
                </div>

                <!-- Affichage des coordonnées sélectionnées (lecture seule) -->
                <p id="coordonnees-affichage" class="text-xs text-gray-600 mt-2 italic">
                    Aucune position sélectionnée pour l'instant.
                </p>

                <!-- Inputs hidden envoyés au serveur -->
                <input type="hidden" 
                       id="latitude" 
                       name="latitude" 
                       value="<?= htmlspecialchars($donnees['latitude'] ?? '') ?>">
                <input type="hidden" 
                       id="longitude" 
                       name="longitude" 
                       value="<?= htmlspecialchars($donnees['longitude'] ?? '') ?>">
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
                    Ajoutez jusqu'à 3 photos pour illustrer le problème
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

                <!-- Zone d'aperçu (sera remplie par JS) -->
                <div id="apercu-photos" class="hidden mt-3 grid grid-cols-3 gap-3"></div>

                <!-- Zone d'erreur client (max 3, taille...) -->
                <p id="erreur-photos" class="hidden text-sm text-red-600 mt-2"></p>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- BOUTONS                                      -->
        <!-- ============================================ -->
        <div class="flex justify-between items-center pt-6 border-t">
            <a href="<?= $base ?>/" class="text-gray-600 hover:underline">
                ← Annuler
            </a>
            <button type="submit" class="btn-primary">
                Soumettre la doléance
            </button>
        </div>

    </form>
</div>
<?php
// ============================================================
// CSS LEAFLET — injecté dans le <head> du layout
// ============================================================
$cssAdditionnel = <<<HTML
<!-- Leaflet CSS -->
<link rel="stylesheet" 
      href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
      integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
      crossorigin="">
HTML;

// ============================================================
// JS LEAFLET — injecté avant </body> du layout
// ============================================================
$scriptAdditionnel = <<<HTML
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""></script>

<!-- Script de la carte interactive -->
<script>
(function () {
    "use strict";

    // Constantes : centre par défaut = Niamey
    const LAT_NIAMEY = 13.5128;
    const LNG_NIAMEY = 2.1128;
    const ZOOM_DEFAUT = 6;
    const ZOOM_CIBLE  = 13;

    // Initialisation de la carte
    const carte = L.map("map").setView([LAT_NIAMEY, LNG_NIAMEY], ZOOM_DEFAUT);

    // Couche de tuiles OpenStreetMap
    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(carte);

    // Références aux éléments du DOM
    const inputLat = document.getElementById("latitude");
    const inputLng = document.getElementById("longitude");
    const affichage = document.getElementById("coordonnees-affichage");

    // Variable du marqueur courant (null au départ)
    let marqueurCourant = null;

    // Réafficher le marqueur si lat/lng déjà saisies (cas réaffichage erreur)
    if (inputLat.value && inputLng.value) {
        const latInitiale = parseFloat(inputLat.value);
        const lngInitiale = parseFloat(inputLng.value);
        placerMarqueur(latInitiale, lngInitiale);
        carte.setView([latInitiale, lngInitiale], ZOOM_CIBLE);
    }

    // Écoute des clics sur la carte
    carte.on("click", function (e) {
        placerMarqueur(e.latlng.lat, e.latlng.lng);
    });

    // Place ou déplace le marqueur, met à jour les inputs et l'affichage
    function placerMarqueur(lat, lng) {
        // Supprimer l'ancien marqueur s'il existe
        if (marqueurCourant !== null) {
            carte.removeLayer(marqueurCourant);
        }

        // Créer le nouveau marqueur
        marqueurCourant = L.marker([lat, lng]).addTo(carte);

        // Arrondir à 7 décimales (compatible DECIMAL(10,8))
        const latFmt = lat.toFixed(7);
        const lngFmt = lng.toFixed(7);

        // Mise à jour des inputs hidden
        inputLat.value = latFmt;
        inputLng.value = lngFmt;

        // Mise à jour de l'affichage utilisateur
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
    const TAILLE_MAX_OCTETS = 5 * 1024 * 1024; // 5 Mo
    const TYPES_ACCEPTES = ["image/jpeg", "image/png"];

    const inputPhotos = document.getElementById("photos");
    const apercu = document.getElementById("apercu-photos");
    const erreurZone = document.getElementById("erreur-photos");

    inputPhotos.addEventListener("change", function () {
        const fichiers = Array.from(inputPhotos.files);
        erreurZone.classList.add("hidden");
        apercu.innerHTML = "";

        // Vérif 1 : nombre max
        if (fichiers.length > NB_MAX_PHOTOS) {
            afficherErreur("Maximum " + NB_MAX_PHOTOS + " photos. Vous en avez sélectionné " + fichiers.length + ".");
            inputPhotos.value = "";
            return;
        }

        // Vérif 2 et 3 : type et taille de chaque fichier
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

        // Tout est OK : génération des aperçus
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