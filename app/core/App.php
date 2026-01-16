<?php
declare(strict_types=1);

class App
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function run(): void
    {
        $url = $_GET['url'] ?? '/dashboard/index/';
        $parts = array_values(array_filter(explode('/', $url)));

        $controllerName = ucfirst($parts[0] ?? 'dashboard') . 'Controller';
        $method = $parts[1] ?? 'index';

        $controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';
        if (!file_exists($controllerFile)) {
            http_response_code(404);
            echo "404 Controller introuvable";
            return;
        }

        require $controllerFile;

        $controller = new $controllerName($this->config);

        if (!method_exists($controller, $method)) {
            http_response_code(404);
            echo "404 Méthode introuvable";
            return;
        }

        $controller->$method();
    }
}
