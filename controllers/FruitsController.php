<?php
namespace controllers;

/**
 * Contrôleur pour la gestion des fruits
 */
class FruitsController {
    /**
     * Affiche la liste des fruits
     */
    public function index() {
        // Vérifie si l'utilisateur est connecté
        if (!isset($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }
        
        // Instancie le modèle des fruits
        $fruitsModel = new \models\FruitsModel();
        // Récupère tous les fruits
        $fruits = $fruitsModel->all();
        // Charge la vue de la liste des fruits
        require_once __DIR__ . '/../views/pages/fruits.php';
    }

    /**
     * ajout 
     * Affiche les détails d'un fruit spécifique
     */
    public function show() {
        // Vérifie si l'utilisateur est connecté
        if (!isset($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }
        
        // Récupère l'ID du fruit depuis GET
        $id = $_GET['id'] ?? null;
        if (!$id) {
            // Redirige vers la liste si pas d'ID
            header('Location: /fruits');
            exit;
        }
        // Instancie le modèle
        $fruitsModel = new \models\FruitsModel();
        // Récupère le fruit par ID
        $fruit = $fruitsModel->get($id);
        if (!$fruit) {
            // Affiche un message si fruit non trouvé
            echo 'Fruit not found';
            return;
        }
        // Charge la vue des détails
        require_once __DIR__ . '/../views/pages/fruit_details.php';
    }
}
?>
