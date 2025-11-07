<?php
namespace core;

class Router {
    public function dispatch($method, $path) {
        switch ($path) {
            case '/':
                // Page d'accueil
                echo '<h1>Bienvenue sur La Boutique de Fruits Magiques</h1>';
                break;
            case '/login':
                $controller = new \controllers\AuthControllers();
                $controller->index();
                break;
            case '/login_process':
                if ($method === 'POST') {
                    $controller = new \controllers\AuthControllers();
                    $controller->process();
                } else {
                    header('Location: /login');
                }
                break;
            case '/logout':
                // Déconnexion
                session_destroy();
                header('Location: /login');
                break;
            case '/fruits':
                $controller = new \controllers\FruitsController();
                $controller->index();
                break;
            case '/fruit_details':
                $controller = new \controllers\FruitsController();
                $controller->show();
                break;
            case '/admin':
                $controller = new \controllers\AdminController();
                $controller->index();
                break;
            case '/admin/create':
                if ($method === 'GET') {
                    $controller = new \controllers\AdminController();
                    $controller->create();
                } elseif ($method === 'POST') {
                    $controller = new \controllers\AdminController();
                    $controller->store();
                }
                break;
            case '/admin/edit':
                if ($method === 'GET') {
                    $controller = new \controllers\AdminController();
                    $controller->edit();
                } elseif ($method === 'POST') {
                    $controller = new \controllers\AdminController();
                    $controller->update();
                }
                break;
            case '/admin/delete':
                if ($method === 'GET') {
                    $controller = new \controllers\AdminController();
                    $controller->delete();
                }
                break;
            default:
                // Page 404
                echo '<h1>Page non trouvée</h1>';
                break;
        }
    }

    // Ancienne méthode pour compatibilité
    public function route() {
        $this->dispatch($_SERVER['REQUEST_METHOD'], parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH));
    }
}
?>