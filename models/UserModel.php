<?php
namespace models;
require_once __DIR__ . '/Connexion.php';

/**
 * Modèle pour la gestion des utilisateurs
 */
class UserModel extends Connexion {
    private $connexion;
    
    public function __construct(){
        $this->connexion = new Connexion();
    }
    
    /**
     * Vérifie les identifiants de connexion (mot de passe en clair pour l'instant)
     * @param string $email Email de l'utilisateur
     * @param string $password Mot de passe en clair
     * @return array|null Données utilisateur si valide, null sinon
     */
    public function login($email, $password) {
        $sql = 'SELECT id, email, role, password FROM users WHERE email = :email';
        $stmt = $this->connexion->connect()->prepare($sql);
        $stmt->bindParam(':email', $email, \PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch();
        
        if ($user && $password === $user['password']) {
            // Supprime le mot de passe du tableau
            unset($user['password']);
            return $user;
        }
        return null;
    }
}
?>
