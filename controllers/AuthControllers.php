<?php
namespace controllers;

/**
 * Contrôleur pour l'authentification
 */
class AuthControllers {
    /**
     * Affiche la page de connexion
     */
    public function index() {
        // Initialise l'erreur pour la vue de connexion
        $error = ''; // Pas d'erreur initiale
        // Charge la vue de connexion
        require_once __DIR__ . '/../views/pages/login.php';
    }

    /**
     * Traite le formulaire de connexion
     */
    public function process() {
        // Récupère les données POST
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        // Validation basique
        if (empty($email) || empty($password)) {
            $error = 'Veuillez remplir tous les champs.';
            require_once __DIR__ . '/../views/pages/login.php';
            return;
        }
        
        // Instancie le modèle utilisateur
        $userModel = new \models\UserModel();
        $user = $userModel->login($email, $password);
        
        if ($user) {
            
            // Connexion réussie, stocke en session
            $_SESSION['user'] = $user;
            // Redirige selon le rôle
            if ($user['role'] === 'admin') {
                header('Location: /admin');
            } else {
                header('Location: /fruits');
            }
            exit;
            
        } else {
            // Échec de connexion
            $error = 'Email ou mot de passe incorrect.';
            require_once __DIR__ . '/../views/pages/login.php';
        }
    }
}
?>