<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titre ?? 'e-Citoyen Niger' ?> | e-Citoyen Niger</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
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
        <div class="container mx-auto px-4 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-600 uppercase tracking-wide">République du Niger</p>
                <p class="text-xs text-gray-600 italic">Fraternité — Travail — Progrès</p>
                <h1 class="text-2xl font-bold mt-1" style="color: var(--niger-orange);">e-Citoyen Niger</h1>
            </div>
            <div class="text-right text-sm">
                <p class="font-semibold">ANSI</p>
                <p class="text-gray-600">Agence Nationale pour la</p>
                <p class="text-gray-600">Société de l'Information</p>
            </div>
        </div>
    </header>

    <!-- Navigation principale -->
    <nav class="principal">
    <div class="container mx-auto px-4 flex justify-between items-center">
        <div>
            <a href="/ecitoyen-niger/public/">Accueil</a>
            <a href="/ecitoyen-niger/public/services">Services</a>
            <a href="/ecitoyen-niger/public/doleances">Doléances</a>
            <a href="/ecitoyen-niger/public/projets">Projets</a>
            <a href="/ecitoyen-niger/public/carte">Carte</a>
            <a href="/ecitoyen-niger/public/statistiques">Statistiques</a>
        </div>
        <div class="text-sm">
            <?php if (isset($_SESSION['id_user'])): ?>
                <span class="mr-3">👤 <?= htmlspecialchars($_SESSION['prenom']) ?> <?= htmlspecialchars($_SESSION['nom']) ?></span>
                <span class="text-xs text-gray-400 mr-3">(<?= htmlspecialchars($_SESSION['role']) ?>)</span>
                <form method="POST" action="/ecitoyen-niger/public/logout" class="inline">
                    <button type="submit" class="text-orange-400 hover:underline">🚪 Déconnexion</button>
                </form>
            <?php else: ?>
                <a href="/ecitoyen-niger/public/login" class="text-orange-400 hover:underline">🔐 Connexion</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

    <!-- Contenu principal injecté ici -->
    <main class="container mx-auto px-4 py-8">
        <?= $contenu ?>
    </main>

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
</body>
</html>