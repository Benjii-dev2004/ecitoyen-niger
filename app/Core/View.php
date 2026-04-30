<?php

namespace App\Core;

class View
{
    private string $viewsPath;

    public function __construct()
    {
        // Chemin absolu vers le dossier views/
        $this->viewsPath = __DIR__ . '/../../views/';
    }

    public function render(string $view, array $data = []): void
    {
        // Construit le chemin complet du fichier de vue
        $file = $this->viewsPath . $view . '.php';

        // Vérifie que la vue existe
        if (!file_exists($file)) {
            throw new \Exception("Vue introuvable : $file");
        }

        // Transforme le tableau $data en variables individuelles
        // Exemple : ['nom' => 'Ousmane'] devient $nom = 'Ousmane'
        extract($data);

        // Inclut le fichier de vue (qui peut maintenant utiliser les variables)
        require $file;
    }
}