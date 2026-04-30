<?php

namespace App\Controllers;

class AccueilController
{
    public function index(): void
    {
        echo "<h1>🎉 e-Citoyen Niger</h1>";
        echo "<p>Bienvenue ! Le système fonctionne.</p>";
        echo "<p><strong>Front Controller + Router + Autoloader = OK</strong></p>";
    }
}