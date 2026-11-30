<?php

namespace App\Core;

class Bootstrap
{
    public function __construct()
    {
        // Tangkap URL dari parameter ?page= atau dari REQUEST_URI
        $url = $_GET['page'] ?? $this->getRequestUri();

        if (!empty($url)) {
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = trim($url, '/');
            $segments = explode('/', $url);

            // Ambil nama controller
            $pageName = ucfirst(strtolower(array_shift($segments)));
            $controllerClass = "App\\Controllers\\" . $pageName;
            $controllerFile = ROOT . "app/controllers/" . $pageName . ".php";

            if (file_exists($controllerFile)) {
                $controller = new $controllerClass();

                // Ambil nama method/action
                $action = !empty($segments) ? array_shift($segments) : 'index';

                if (method_exists($controller, $action)) {
                    $params = array_values($segments);
                    call_user_func_array([$controller, $action], $params);
                } else {
                    $error = new Error();
                    $error->fileNotFound();
                }
            } else {
                $error = new Error();
                $error->fileNotFound();
            }
        } else {
            // Default Controller jika URL kosong (Root)
            if (empty($_SESSION['user_id'])) {
                $controller = new \App\Controllers\Auth();
                $controller->index();
            } else {
                $controller = new \App\Controllers\Dashboard();
                $controller->index();
            }
        }
    }

    private function getRequestUri()
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
        $script = dirname($_SERVER['SCRIPT_NAME'] ?? '');
        
        if ($script !== '/' && strpos($uri, $script) === 0) {
            $uri = substr($uri, strlen($script));
        }
        
        return trim($uri, '/');
    }
}
