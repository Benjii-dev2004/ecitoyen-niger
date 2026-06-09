<?php
// ============================================================
// CALCUL DES VARIABLES D'ÉTAT POUR LE MENU DYNAMIQUE
// ============================================================

// Préfixe d'URL pour WAMP (sous-dossier du projet)
$base = '/ecitoyen-niger/public';

// État de connexion
$estConnecte = isset($_SESSION['id_user']);

// Rôle de l'utilisateur (null si non connecté)
$role = $_SESSION['role'] ?? null;

// Infos personnelles (pour affichage)
$prenom = $_SESSION['prenom'] ?? '';
$nom = $_SESSION['nom'] ?? '';

// Page actuelle (pour détecter /login et /register)
$uriActuelle = $_SERVER['REQUEST_URI'] ?? '';
$estPageAuth = str_contains($uriActuelle, '/login') 
            || str_contains($uriActuelle, '/register');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titre ?? 'e-Citoyen Niger' ?> | e-Citoyen Niger</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">

    <!-- Ressources CSS additionnelles spécifiques à la vue (injectées par le contrôleur) -->
    <?= $cssAdditionnel ?? '' ?>

    <style>
        :root {
            --niger-orange: #E05206;
            --niger-vert: #0DB02B;
            --niger-blanc: #FFFFFF;
            --niger-noir: #1A1A1A;
            --gris-clair: #F5F5F5;
            --gris-moyen: #6B7280;
        }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: var(--gris-clair);
            color: var(--niger-noir);
        }
        .bandeau-drapeau {
            display: flex;
            height: 4px;
        }
        .bandeau-drapeau div { flex: 1; }
        .bandeau-orange { background-color: var(--niger-orange); }
        .bandeau-blanc { background-color: var(--niger-blanc); border-top: 1px solid #ddd; border-bottom: 1px solid #ddd; }
        .bandeau-vert { background-color: var(--niger-vert); }
        
        .btn-primary {
            background-color: var(--niger-orange);
            color: white;
            padding: 8px 16px;
            border-radius: 4px;
            font-weight: 600;
            display: inline-block;
            transition: background-color 0.2s;
        }
        .btn-primary:hover { background-color: #B84105; }
        
        .btn-secondary {
            background-color: white;
            color: var(--niger-noir);
            padding: 8px 16px;
            border-radius: 4px;
            font-weight: 600;
            border: 1px solid #ddd;
            display: inline-block;
        }
        .btn-secondary:hover { background-color: var(--gris-clair); }
        
        .btn-danger {
            background-color: #DC2626;
            color: white;
            padding: 8px 16px;
            border-radius: 4px;
            font-weight: 600;
            display: inline-block;
        }
        
        header.gouvernement {
            background-color: white;
            border-bottom: 3px solid var(--niger-orange);
            padding: 16px 0;
        }
        
        nav.principal {
            background-color: var(--niger-noir);
            color: white;
            padding: 12px 0;
        }
        nav.principal a {
            color: white;
            margin-right: 24px;
            font-weight: 500;
        }
        nav.principal a:hover { color: var(--niger-orange); }
        
        footer.officiel {
            background-color: var(--niger-noir);
            color: white;
            padding: 32px 0;
            margin-top: 48px;
        }
    </style>
</head>
<body>
    <!-- Bandeau aux couleurs du Niger -->
    <div class="bandeau-drapeau">
        <div class="bandeau-orange"></div>
        <div class="bandeau-blanc"></div>
        <div class="bandeau-vert"></div>
    </div>

    <!-- Header officiel -->
    <header class="gouvernement">
        <div class="container mx-auto px-4 flex items-center justify-between gap-4">

            <!-- BLOC GAUCHE : Armoirie + identité nationale -->
            <div class="flex items-center gap-4">
                <!-- Armoirie de la République du Niger -->
                <img src="<?= $base ?>/images/armoirie-niger.png"
                     alt="Armoiries de la République du Niger"
                     class="h-16 w-auto flex-shrink-0">

                <!-- Texte identité nationale -->
                <div>
                    <p class="text-xs text-gray-600 uppercase tracking-wide">République du Niger</p>
                    <p class="text-xs text-gray-600 italic">Fraternité — Travail — Progrès</p>
                    <h1 class="text-2xl font-bold mt-1" style="color: var(--niger-orange);">e-Citoyen Niger</h1>
                </div>
            </div>

            <!-- BLOC DROITE : ANSI -->
            <div class="text-right text-sm">
                <p class="font-semibold">ANSI</p>
                <p class="text-gray-600">Agence Nationale pour la</p>
                <p class="text-gray-600">Société de l'Information</p>
            </div>

        </div>
    </header>

    <!-- Navigation principale (dynamique selon le rôle) -->
    <nav class="principal">
        <div class="container mx-auto px-4 flex justify-between items-center">

            <?php if ($estPageAuth): ?>
                <!-- ============================================ -->
                <!-- CAS 1 : Page /login ou /register             -->
                <!-- Menu réduit : juste un retour à l'accueil    -->
                <!-- ============================================ -->
                <a href="<?= $base ?>/" class="text-orange-400 hover:underline">
                    ← Retour à l'accueil
                </a>
                <div></div> <!-- Spacer pour que le flex justify-between marche -->

            <?php elseif ($estConnecte): ?>
                <!-- ============================================ -->
                <!-- CAS 2 : Utilisateur connecté                 -->
                <!-- Menu spécifique au rôle                      -->
                <!-- ============================================ -->
                <div>
                    <?php switch ($role):
                        case 'admin': ?>
                            <!-- Menu Admin -->
                            <a href="<?= $base ?>/admin">Tableau de bord</a>
                            <a href="<?= $base ?>/admin/utilisateurs">Utilisateurs</a>
                            <a href="<?= $base ?>/services">Services</a>
                            <a href="<?= $base ?>/admin/categories">Catégories</a>
                            <a href="<?= $base ?>/admin/soumissions">Soumissions</a>
                            <a href="<?= $base ?>/admin/kyc">KYC</a>
                            <a href="<?= $base ?>/admin/statistiques">Stats</a>
                            <?php break;

                        case 'agent': ?>
                            <!-- Menu Agent -->
                            <a href="<?= $base ?>/agent">Tableau de bord</a>
                            <?php if (($_SESSION['nom_service'] ?? '') === 'Affectation'): ?>
                                <a href="<?= $base ?>/agent/soumissions">Soumissions à instruire</a>
                            <?php else: ?>
                                <a href="<?= $base ?>/agent/service">Mon service</a>
                            <?php endif; ?>
                            <a href="<?= $base ?>/agent/kyc">KYC à vérifier</a>
                            <a href="<?= $base ?>/doleances">Doléances</a>
                            <a href="<?= $base ?>/projets">Projets</a>
                            <a href="<?= $base ?>/carte">Carte</a>
                            <?php break;

                        case 'responsable': ?>
                            <!-- Menu Responsable -->
                            <a href="<?= $base ?>/responsable">Tableau de bord</a>
                            <a href="<?= $base ?>/responsable/soumissions">Dossiers du service</a>
                            <a href="<?= $base ?>/responsable/equipe">Mon équipe</a>
                            <!-- <a href="<?= $base ?>/responsable/statistiques">Statistiques</a>-->
                            <a href="<?= $base ?>/doleances">Doléances</a>
                            <a href="<?= $base ?>/projets">Projets</a>
                            <?php break;

                        case 'porteur_projet': ?>
                            <!-- Menu Porteur -->
                            <a href="<?= $base ?>/profil">Tableau de bord</a>
                            <a href="<?= $base ?>/profil/doleances">Mes doléances</a>
                            <a href="<?= $base ?>/profil/projets">Mes projets</a>
                            <a href="<?= $base ?>/doleances">Doléances</a>
                            <a href="<?= $base ?>/projets">Projets</a>
                            <a href="<?= $base ?>/carte">Carte</a>
                            <?php break;
                    endswitch; ?>
                </div>
                
                <!-- Bloc de droite : nom + badge + déconnexion (commun à tous les rôles) -->
                <div class="text-sm flex items-center">
                    <!-- Nom complet -->
                    <span class="mr-2">
                        👤 <?= htmlspecialchars($prenom) ?> <?= htmlspecialchars($nom) ?>
                    </span>

                    <!-- Badge coloré du rôle -->
                    <?php
                    // Calcul de la couleur et du libellé selon le rôle
                    [$couleurBadge, $libelleBadge] = match ($role) {
                        'admin'          => ['bg-red-600 text-white',    'Admin'],
                        'agent'          => ['bg-blue-600 text-white',   'Agent'],
                        'responsable'    => ['bg-purple-600 text-white', 'Responsable'],
                        'porteur_projet' => ['bg-green-600 text-white',  'Porteur'],
                        default          => ['bg-gray-500 text-white',   'Utilisateur'],
                    };
                    ?>
                    <span class="inline-block px-2 py-1 rounded text-xs font-semibold mr-3 <?= $couleurBadge ?>">
                        <?= $libelleBadge ?>
                    </span>

                    <!-- Bouton déconnexion -->
                    <form method="POST" action="<?= $base ?>/logout" class="inline">
                        <button type="submit" class="text-orange-400 hover:underline">
                            🚪 Déconnexion
                        </button>
                    </form>
                </div>

            <?php else: ?>
                <!-- ============================================ -->
                <!-- CAS 3 : Visiteur non connecté                -->
                <!-- Menu public complet                          -->
                <!-- ============================================ -->
                <div>
                    <a href="<?= $base ?>/">Accueil</a>
                    <a href="<?= $base ?>/doleances">Doléances</a>
                    <a href="<?= $base ?>/projets">Projets</a>
                    <a href="<?= $base ?>/doleances/suivre">Suivre ma doléance</a>
                     <a href="<?= $base ?>/projets/suivre">Suivre un projet</a>
                    <a href="<?= $base ?>/carte">Carte</a>
                    <a href="<?= $base ?>/statistiques">Statistiques</a>
                </div>
                <div class="text-sm">
                    <a href="<?= $base ?>/login" class="text-orange-400 hover:underline mr-3">
                        🔐 Connexion
                    </a>
                    <a href="<?= $base ?>/register" class="text-orange-400 hover:underline">
                        ✨ Créer un compte
                    </a>
                </div>

            <?php endif; ?>

        </div>
    </nav>

    <!-- Contenu principal injecté ici -->
    <main class="container mx-auto px-4 py-8">
        <?= $contenu ?>
    </main>

    <!-- ============================================ -->
    <!-- MODAL : Connexion requise pour interaction   -->
    <!-- ============================================ -->
    <div id="modal-login" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4">
        <!-- Overlay sombre (clic dessus = fermer) -->
        <div id="modal-login-overlay" class="absolute inset-0 bg-black bg-opacity-50"></div>

        <!-- Contenu modal -->
        <div class="relative bg-white rounded-lg shadow-2xl max-w-md w-full p-6 z-10">
            <!-- Bouton de fermeture en haut à droite -->
            <button type="button"
                    id="modal-login-close"
                    aria-label="Fermer"
                    class="absolute top-3 right-3 text-gray-400 hover:text-gray-700 text-2xl leading-none">
                ✕
            </button>

            <!-- Titre -->
            <h2 class="text-xl font-bold mb-3" style="color: var(--niger-orange);">
                🔐 Connexion requise
            </h2>

            <!-- Message dynamique (sera modifié par JS selon l'action) -->
            <p id="modal-login-message" class="text-gray-700 mb-6">
                Pour interagir avec cette doléance, vous devez être connecté ou créer un compte.
            </p>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="<?= $base ?>/login" class="btn-primary text-center flex-1">
                    🔐 Se connecter
                </a>
                <a href="<?= $base ?>/register" class="btn-secondary text-center flex-1">
                    ✨ Créer un compte
                </a>
            </div>

            <!-- Annuler -->
            <button type="button"
                    id="modal-login-cancel"
                    class="w-full mt-3 text-gray-600 hover:underline text-sm">
                Annuler et continuer la consultation
            </button>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- SCRIPT JAVASCRIPT pour gérer la modal        -->
    <!-- ============================================ -->
    <script>
    (function () {
        'use strict';

        const modal = document.getElementById('modal-login');
        const overlay = document.getElementById('modal-login-overlay');
        const btnClose = document.getElementById('modal-login-close');
        const btnCancel = document.getElementById('modal-login-cancel');
        const message = document.getElementById('modal-login-message');

        // Élément qui avait le focus avant ouverture (pour le restaurer à la fermeture)
        let elementFocusPrecedent = null;

        /**
         * Ouvre la modal avec un message personnalisé.
         * @param {string} texteMessage Texte à afficher (optionnel)
         */
        function ouvrirModal(texteMessage) {
            if (texteMessage) {
                message.textContent = texteMessage;
            }
            elementFocusPrecedent = document.activeElement;
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            // Focus sur le premier bouton de la modal (accessibilité)
            btnClose.focus();
        }

        /**
         * Ferme la modal.
         */
        function fermerModal() {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            // Restaurer le focus sur l'élément qui avait le focus avant
            if (elementFocusPrecedent) {
                elementFocusPrecedent.focus();
            }
        }

        // Fermer la modal en cliquant sur la croix
        btnClose.addEventListener('click', fermerModal);

        // Fermer la modal en cliquant sur "Annuler"
        btnCancel.addEventListener('click', fermerModal);

        // Fermer la modal en cliquant sur l'overlay (en dehors du contenu)
        overlay.addEventListener('click', fermerModal);

        // Fermer la modal avec la touche Escape
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                fermerModal();
            }
        });

        // Exposer ouvrirModal globalement pour que d'autres scripts puissent l'appeler
        window.ouvrirModalConnexion = ouvrirModal;
    })();
    </script>

    <!-- Footer officiel -->
    <footer class="officiel">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="font-bold text-lg mb-3" style="color: var(--niger-orange);">e-Citoyen Niger</h3>
                    <p class="text-sm text-gray-300">Plateforme nationale de gouvernance citoyenne, développée par l'ANSI.</p>
                </div>
                <div>
                    <h3 class="font-bold text-lg mb-3">Liens utiles</h3>
                    <ul class="text-sm text-gray-300">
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
                © <?= date('Y') ?> ANSI - République du Niger. Tous droits réservés.
            </div>
        </div>
    </footer>

    <!-- Bandeau aux couleurs du Niger (bas) -->
    <div class="bandeau-drapeau">
        <div class="bandeau-orange"></div>
        <div class="bandeau-blanc"></div>
        <div class="bandeau-vert"></div>
    </div>

    <!-- Scripts JS additionnels spécifiques à la vue (injectés par le contrôleur) -->
    <?= $scriptAdditionnel ?? '' ?>

</body>
</html>