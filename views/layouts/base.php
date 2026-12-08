<?php
// ============================================================
// VARIABLES D'ÉTAT POUR LE MENU DYNAMIQUE
// ============================================================
$base = '/ecitoyen-niger/public';
$estConnecte = isset($_SESSION['id_user']);
$role   = $_SESSION['role'] ?? null;
$prenom = $_SESSION['prenom'] ?? '';
$nom    = $_SESSION['nom'] ?? '';

$uriActuelle = $_SERVER['REQUEST_URI'] ?? '';
$estPageAuth = str_contains($uriActuelle, '/login') || str_contains($uriActuelle, '/register');

// Chemin courant nettoyé (sans préfixe WAMP ni query) → pour l'onglet actif du menu
$cheminActuel = parse_url($uriActuelle, PHP_URL_PATH) ?? '/';
if (str_starts_with($cheminActuel, $base)) {
    $cheminActuel = substr($cheminActuel, strlen($base));
}
$cheminActuel = rtrim($cheminActuel, '/') ?: '/';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre ?? 'e-Citoyen Niger') ?> | e-Citoyen Niger</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
    <?= $cssAdditionnel ?? '' ?>
    <style>
        :root {
            --niger-orange: #E05206;
            --niger-vert: #0DB02B;
            --niger-blanc: #FFFFFF;
            --niger-noir: #1F2430;
            --gris-clair: #F4F5F7;
            --gris-moyen: #6B7280;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--gris-clair);
            color: #1A1A1A;
            -webkit-font-smoothing: antialiased;
        }

        /* Bandeau drapeau */
        .bandeau-drapeau { display: flex; height: 4px; }
        .bandeau-drapeau div { flex: 1; }
        .bandeau-orange { background-color: var(--niger-orange); }
        .bandeau-blanc  { background-color: var(--niger-blanc); border-top: 1px solid #e5e7eb; border-bottom: 1px solid #e5e7eb; }
        .bandeau-vert   { background-color: var(--niger-vert); }

        /* Boutons */
        .btn-primary, .btn-secondary, .btn-danger {
            padding: 9px 18px; border-radius: 8px; font-weight: 600;
            display: inline-block; transition: all .15s ease; cursor: pointer; line-height: 1.2;
        }
        .btn-primary { background-color: var(--niger-orange); color: #fff; }
        .btn-primary:hover { background-color: #c2470a; }
        .btn-secondary { background-color: #fff; color: #1A1A1A; border: 1px solid #d1d5db; }
        .btn-secondary:hover { background-color: var(--gris-clair); border-color: #9ca3af; }
        .btn-danger { background-color: #DC2626; color: #fff; }
        .btn-danger:hover { background-color: #b91c1c; }

        /* En-tête institutionnel */
        header.gouvernement { background-color: #fff; border-bottom: 1px solid #e5e7eb; padding: 12px 0; }

        /* Navigation */
        nav.principal { background-color: var(--niger-noir); }
        nav.principal .nav-lien {
            color: #d1d5db; margin-right: 22px; font-weight: 500; font-size: 0.95rem;
            padding: 14px 0; display: inline-block; background: none; cursor: pointer;
            border-bottom: 3px solid transparent; transition: color .15s ease, border-color .15s ease;
        }
        nav.principal .nav-lien:hover { color: #fff; }
        nav.principal .nav-lien.actif { color: var(--niger-orange); border-bottom-color: var(--niger-orange); }

        /* Footer */
        footer.officiel { background-color: var(--niger-noir); color: #fff; padding: 32px 0; margin-top: 48px; }
    </style>
</head>
<body>
    <div class="bandeau-drapeau"><div class="bandeau-orange"></div><div class="bandeau-blanc"></div><div class="bandeau-vert"></div></div>

    <!-- ============================ EN-TÊTE ============================ -->
    <header class="gouvernement">
        <div class="container mx-auto px-4 flex items-center justify-between gap-4">
            <!-- Gauche : armoirie + identité nationale -->
            <a href="<?= $base ?>/" class="flex items-center gap-3 group">
                <img src="<?= $base ?>/images/armoirie-niger.png"
                     alt="Armoiries de la République du Niger"
                     class="h-11 md:h-12 w-auto flex-shrink-0">
                <span class="leading-tight">
                    <span class="block text-[11px] text-gray-500 uppercase tracking-wide">République du Niger</span>
                    <span class="block text-lg md:text-xl font-bold group-hover:opacity-90" style="color: var(--niger-orange);">e-Citoyen Niger</span>
                </span>
            </a>
            <!-- Droite : logo ANSI (wordmark sans l'emblème, pour éviter la redondance avec l'armoirie) -->
            <img src="<?= $base ?>/images/ansi-wordmark.png"
                 alt="ANSI — Agence Nationale pour la Société de l'Information"
                 class="h-8 md:h-10 w-auto flex-shrink-0">
        </div>
    </header>

    <!-- ============================ NAVIGATION ============================ -->
    <nav class="principal">
        <div class="container mx-auto px-4 flex flex-wrap justify-between items-center gap-x-4">

            <?php if ($estPageAuth): ?>
                <a href="<?= $base ?>/" class="nav-lien">← Retour à l'accueil</a>
                <span></span>

            <?php elseif ($estConnecte): ?>
                <div class="flex flex-wrap items-center">
                    <?php switch ($role):
                        case 'admin': ?>
                            <?= navLien($base, '/admin', 'Tableau de bord', $cheminActuel, true) ?>
                            <?= navLien($base, '/admin/utilisateurs', 'Utilisateurs', $cheminActuel) ?>
                            <?= navLien($base, '/services', 'Services', $cheminActuel) ?>
                            <?= navLien($base, '/admin/categories', 'Catégories', $cheminActuel) ?>
                            <?= navLien($base, '/admin/soumissions', 'Soumissions', $cheminActuel) ?>
                            <?= navLien($base, '/admin/kyc', 'KYC', $cheminActuel) ?>
                            <?= navLien($base, '/admin/statistiques', 'Statistiques', $cheminActuel) ?>
                            <?php break;

                        case 'agent': ?>
                            <?= navLien($base, '/agent', 'Tableau de bord', $cheminActuel, true) ?>
                            <?php if (($_SESSION['nom_service'] ?? '') === 'Affectation'): ?>
                                <?= navLien($base, '/agent/soumissions', 'Soumissions à instruire', $cheminActuel) ?>
                                <?= navLien($base, '/admin/kyc', 'KYC à valider', $cheminActuel) ?>
                            <?php else: ?>
                                <?= navLien($base, '/agent/service', 'Mon service', $cheminActuel) ?>
                            <?php endif; ?>
                            <?= navLien($base, '/doleances', 'Doléances', $cheminActuel) ?>
                            <?= navLien($base, '/projets', 'Projets', $cheminActuel) ?>
                            <?= navLien($base, '/carte', 'Carte', $cheminActuel) ?>
                            <?php break;

                        case 'responsable': ?>
                            <?= navLien($base, '/responsable', 'Tableau de bord', $cheminActuel, true) ?>
                            <?= navLien($base, '/responsable/soumissions', 'Dossiers du service', $cheminActuel) ?>
                            <?= navLien($base, '/responsable/equipe', 'Mon équipe', $cheminActuel) ?>
                            <?= navLien($base, '/doleances', 'Doléances', $cheminActuel) ?>
                            <?= navLien($base, '/projets', 'Projets', $cheminActuel) ?>
                            <?php break;

                        case 'porteur_projet': ?>
                            <?= navLien($base, '/profil', 'Tableau de bord', $cheminActuel, true) ?>
                            <?= navLien($base, '/profil/doleances', 'Mes doléances', $cheminActuel) ?>
                            <?= navLien($base, '/profil/projets', 'Mes projets', $cheminActuel) ?>
                            <?= navLien($base, '/doleances', 'Doléances', $cheminActuel) ?>
                            <?= navLien($base, '/projets', 'Projets', $cheminActuel) ?>
                            <?= navLien($base, '/carte', 'Carte', $cheminActuel) ?>
                            <?php break;
                    endswitch; ?>
                </div>

                <!-- Droite : nom + badge rôle + déconnexion -->
                <div class="text-sm flex items-center gap-3 text-gray-200">
                    <span class="inline-flex items-center gap-1.5">
                        <?= icone('utilisateur', 'w-4 h-4') ?> <?= htmlspecialchars($prenom) ?> <?= htmlspecialchars($nom) ?>
                    </span>
                    <?php
                    [$couleurBadge, $libelleBadge] = match ($role) {
                        'admin'          => ['bg-red-600 text-white',    'Admin'],
                        'agent'          => ['bg-blue-600 text-white',   'Agent'],
                        'responsable'    => ['bg-purple-600 text-white', 'Responsable'],
                        'porteur_projet' => ['bg-green-600 text-white',  'Porteur'],
                        default          => ['bg-gray-500 text-white',   'Utilisateur'],
                    };
                    ?>
                    <span class="inline-block px-2 py-0.5 rounded text-xs font-semibold <?= $couleurBadge ?>"><?= $libelleBadge ?></span>
                    <button type="button" id="btn-logout" class="nav-lien inline-flex items-center gap-1.5" style="border:0;padding:14px 0;">
                        <?= icone('deconnexion', 'w-4 h-4') ?> Déconnexion
                    </button>
                </div>

            <?php else: ?>
                <div class="flex flex-wrap items-center">
                    <?= navLien($base, '/', 'Accueil', $cheminActuel, true) ?>
                    <?= navLien($base, '/doleances', 'Doléances', $cheminActuel) ?>
                    <?= navLien($base, '/projets', 'Projets', $cheminActuel) ?>
                    <?= navLien($base, '/doleances/suivre', 'Suivre une doléance', $cheminActuel) ?>
                    <?= navLien($base, '/projets/suivre', 'Suivre un projet', $cheminActuel) ?>
                    <?= navLien($base, '/carte', 'Carte', $cheminActuel) ?>
                    <?= navLien($base, '/statistiques', 'Statistiques', $cheminActuel) ?>
                </div>
                <div class="text-sm flex items-center gap-3 py-2">
                    <a href="<?= $base ?>/login"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md border border-gray-400 text-gray-100 hover:bg-white hover:text-gray-900 transition">
                        <?= icone('connexion', 'w-4 h-4') ?> Connexion
                    </a>
                    <a href="<?= $base ?>/register"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md font-semibold text-white transition"
                       style="background-color: var(--niger-orange);"
                       onmouseover="this.style.backgroundColor='#c2470a'" onmouseout="this.style.backgroundColor='var(--niger-orange)'">
                        <?= icone('creer-compte', 'w-4 h-4') ?> Créer un compte
                    </a>
                </div>
            <?php endif; ?>

        </div>
    </nav>

    <main class="container mx-auto px-4 py-8">
        <?= $contenu ?>
    </main>

    <!-- ============================ MODAL : connexion requise ============================ -->
    <div id="modal-login" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4">
        <div id="modal-login-overlay" class="absolute inset-0 bg-black bg-opacity-50"></div>
        <div class="relative bg-white rounded-lg shadow-2xl max-w-md w-full p-6 z-10">
            <button type="button" id="modal-login-close" aria-label="Fermer" class="absolute top-3 right-3 text-gray-400 hover:text-gray-700">
                <?= icone('fermer', 'w-6 h-6') ?>
            </button>
            <h2 class="text-xl font-bold mb-3 inline-flex items-center gap-2" style="color: var(--niger-orange);">
                <?= icone('cadenas', 'w-5 h-5') ?> Connexion requise
            </h2>
            <p id="modal-login-message" class="text-gray-700 mb-6">
                Pour interagir avec cette doléance, vous devez être connecté ou créer un compte.
            </p>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="<?= $base ?>/login" class="btn-primary text-center flex-1 inline-flex items-center justify-center gap-2">
                    <?= icone('connexion', 'w-5 h-5') ?> Se connecter
                </a>
                <a href="<?= $base ?>/register" class="btn-secondary text-center flex-1 inline-flex items-center justify-center gap-2">
                    <?= icone('creer-compte', 'w-5 h-5') ?> Créer un compte
                </a>
            </div>
            <button type="button" id="modal-login-cancel" class="w-full mt-3 text-gray-600 hover:underline text-sm">
                Annuler et continuer la consultation
            </button>
        </div>
    </div>

    <?php if ($estConnecte): ?>
    <!-- ============================ MODAL : confirmation déconnexion ============================ -->
    <div id="modal-logout" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4">
        <div id="modal-logout-overlay" class="absolute inset-0 bg-black bg-opacity-50"></div>
        <div class="relative bg-white rounded-lg shadow-2xl max-w-sm w-full p-6 z-10">
            <h2 class="text-lg font-bold mb-2 inline-flex items-center gap-2">
                <?= icone('deconnexion', 'w-5 h-5') ?> Déconnexion
            </h2>
            <p class="text-gray-600 mb-6 text-sm">Voulez-vous vraiment vous déconnecter de votre espace ?</p>
            <div class="flex gap-3 justify-end">
                <button type="button" id="modal-logout-cancel" class="btn-secondary">Annuler</button>
                <form method="POST" action="<?= $base ?>/logout" class="inline">
                    <button type="submit" class="btn-danger">Se déconnecter</button>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- ============================ SCRIPTS MODALES ============================ -->
    <script>
    (function () {
        'use strict';

        function gererModal(idModal, idOverlay, idCancel) {
            const modal = document.getElementById(idModal);
            if (!modal) return null;
            const overlay = document.getElementById(idOverlay);
            const cancel = idCancel ? document.getElementById(idCancel) : null;
            let focusPrecedent = null;

            function ouvrir() { focusPrecedent = document.activeElement; modal.classList.remove('hidden'); document.body.classList.add('overflow-hidden'); }
            function fermer() { modal.classList.add('hidden'); document.body.classList.remove('overflow-hidden'); if (focusPrecedent) focusPrecedent.focus(); }

            if (overlay) overlay.addEventListener('click', fermer);
            if (cancel) cancel.addEventListener('click', fermer);
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) fermer();
            });
            return { ouvrir, fermer };
        }

        // Modal de connexion
        const login = gererModal('modal-login', 'modal-login-overlay', 'modal-login-cancel');
        const btnLoginClose = document.getElementById('modal-login-close');
        const loginMessage = document.getElementById('modal-login-message');
        if (login && btnLoginClose) btnLoginClose.addEventListener('click', login.fermer);
        window.ouvrirModalConnexion = function (texte) {
            if (!login) return;
            if (texte && loginMessage) loginMessage.textContent = texte;
            login.ouvrir();
        };

        // Modal de déconnexion
        const logout = gererModal('modal-logout', 'modal-logout-overlay', 'modal-logout-cancel');
        const btnLogout = document.getElementById('btn-logout');
        if (logout && btnLogout) btnLogout.addEventListener('click', logout.ouvrir);
    })();
    </script>

    <!-- ============================ FOOTER ============================ -->
    <footer class="officiel">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="font-bold text-lg mb-3" style="color: var(--niger-orange);">e-Citoyen Niger</h3>
                    <p class="text-sm text-gray-300">Plateforme nationale de gouvernance citoyenne, développée par l'ANSI dans le cadre de la stratégie « Niger 2.0 ».</p>
                </div>
                <div>
                    <h3 class="font-bold text-lg mb-3">Liens utiles</h3>
                    <ul class="text-sm text-gray-300 space-y-1">
                        <li>République du Niger</li>
                        <li>Ministère de la Communication</li>
                        <li>ANSI</li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-bold text-lg mb-3">Contact</h3>
                    <p class="text-sm text-gray-300">Niamey, Niger</p>
                    <p class="text-sm text-gray-300">contact@ecitoyen.ne</p>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-4 text-center text-sm text-gray-400">
                © <?= date('Y') ?> ANSI — République du Niger. Tous droits réservés.
            </div>
        </div>
    </footer>

    <div class="bandeau-drapeau"><div class="bandeau-orange"></div><div class="bandeau-blanc"></div><div class="bandeau-vert"></div></div>

    <?= $scriptAdditionnel ?? '' ?>
</body>
</html>
