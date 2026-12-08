<?php

namespace App\Core;

class View
{
    private string $viewsPath;

    public function __construct()
    {
        $this->viewsPath = __DIR__ . '/../../views/';
    }

    /**
     * Affiche une vue dans un layout.
     */
    public function render(string $vue, array $donnees = [], string $layout = 'layouts/base'): void
{
    $fichierVue = $this->viewsPath . $vue . '.php';

    if (!file_exists($fichierVue)) {
        throw new \Exception("Vue introuvable : $fichierVue");
    }

    // Variable globale disponible dans toutes les vues et le layout
    $base = '/ecitoyen-niger/public';

    // Transforme le tableau $donnees en variables
    extract($donnees);

    // Capture le contenu de la vue dans une variable au lieu de l'afficher
    ob_start();
    require $fichierVue;
    $contenu = ob_get_clean();

    // Charge le layout (qui utilisera $contenu, $base et les autres variables)
    $fichierLayout = $this->viewsPath . $layout . '.php';
    if (!file_exists($fichierLayout)) {
        throw new \Exception("Layout introuvable : $fichierLayout");
    }

    require $fichierLayout;
}
}