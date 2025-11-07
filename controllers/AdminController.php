<?php
namespace controllers;

/**
 * Contrôleur pour le dashboard admin
 */
class AdminController {
    /**
     * Affiche le dashboard admin avec la liste des fruits
     */
    public function index() {
        // Vérifie si l'utilisateur est connecté et admin
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: /login');
            exit;
        }
        
        $fruitsModel = new \models\FruitsModel();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['debut']) && !empty($_POST['fin'])) {
            $fruits = $fruitsModel->getFiltered($_POST['debut'], $_POST['fin']);
        } else {
            $fruits = $fruitsModel->all();
        }
        
        // Statistiques des messages
        $messageModel = new \models\MessageModel();
        $allMessages = $messageModel->getAllMessages();
        $unreadMessages = array_filter($allMessages, function($msg) {
            return !$msg['is_read'];
        });
        
        $stats = [
            'total_fruits' => count($fruits),
            'total_messages' => count($allMessages),
            'unread_messages' => count($unreadMessages),
            'recent_messages' => array_slice($allMessages, 0, 3) // 3 derniers messages
        ];
        
        require_once __DIR__ . '/../views/admin/dashboard.php';
    }
    
    /**
     * Affiche le formulaire d'ajout de fruit
     */
    public function create() {
        // Vérifie admin
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: /login');
            exit;
        }
        
        require_once __DIR__ . '/../views/admin/create.php';
    }
    
    /**
     * Traite l'ajout d'un fruit
     */
    public function store() {
        // Vérifie admin et POST
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /login');
            exit;
        }
        
        $url_image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $maxSize = 1048576; // 1MB
            if ($_FILES['image']['size'] > $maxSize) {
                $_SESSION['error'] = 'L\'image ne doit pas dépasser 1 Mo';
                header('Location: /admin');
                exit;
            }
            $uploadDir = dirname(__DIR__) . '/public/images/fruits/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
            $uploadFile = $uploadDir . $fileName;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
                $url_image = '/public/images/fruits/' . $fileName;
            } else {
                echo 'Erreur lors de l\'upload de l\'image';
                exit;
            }
        }
        
        $data = [
            'nom' => $_POST['nom'] ?? '',
            'description' => $_POST['description'] ?? '',
            'prix' => $_POST['prix'] ?? 0,
            'url_image' => $url_image,
            'created_at' => !empty($_POST['created_at']) ? date('Y-m-d H:i:s', strtotime($_POST['created_at'])) : date('Y-m-d H:i:s')
        ];
        
        $fruitsModel = new \models\FruitsModel();
        if ($fruitsModel->create($data)) {
            header('Location: /admin');
        } else {
            echo 'Erreur lors de l\'ajout';
        }
    }
    
    /**
     * Affiche le formulaire d'édition
     */
    public function edit() {
        // Vérifie admin
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: /login');
            exit;
        }
        
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /admin');
            exit;
        }
        
        $fruitsModel = new \models\FruitsModel();
        $fruit = $fruitsModel->get($id);
        if (!$fruit) {
            echo 'Fruit non trouvé';
            return;
        }
        
        require_once __DIR__ . '/../views/admin/edit.php';
    }
    
    /**
     * Traite la mise à jour
     */
    public function update() {
        // Vérifie admin et POST
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /login');
            exit;
        }
        
        $id = $_POST['id'] ?? null;
        if (!$id) {
            header('Location: /admin');
            exit;
        }
        
        $url_image = $_POST['current_url_image'] ?? '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $maxSize = 1048576; // 1MB
            if ($_FILES['image']['size'] > $maxSize) {
                $_SESSION['error'] = 'L\'image ne doit pas dépasser 1 Mo';
                header('Location: /admin');
                exit;
            }
            $uploadDir = dirname(__DIR__) . '/public/images/fruits/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
            $uploadFile = $uploadDir . $fileName;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
                $url_image = '/public/images/fruits/' . $fileName;
            } else {
                echo 'Erreur lors de l\'upload de l\'image';
                exit;
            }
        }
        
        $data = [
            'nom' => $_POST['nom'] ?? '',
            'description' => $_POST['description'] ?? '',
            'prix' => $_POST['prix'] ?? 0,
            'url_image' => $url_image
        ];
        
        $fruitsModel = new \models\FruitsModel();
        if ($fruitsModel->update($id, $data)) {
            header('Location: /admin');
        } else {
            echo 'Erreur lors de la mise à jour';
        }
    }
    
    /**
     * Supprime un fruit
     */
    public function delete() {
        // Vérifie admin
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: /login');
            exit;
        }
        
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /admin');
            exit;
        }
        
        $fruitsModel = new \models\FruitsModel();
        if ($fruitsModel->delete($id)) {
            header('Location: /admin');
        } else {
            echo 'Erreur lors de la suppression';
        }
    }
}
?>
