<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header("Location: login.php");
    exit();
}

require_once 'config/Database.php';
require_once 'models/Livre.php';

// Connexion à la base de données
$database = new Database();
$db = $database->getConnection();

// Créer l'objet Livre
$livre = new Livre($db);

// Récupérer les statistiques
$stats = $livre->getStats();

// Récupérer les derniers livres
$resultDerniers = $livre->getDerniersLivres(5);
$derniersLivres = [];
while ($row = $resultDerniers->fetch_assoc()) {
    $derniersLivres[] = $row;
}

// Récupérer les statistiques par catégorie
$categories = $livre->getStatsCategories();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Gestion de Bibliothèque</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- ApexCharts -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --accent-color: #7209b7;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --success-color: #4cc9f0;
            --warning-color: #f72585;
            --info-color: #4895ef;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            color: var(--dark-color);
        }
        
        /* Navigation */
        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .nav-link {
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            margin: 0 5px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover, .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
            color: white;
            padding: 5rem 0;
            margin-bottom: 3rem;
            border-radius: 0 0 30px 30px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none"><path d="M0,0V100H1000V0C800,50,500,100,200,50S0,0,0,0Z" fill="%23ffffff10"/></svg>');
            background-size: cover;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 2rem;
        }
        
        /* Stats Cards */
        .stats-container {
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }
        
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            height: 100%;
            border: none;
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }
        
        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            font-size: 2rem;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 1rem;
            font-weight: 500;
        }
        
        /* Quick Actions */
        .quick-actions {
            margin: 4rem 0;
        }
        
        .section-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 2rem;
            color: var(--dark-color);
            position: relative;
            padding-bottom: 15px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--primary-color);
            border-radius: 2px;
        }
        
        .action-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            height: 100%;
            display: block;
            text-decoration: none;
            color: inherit;
            border: 2px solid transparent;
        }
        
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
            border-color: var(--primary-color);
            text-decoration: none;
            color: inherit;
        }
        
        .action-icon {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.5rem;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
        }
        
        /* Recent Books */
        .recent-books {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 3rem;
        }
        
        .book-card {
            background: var(--light-color);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border-left: 5px solid var(--primary-color);
            transition: all 0.3s ease;
        }
        
        .book-card:hover {
            transform: translateX(10px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .book-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark-color);
        }
        
        .book-author {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        
        .book-meta {
            display: flex;
            gap: 1rem;
            font-size: 0.8rem;
        }
        
        .badge-custom {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-weight: 500;
        }
        
        /* Categories Chart */
        .chart-container {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }
        
        /* Footer */
        .footer {
            background: var(--dark-color);
            color: white;
            padding: 2rem 0;
            margin-top: 4rem;
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-section {
                padding: 3rem 0;
            }
            
            .stats-container {
                margin-top: -30px;
            }
            
            .stat-card {
                margin-bottom: 1.5rem;
            }
            
            .section-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-book-open"></i>
                <span>Bibliothèque Pro</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="fas fa-home me-1"></i>Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="livres.php?action=list">
                            <i class="fas fa-book me-1"></i>Livres
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="livres.php?action=create">
                            <i class="fas fa-plus-circle me-1"></i>Ajouter
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="livres.php?action=search">
                            <i class="fas fa-search me-1"></i>Rechercher
                        </a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link">
                            <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['username']); ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt me-1"></i>Déconnexion
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="hero-content">
                        <h1 class="hero-title">Bienvenue dans votre Bibliothèque</h1>
                        <p class="hero-subtitle">
                            Gérez votre collection de livres professionnellement. 
                            Ajoutez, modifiez, recherchez et organisez vos livres en toute simplicité.
                        </p>
                        <a href="livres.php?action=create" class="btn btn-light btn-lg">
                            <i class="fas fa-plus-circle me-2"></i>Ajouter un livre
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <i class="fas fa-book-reader fa-10x opacity-25"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Cards -->
    <div class="container stats-container">
        <div class="row g-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <i class="fas fa-book text-white"></i>
                    </div>
                    <h3 class="stat-number"><?php echo $stats['total_livres']; ?></h3>
                    <p class="stat-label">Livres Totaux</p>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <i class="fas fa-user-edit text-white"></i>
                    </div>
                    <h3 class="stat-number"><?php echo $stats['total_auteurs']; ?></h3>
                    <p class="stat-label">Auteurs Uniques</p>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <i class="fas fa-copy text-white"></i>
                    </div>
                    <h3 class="stat-number"><?php echo $stats['total_exemplaires']; ?></h3>
                    <p class="stat-label">Exemplaires</p>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                        <i class="fas fa-tags text-white"></i>
                    </div>
                    <h3 class="stat-number"><?php echo $stats['total_categories']; ?></h3>
                    <p class="stat-label">Catégories</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="container quick-actions">
        <h2 class="section-title">Actions Rapides</h2>
        <div class="row g-4">
            <div class="col-md-3">
                <a href="livres.php?action=create" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-plus"></i>
                    </div>
                    <h4>Ajouter Livre</h4>
                    <p class="text-muted">Ajouter un nouveau livre à la collection</p>
                </a>
            </div>
            
            <div class="col-md-3">
                <a href="livres.php?action=list" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-list"></i>
                    </div>
                    <h4>Voir Tous</h4>
                    <p class="text-muted">Voir tous les livres de la bibliothèque</p>
                </a>
            </div>
            
            <div class="col-md-3">
                <a href="livres.php?action=search" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h4>Rechercher</h4>
                    <p class="text-muted">Rechercher un livre spécifique</p>
                </a>
            </div>
            
            <div class="col-md-3">
                <a href="#" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h4>Statistiques</h4>
                    <p class="text-muted">Voir les statistiques détaillées</p>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Books & Chart -->
    <div class="container">
        <div class="row g-4">
            <!-- Recent Books -->
            <div class="col-lg-8">
                <div class="recent-books">
                    <h2 class="section-title">Derniers Livres Ajoutés</h2>
                    
                    <?php if (!empty($derniersLivres)): ?>
                        <?php foreach ($derniersLivres as $livre): ?>
                        <div class="book-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h3 class="book-title"><?php echo htmlspecialchars($livre['titre']); ?></h3>
                                    <p class="book-author">
                                        <i class="fas fa-user me-1"></i>
                                        <?php echo htmlspecialchars($livre['auteur']); ?>
                                    </p>
                                    <div class="book-meta">
                                        <span class="badge badge-custom" style="background: #e3f2fd; color: #1976d2;">
                                            <i class="fas fa-calendar me-1"></i>
                                            <?php echo $livre['annee']; ?>
                                        </span>
                                        <span class="badge badge-custom" style="background: #f3e5f5; color: #7b1fa2;">
                                            <i class="fas fa-tag me-1"></i>
                                            <?php echo htmlspecialchars($livre['categorie']); ?>
                                        </span>
                                        <span class="badge badge-custom" style="background: <?php echo $livre['exemplaires'] > 0 ? '#e8f5e9' : '#ffebee'; ?>; color: <?php echo $livre['exemplaires'] > 0 ? '#2e7d32' : '#c62828'; ?>;">
                                            <i class="fas fa-copy me-1"></i>
                                            <?php echo $livre['exemplaires']; ?> exemplaire(s)
                                        </span>
                                    </div>
                                </div>
                                <div class="btn-group">
                                    <a href="livres.php?action=edit&id=<?php echo $livre['id']; ?>" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <div class="text-center mt-4">
                            <a href="livres.php?action=list" class="btn btn-primary">
                                <i class="fas fa-eye me-2"></i>Voir tous les livres
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-book fa-4x text-muted mb-3"></i>
                            <h4>Aucun livre trouvé</h4>
                            <p class="text-muted">Commencez par ajouter votre premier livre</p>
                            <a href="livres.php?action=create" class="btn btn-primary mt-2">
                                <i class="fas fa-plus me-2"></i>Ajouter un livre
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Categories Chart -->
            <div class="col-lg-4">
                <div class="chart-container">
                    <h2 class="section-title">Répartition par Catégorie</h2>
                    
                    <?php if (!empty($categories)): ?>
                        <div id="chart" style="height: 300px;"></div>
                        <div class="mt-4">
                            <ul class="list-group list-group-flush">
                                <?php foreach ($categories as $cat): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>
                                        <i class="fas fa-circle me-2" style="color: <?php echo $cat['couleur']; ?>"></i>
                                        <?php echo htmlspecialchars($cat['categorie']); ?>
                                    </span>
                                    <span class="badge bg-primary rounded-pill">
                                        <?php echo $cat['nombre']; ?>
                                    </span>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-tags fa-4x text-muted mb-3"></i>
                            <p class="text-muted">Aucune catégorie disponible</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5><i class="fas fa-book-open me-2"></i>Bibliothèque Pro</h5>
                    <p class="mb-0">Gestion professionnelle de votre collection de livres</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">
                        © <?php echo date('Y'); ?> - Mini Projet POO
                        <span class="mx-2">|</span>
                        Développé avec <i class="fas fa-heart text-danger"></i>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        <?php if (!empty($categories)): ?>
        var categoriesData = <?php echo json_encode($categories); ?>;
        
        var options = {
            series: categoriesData.map(item => item.nombre),
            labels: categoriesData.map(item => item.categorie),
            colors: categoriesData.map(item => item.couleur),
            chart: {
                type: 'donut',
                height: 300
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: 'Total',
                                fontSize: '16px',
                                fontWeight: 'bold',
                                color: '#373d3f'
                            }
                        }
                    }
                }
            },
            dataLabels: {
                enabled: false
            },
            legend: {
                show: false
            },
            tooltip: {
                y: {
                    formatter: function(val) {
                        return val + " livre(s)";
                    }
                }
            }
        };

        var chart = new ApexCharts(document.querySelector("#chart"), options);
        chart.render();
        <?php endif; ?>
    });
    </script>
</body>
</html>