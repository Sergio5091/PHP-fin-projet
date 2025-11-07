<?php
namespace models;
require_once __DIR__ . '/Connexion.php';

/**
 * Modèle pour la gestion des fruits
 */
class FruitsModel extends Connexion {
    private $connexion;
    
    public function __construct(){
        // Initialise la connexion à la base de données
        $this->connexion = new Connexion();
    }
    
    /**
     * Récupère tous les fruits
     * @return array Liste des fruits
     */
    public function all(){
        // Requête pour récupérer tous les fruits triés par nom
        $sql = "SELECT * FROM fruits ORDER BY id DESC";
        $stmt = $this->connexion->connect()->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Récupère tous les fruits filtrés par date
     * @param string $start Date de début (format Y-m-d)
     * @param string $end Date de fin (format Y-m-d)
     * @return array Liste des fruits
     */
    public function getFiltered($start, $end) {
        $sql = "SELECT * FROM fruits WHERE created_at BETWEEN :start AND :end ORDER BY id DESC";
        $stmt = $this->connexion->connect()->prepare($sql);
        $stmt->execute([':start' => $start . ' 00:00:00', ':end' => $end . ' 23:59:59']);
        return $stmt->fetchAll();
    }
    
    /**
     * Récupère un fruit par son ID
     * @param int $id ID du fruit
     * @return array|null Données du fruit ou null
     */
    public function get($id) {
        // Requête préparée pour récupérer un fruit par ID
        $sql = 'SELECT * FROM fruits WHERE id = :id';
        $stmt = $this->connexion->connect()->prepare($sql);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        $fruit = $stmt->fetch();
        return $fruit;
    }
    
    /**
     * Crée un nouveau fruit
     * @param array $data Données du fruit (nom, description, prix)
     * @return bool Succès de l'opération
     */
    public function create($data) {
        $sql = "INSERT INTO fruits (nom, description, prix, url_image, created_at) VALUES (:nom, :description, :prix, :url_image, :created_at)";
        $stmt = $this->connexion->connect()->prepare($sql);
        return $stmt->execute([
            ':nom' => $data['nom'],
            ':description' => $data['description'],
            ':prix' => $data['prix'],
            ':url_image' => $data['url_image'],
            ':created_at' => $data['created_at'] ?? date('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * Met à jour un fruit existant
     * @param int $id ID du fruit
     * @param array $data Données à mettre à jour
     * @return bool Succès de l'opération
     */
    public function update($id, $data) {
        $sql = 'UPDATE fruits SET nom = :nom, description = :description, prix = :prix, url_image = :url_image WHERE id = :id';
        $stmt = $this->connexion->connect()->prepare($sql);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        $stmt->bindParam(':nom', $data['nom']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':prix', $data['prix']);
        $stmt->bindParam(':url_image', $data['url_image']);
        return $stmt->execute();
    }
    
    /**
     * Supprime un fruit
     * @param int $id ID du fruit
     * @return bool Succès de l'opération
     */
    public function delete($id) {
        $sql = 'DELETE FROM fruits WHERE id = :id';
        $stmt = $this->connexion->connect()->prepare($sql);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
