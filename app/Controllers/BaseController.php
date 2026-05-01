<?php

namespace App\Controllers;

use App\Core\View;

abstract class BaseController
{
    protected View $view;

    public function __construct()
    {
        $this->view = new View();
    }

    /**
     * Affiche une vue avec des données.
     */
    protected function render(string $vue, array $donnees = []): void
    {
        $this->view->render($vue, $donnees);
    }

    /**
     * Redirige vers une autre URL et arrête le script.
     */
    protected function redirect(string $url): void
    {
        $basePath = '/ecitoyen-niger/public';
        header("Location: {$basePath}{$url}");
        exit;
    }

    /**
     * Récupère une donnée envoyée en POST (avec valeur par défaut).
     */
    protected function post(string $cle, mixed $defaut = null): mixed
    {
        return $_POST[$cle] ?? $defaut;
    }

    /**
     * Récupère une donnée envoyée en GET (avec valeur par défaut).
     */
    protected function get(string $cle, mixed $defaut = null): mixed
    {
        return $_GET[$cle] ?? $defaut;
    }
}