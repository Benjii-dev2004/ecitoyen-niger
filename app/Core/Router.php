<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $uri, array $action): void
    {
        $this->addRoute('GET', $uri, $action);
    }

    public function post(string $uri, array $action): void
    {
        $this->addRoute('POST', $uri, $action);
    }

    private function addRoute(string $method, string $uri, array $action): void
    {
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'action' => $action,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        // Nettoie l'URI : supprime query string et slash final
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = rtrim($uri, '/') ?: '/';

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $pattern = $this->convertUriToPattern($route['uri']);

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // enlève le match complet, garde les paramètres

                [$controllerClass, $methodName] = $route['action'];
                $controller = new $controllerClass();

                call_user_func_array([$controller, $methodName], $matches);
                return;
            }
        }

        // Aucune route trouvée
        $this->notFound();
    }

    private function convertUriToPattern(string $uri): string
    {
        // Transforme /services/{id} en regex /services/([^/]+)
        $pattern = preg_replace('/\{[^}]+\}/', '([^/]+)', $uri);
        return '#^' . $pattern . '$#';
    }

   private function notFound(): void
{
    http_response_code(404);

    try {
        // Tentative d'affichage de la belle vue stylée (avec layout)
        $view = new View();
        $view->render('erreurs/404', [
            'titre'   => 'Page non trouvée',
            'message' => "La page que vous cherchez n'existe pas ou a été déplacée.",
        ]);
    } catch (\Throwable $e) {
        // Fallback minimal si la vue ou le layout est cassé
        // Ne PAS appeler $view->render() ici sous peine de boucle infinie
        echo "<h1>404 - Page non trouvée</h1>";
        echo "<p>L'URL demandée n'existe pas sur ce serveur.</p>";
    }
}
}