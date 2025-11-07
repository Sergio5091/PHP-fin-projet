<?php
namespace models;
require_once __DIR__ . '/Connexion.php';

class ProjectModel extends Connexion {
    private $connexion;
    public function __construct(){
        $this->connexion = new Connexion();
    }
    public function all(){
        $sql = 'SELECT * FROM projects ORDER BY created_at';
        $stmt = $this->connexion->connect()->query($sql);
        $projects = $stmt->fetchAll();
        return $projects;

       
    }
    public function get($id) {
    $sql = 'SELECT * FROM projects WHERE id = :id';
    $stmt = $this->connexion->connect()->prepare($sql);
    $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
    $stmt->execute();
    $project = $stmt->fetch();

    return $project;
}


    }
?>