<?php

namespace App\Controllers;

class AccueilController extends BaseController
{
    public function index(): void
    {
        $this->render('accueil', [
            'titre' => 'e-Citoyen Niger',
            'message' => 'Bienvenue sur la plateforme nationale de gouvernance citoyenne !',
            'composants' => [
                'Front Controller (index.php)',
                'Router avec matching regex',
                'Autoloader PSR-4',
                'Système de vues (templates)',
                'BaseController + BaseModel (héritage)',
            ],
        ]);
    }
}