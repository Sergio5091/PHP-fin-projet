<?php
namespace models;
require_once __DIR__ . '/Connexion.php';

/**
 * Modèle pour la gestion des messages
 */
class MessageModel extends Connexion {
    private $connexion;
    
     public function __construct(){
        // Initialise la connexion à la base de données
        $this->connexion = new Connexion();
    }
    
    public function createMessage($userId, $message) {
        $query = "INSERT INTO messages (user_id, message) VALUES (?, ?)";
        $stmt = $this->connexion->connect()->prepare($query);
        return $stmt->execute([$userId, $message]);
    }
    
    public function getAllMessages() {
        $query = "SELECT m.*, u.username, u.email 
                 FROM messages m 
                 LEFT JOIN users u ON m.user_id = u.id 
                 ORDER BY m.created_at DESC";
        $stmt = $this->connexion->connect()->query($query);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    public function markAsRead($messageId) {
        $query = "UPDATE messages SET is_read = TRUE WHERE id = ?";
        $stmt = $this->connexion->connect()->prepare($query);
        return $stmt->execute([$messageId]);
    }
    
    /**
     * Ajouter une réponse à un message
     * @param int $messageId ID du message
     * @param int $adminId ID de l'admin qui répond
     * @param string $reply Contenu de la réponse
     * @return bool Succès de l'opération
     */
    public function addReply($messageId, $adminId, $reply) {
        $query = "INSERT INTO message_replies (message_id, admin_id, reply) VALUES (?, ?, ?)";
        $stmt = $this->connexion->connect()->prepare($query);
        return $stmt->execute([$messageId, $adminId, $reply]);
    }
    
    /**
     * Récupérer toutes les réponses d'un message
     * @param int $messageId ID du message
     * @return array Liste des réponses avec les infos admin
     */
    public function getMessageReplies($messageId) {
        $query = "SELECT r.*, u.username as admin_username, u.email as admin_email
                 FROM message_replies r
                 LEFT JOIN users u ON r.admin_id = u.id
                 WHERE r.message_id = ?
                 ORDER BY r.created_at ASC";
        $stmt = $this->connexion->connect()->prepare($query);
        $stmt->execute([$messageId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Récupérer un message avec ses réponses
     * @param int $messageId ID du message
     * @return array Message avec ses réponses
     */
    public function getMessageWithReplies($messageId) {
        $query = "SELECT m.*, u.username, u.email 
                 FROM messages m 
                 LEFT JOIN users u ON m.user_id = u.id 
                 WHERE m.id = ?";
        $stmt = $this->connexion->connect()->prepare($query);
        $stmt->execute([$messageId]);
        $message = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if ($message) {
            $message['replies'] = $this->getMessageReplies($messageId);
        }
        
        return $message;
    }
}
?>