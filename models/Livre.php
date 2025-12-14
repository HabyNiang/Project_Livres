<?php
class Livre {
    private $conn;
    private $table = "livres";

    public $id;
    public $titre;
    public $auteur;
    public $annee;
    public $categorie;
    public $exemplaires;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                 (titre, auteur, annee, categorie, exemplaires) 
                 VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssisi", 
            $this->titre, 
            $this->auteur, 
            $this->annee, 
            $this->categorie, 
            $this->exemplaires
        );

        return $stmt->execute();
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY titre";
        $result = $this->conn->query($query);
        return $result;
    }

    public function search($keyword) {
        $query = "SELECT * FROM " . $this->table . " 
                 WHERE titre LIKE ? OR auteur LIKE ? 
                 ORDER BY titre";
        
        $stmt = $this->conn->prepare($query);
        $keyword = "%" . $keyword . "%";
        $stmt->bind_param("ss", $keyword, $keyword);
        $stmt->execute();
        
        return $stmt->get_result();
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $this->id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function update() {
        $query = "UPDATE " . $this->table . " 
                 SET titre = ?, auteur = ?, annee = ?, 
                     categorie = ?, exemplaires = ? 
                 WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssisii", 
            $this->titre, 
            $this->auteur, 
            $this->annee, 
            $this->categorie, 
            $this->exemplaires,
            $this->id
        );

        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $this->id);
        
        return $stmt->execute();
    }

    // Méthodes pour les statistiques (page d'accueil)
    public function getStats() {
        $stats = [];
        
        // Total livres
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $result = $this->conn->query($query);
        $stats['total_livres'] = $result->fetch_assoc()['total'];
        
        // Total auteurs uniques
        $query = "SELECT COUNT(DISTINCT auteur) as total FROM " . $this->table;
        $result = $this->conn->query($query);
        $stats['total_auteurs'] = $result->fetch_assoc()['total'];
        
        // Total exemplaires
        $query = "SELECT SUM(exemplaires) as total FROM " . $this->table;
        $result = $this->conn->query($query);
        $stats['total_exemplaires'] = $result->fetch_assoc()['total'] ?? 0;
        
        // Total catégories uniques
        $query = "SELECT COUNT(DISTINCT categorie) as total FROM " . $this->table;
        $result = $this->conn->query($query);
        $stats['total_categories'] = $result->fetch_assoc()['total'];
        
        return $stats;
    }

    public function getDerniersLivres($limit = 5) {
        $query = "SELECT * FROM " . $this->table . " 
                  ORDER BY created_at DESC 
                  LIMIT ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        
        return $stmt->get_result();
    }

    public function getStatsCategories() {
        $query = "SELECT categorie, COUNT(*) as nombre 
                  FROM " . $this->table . " 
                  GROUP BY categorie 
                  ORDER BY nombre DESC";
        
        $result = $this->conn->query($query);
        $categories = [];
        
        // Couleurs pour les catégories
        $couleurs = ['#667eea', '#764ba2', '#f093fb', '#f5576c', '#4facfe', '#00f2fe'];
        $i = 0;
        
        while ($row = $result->fetch_assoc()) {
            $categories[] = [
                'categorie' => $row['categorie'],
                'nombre' => $row['nombre'],
                'couleur' => $couleurs[$i % count($couleurs)]
            ];
            $i++;
        }
        
        return $categories;
    }
}
?>