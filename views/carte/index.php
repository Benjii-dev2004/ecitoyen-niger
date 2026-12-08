<?php
// Construit la liste des marqueurs (PHP -> JSON -> JS).
// L'URL de détail dépend du type (doléance orange / projet vert).
$markers = [];
foreach ($soumissions as $s) {
    if ($s['latitude'] === null || $s['longitude'] === null) {
        continue;
    }
    $markers[] = [
        'lat'       => (float) $s['latitude'],
        'lng'       => (float) $s['longitude'],
        'titre'     => $s['titre'],
        'reference' => $s['reference'],
        'type'      => $s['type'],
        'url'       => $base . ($s['type'] === 'projet' ? '/projets/' : '/doleances/') . (int) $s['id_soumission'],
    ];
}
// JSON_HEX_TAG empêche toute évasion via </script> ; UNESCAPED_UNICODE pour les accents.
$markersJson = json_encode($markers, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
?>
<div class="max-w-6xl mx-auto px-4 py-8">

    <div class="flex items-center justify-between mb-4">
        <h1 class="text-3xl font-bold text-gray-900">Carte des soumissions</h1>
        <span class="text-sm text-gray-500"><?= count($markers) ?> point<?= count($markers) > 1 ? 's' : '' ?></span>
    </div>

    <!-- Légende -->
    <div class="flex gap-6 mb-4 text-sm text-gray-700">
        <span class="inline-flex items-center gap-2">
            <span style="width:12px;height:12px;border-radius:50%;background:#E05206;display:inline-block;"></span> Doléances
        </span>
        <span class="inline-flex items-center gap-2">
            <span style="width:12px;height:12px;border-radius:50%;background:#0DB02B;display:inline-block;"></span> Projets
        </span>
    </div>

    <?php if (empty($markers)): ?>
        <div class="bg-white rounded-lg shadow-sm p-12 text-center text-gray-500">
            Aucune soumission géolocalisée pour le moment.
        </div>
    <?php else: ?>
        <div id="carte-publique" style="height: 600px;" class="rounded-lg border border-gray-300 shadow-sm"></div>
        <script type="application/json" id="carte-data"><?= $markersJson ?></script>
    <?php endif; ?>

</div>
<?php
// ============================================================
// CSS + JS Leaflet (toujours chargés : la page EST une carte)
// ============================================================
$cssAdditionnel = <<<HTML
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
HTML;

$scriptAdditionnel = <<<HTML
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
    "use strict";

    const conteneur = document.getElementById("carte-publique");
    const data = document.getElementById("carte-data");
    if (!conteneur || !data) return;

    let markers = [];
    try { markers = JSON.parse(data.textContent); } catch (e) { return; }

    // Vue par défaut centrée sur le Niger
    const carte = L.map("carte-publique").setView([17.6, 9.4], 5);

    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(carte);

    const positions = [];
    markers.forEach(function (m) {
        const marqueur = L.circleMarker([m.lat, m.lng], {
            radius: 8,
            color: "#ffffff",
            weight: 2,
            fillColor: m.type === "projet" ? "#0DB02B" : "#E05206",
            fillOpacity: 0.9
        }).addTo(carte);

        // Popup construite via le DOM (textContent) => pas d'injection HTML possible
        const boite = document.createElement("div");

        const ref = document.createElement("div");
        ref.style.fontFamily = "monospace";
        ref.style.fontWeight = "600";
        ref.textContent = m.reference;

        const titre = document.createElement("div");
        titre.style.margin = "4px 0";
        titre.textContent = m.titre;

        const lien = document.createElement("a");
        lien.href = m.url;
        lien.textContent = "Voir le détail →";
        lien.style.fontWeight = "600";
        lien.style.color = m.type === "projet" ? "#0DB02B" : "#E05206";

        boite.appendChild(ref);
        boite.appendChild(titre);
        boite.appendChild(lien);
        marqueur.bindPopup(boite);

        positions.push([m.lat, m.lng]);
    });

    // Cadre automatiquement sur l'ensemble des points
    if (positions.length > 0) {
        carte.fitBounds(positions, { padding: [40, 40], maxZoom: 14 });
    }
})();
</script>
HTML;
?>
