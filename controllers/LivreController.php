<?php
require_once 'models/Livre.php';

class LivreController {
    private $livre;
    
    public function __construct($db) {
        $this->livre = new Livre($db);
    }

    public function handleRequest() {
        $action = $_GET['action'] ?? 'list';
        
        switch ($action) {
            case 'create':
                $this->create();
                break;
            case 'edit':
                $this->edit();
                break;
            case 'update':
                $this->update();
                break;
            case 'delete':
                $this->delete();
                break;
            case 'search':
                $this->search();
                break;
            case 'home':
                $this->home();
                break;
            default:
                $this->list();
                break;
        }
    }

    private function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->livre->titre = $_POST['titre'];
            $this->livre->auteur = $_POST['auteur'];
            $this->livre->annee = $_POST['annee'];
            $this->livre->categorie = $_POST['categorie'];
            $this->livre->exemplaires = $_POST['exemplaires'];
            
            if ($this->livre->create()) {
                header("Location: livres.php?message=Livre ajouté avec succès");
                exit();
            }
        }
        
        include 'views/livre_form.php';
    }

    private function list() {
        $livres = $this->livre->readAll();
        include 'views/livre_liste.php';
    }

    private function search() {
        $keyword = $_GET['keyword'] ?? '';
        $livres = $this->livre->search($keyword);
        include 'views/livre_liste.php';
    }

    private function edit() {
        $this->livre->id = $_GET['id'];
        $livre = $this->livre->readOne();
        include 'views/livre_form.php';
    }

    private function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->livre->id = $_POST['id'];
            $this->livre->titre = $_POST['titre'];
            $this->livre->auteur = $_POST['auteur'];
            $this->livre->annee = $_POST['annee'];
            $this->livre->categorie = $_POST['categorie'];
            $this->livre->exemplaires = $_POST['exemplaires'];
            
            if ($this->livre->update()) {
                header("Location: livres.php?message=Livre modifié avec succès");
                exit();
            }
        }
    }

    private function delete() {
        $this->livre->id = $_GET['id'];
        
        if ($this->livre->delete()) {
            header("Location: livres.php?message=Livre supprimé avec succès");
            exit();
        }
    }

    private function home() {
        // Récupérer les statistiques
        $stats = $this->livre->getStats();
        
        // Récupérer les derniers livres
        $result = $this->livre->getDerniersLivres();
        $derniersLivres = [];
        while ($row = $result->fetch_assoc()) {
            $derniersLivres[] = $row;
        }
        
        // Récupérer les statistiques par catégorie
        $statsCategories = $this->livre->getStatsCategories();
        
        // Variables à passer à la vue
        $viewData = [
            'totalLivres' => $stats['total_livres'],
            'totalAuteurs' => $stats['total_auteurs'],
            'totalExemplaires' => $stats['total_exemplaires'],
            'totalCategories' => $stats['total_categories'],
            'derniersLivres' => $derniersLivres,
            'statsCategories' => $statsCategories
        ];
        
        // Extraire les variables pour la vue
        extract($viewData);
        
        // Inclure la vue
        include 'views/home.php';
    }
}
?>