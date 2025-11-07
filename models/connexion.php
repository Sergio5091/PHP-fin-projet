<?php
namespace models;

/**
 * Classe pour gérer la connexion à la base de données
 */
class Connexion {
   
    private $dbhost; // Hôte de la base de données
    private $dbname; // Nom de la base de données
    private $username; // Nom d'utilisateur
    private $dbpass; // Mot de passe
    
    public function __construct(){
        // Récupère les variables d'environnement pour la config DB
        $this->dbhost = $_ENV['DB_HOST'];
        $this->dbname = $_ENV['DB_NAME'];
        $this->username = $_ENV['DB_USER'];
        $this->dbpass = $_ENV['DB_PASS'];
    }
    
    /**
     * Établit et retourne la connexion PDO
     * @return PDO|null Objet de connexion ou null en cas d'erreur
     */
    public function connect(){
        try {
            // DSN pour MySQL avec charset UTF8MB4
            $dsn = "mysql:host=$this->dbhost;dbname=$this->dbname;charset=utf8mb4"; 
            // Crée l'objet PDO
            $conn = new \PDO($dsn, $this->username, $this->dbpass);
            // Configure pour lever les exceptions en cas d'erreur
            $conn->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            // Message de succès (à supprimer en production)
            // echo "Connected successfully";
            return $conn;
        } catch (\PDOException $e) {
            // Affiche l'erreur en cas d'échec
            echo "Connection failed: " . $e->getMessage();
            return null;
        }
    }
}
?>