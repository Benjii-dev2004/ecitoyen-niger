<?php

namespace App\Controllers;

use App\Core\View;

class AccueilController
{
    public function index(): void
    {
        $view = new View();
        
        $view->render('accueil', [
            'titre' => 'e-Citoyen Niger',
            'message' => 'Bienvenue sur la plateforme nationale de gouvernance citoyenne !',
            'composants' => [
                'Front Controller (index.php)',
                'Router avec matching regex',
                'Autoloader PSR-4',
                'Système de vues (templates)',
                'Connexion BD via PDO Singleton',
            ],
        ]);
    }
}