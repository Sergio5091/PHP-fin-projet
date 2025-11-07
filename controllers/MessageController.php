<?php
namespace controllers;

require_once __DIR__ . '/../models/MessageModel.php';
use models\MessageModel;

class MessageController {
    private $messageModel;

    public function __construct() {
        $this->messageModel = new MessageModel();
    }

    /**
     * Envoie un nouveau message
     */
    public function sendMessage() {
        header('Content-Type: application/json');

        // Vérifier si la requête est de type POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
            return;
        }

        // Récupérer les données du formulaire
        $data = json_decode(file_get_contents('php://input'), true);
        $message = trim($data['message'] ?? '');
        $userId = $_SESSION['user_id'] ?? null; // Si l'utilisateur est connecté

        // Validation
        if (empty($message)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Le message ne peut pas être vide']);
            return;
        }

        if (strlen($message) > 1000) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Le message ne peut pas dépasser 1000 caractères']);
            return;
        }

        // Enregistrer le message
        $result = $this->messageModel->createMessage($userId, $message);

        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Message envoyé avec succès']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'envoi du message']);
        }
    }

    /**
     * Affiche la page d'administration des messages (pour l'admin)
     */
    public function adminMessages() {
        // Vérifier si l'utilisateur est admin
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            header('Location: /login');
            exit;
        }

        $messages = $this->messageModel->getAllMessages();

        // Afficher la vue d'administration des messages
        require_once __DIR__ . '/../views/admin/messages.php';
    }

    /**
     * Marque un message comme lu (via AJAX)
     */
    public function markAsRead() {
        header('Content-Type: application/json');

        // Vérifier si l'utilisateur est admin
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
            return;
        }

        // Vérifier si la requête est de type POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
            return;
        }

        // Récupérer l'ID du message depuis le body JSON
        $data = json_decode(file_get_contents('php://input'), true);
        $messageId = $data['id'] ?? null;

        if (!$messageId || !is_numeric($messageId)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID de message invalide']);
            return;
        }

        // Marquer le message comme lu
        $result = $this->messageModel->markAsRead($messageId);

        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Message marqué comme lu']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour du message']);
        }
    }
    
    /**
     * Envoyer une réponse à un message
     */
    public function sendReply() {
        header('Content-Type: application/json');
        
        // Vérifier que c'est un admin
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
            return;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        $messageId = $data['message_id'] ?? null;
        $reply = trim($data['reply'] ?? '');
        $adminId = $_SESSION['user_id'];
        
        if (!$messageId || empty($reply)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Données manquantes']);
            return;
        }
        
        if (strlen($reply) > 2000) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'La réponse ne peut pas dépasser 2000 caractères']);
            return;
        }
        
        $result = $this->messageModel->addReply($messageId, $adminId, $reply);
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Réponse envoyée avec succès']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'envoi de la réponse']);
        }
    }
    
    /**
     * Afficher les détails d'un message avec ses réponses
     */
    public function viewMessage() {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            header('Location: /login');
            exit;
        }
        
        $messageId = $_GET['id'] ?? null;
        if (!$messageId) {
            header('Location: /admin/messages');
            exit;
        }
        
        $message = $this->messageModel->getMessageWithReplies($messageId);
        if (!$message) {
            header('Location: /admin/messages');
            exit;
        }
        
        // Marquer automatiquement comme lu si pas déjà fait
        if (!$message['is_read']) {
            $this->messageModel->markAsRead($messageId);
        }
        
        // Afficher la vue détaillée du message
        require_once __DIR__ . '/../views/admin/message_detail.php';
    }
}
?>