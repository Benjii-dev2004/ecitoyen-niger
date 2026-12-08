<?php

namespace App\Controllers;

class AccueilController extends BaseController
{
    public function index(): void
    {
        $this->render('accueil', [
            'titre' => 'Accueil',
        ]);
    }
}