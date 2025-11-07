<?php
namespace routes;

class Router {
    public function dispatch($method, $path) {
        // Récupère la page demandée via GET, défaut 'login'
        $page = $_GET['page'] ?? 'login';

        // Route vers le contrôleur approprié selon la page
        switch ($page) {
            case 'login':
                // Affiche la page de connexion
                $controller = new \controllers\AuthControllers();
                $controller->index();
                break;
            case 'login_process':
                if ($method === 'POST') {
                    // Traite le formulaire de connexion
                    $controller = new \controllers\AuthControllers();
                    $controller->process();
                } else {
                    // Redirige si méthode non POST
                    header('Location: /login');
                }
                break;
            case 'fruits':
                // Affiche la liste des fruits
                $controller = new \controllers\FruitsController();
                $controller->index();
                break;
            case 'fruit_details':
                // Affiche les détails d'un fruit
                $controller = new \controllers\FruitsController();
                $controller->show();
                break;
            case 'logout':
                // Déconnexion : détruit la session et redirige
                session_destroy();
                header('Location: /login');
                exit;
                break;
            case 'message/send':
                if ($method === 'POST') {
                    // Envoi d'un message
                    $controller = new \controllers\MessageController();
                    $controller->sendMessage();
                } else {
                    // Redirige si méthode non POST
                    header('Location: /login');
                }
                break;
            case 'admin/messages':
                // Affiche la page d'administration des messages
                $controller = new \controllers\MessageController();
                $controller->adminMessages();
                break;
            case 'admin/messages/read':
                if ($method === 'POST') {
                    // Marquer un message comme lu
                    $controller = new \controllers\MessageController();
                    $controller->markAsRead();
                } else {
                    // Redirige si méthode non POST
                    header('Location: /admin');
                }
                break;
            case 'admin/message/view':
                // Afficher les détails d'un message
                $controller = new \controllers\MessageController();
                $controller->viewMessage();
                break;
            case 'admin/message/reply':
                if ($method === 'POST') {
                    // Envoyer une réponse
                    $controller = new \controllers\MessageController();
                    $controller->sendReply();
                } else {
                    // Redirige si méthode non POST
                    header('Location: /admin/messages');
                }
                break;
            default:
                // Page par défaut avec message de bienvenue
                echo '<h1>Bienvenue sur La Boutique de Fruits Magiques</h1>';
                break;
        }
    }
}
?>