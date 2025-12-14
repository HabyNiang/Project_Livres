<?php require_once 'views/header.php'; ?>

<div class="row">
    <div class="col-md-12">
        <!-- En-tête bienvenue -->
        <div class="jumbotron bg-primary text-white rounded p-5 mb-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4">
                        <i class="fas fa-book-open me-2"></i>Bienvenue dans votre Bibliothèque
                    </h1>
                    <p class="lead">Gérez votre collection de livres facilement et efficacement.</p>
                    <hr class="my-4 bg-white">
                    <p>Ajoutez, modifiez, recherchez et gérez vos livres en toute simplicité.</p>
                    <a class="btn btn-light btn-lg mt-3" href="index.php?action=create">
                        <i class="fas fa-plus-circle me-2"></i>Ajouter un nouveau livre
                    </a>
                </div>
                <div class="col-md-4 text-center">
                    <i class="fas fa-book fa-10x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cartes de statistiques -->
<div class="row mb-5">
    <div class="col-md-3">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Livres Totaux</h6>
                        <h2 class="card-title"><?php echo $totalLivres; ?></h2>
                    </div>
                    <i class="fas fa-book fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Auteurs Uniques</h6>
                        <h2 class="card-title"><?php echo $totalAuteurs; ?></h2>
                    </div>
                    <i class="fas fa-user-edit fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Exemplaires</h6>
                        <h2 class="card-title"><?php echo $totalExemplaires; ?></h2>
                    </div>
                    <i class="fas fa-copy fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Catégories</h6>
                        <h2 class="card-title"><?php echo $totalCategories; ?></h2>
                    </div>
                    <i class="fas fa-tags fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Actions rapides -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-bolt me-2"></i>Actions Rapides</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="index.php?action=create" class="card action-card h-100 text-center">
                            <div class="card-body">
                                <i class="fas fa-plus-circle fa-3x text-primary mb-3"></i>
                                <h5>Ajouter un livre</h5>
                                <p class="text-muted">Ajoutez un nouveau livre à la collection</p>
                            </div>
                        </a>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <a href="index.php?action=list" class="card action-card h-100 text-center">
                            <div class="card-body">
                                <i class="fas fa-list fa-3x text-success mb-3"></i>
                                <h5>Voir tous les livres</h5>
                                <p class="text-muted">Consultez la liste complète des livres</p>
                            </div>
                        </a>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <a href="index.php?action=search" class="card action-card h-100 text-center">
                            <div class="card-body">
                                <i class="fas fa-search fa-3x text-warning mb-3"></i>
                                <h5>Rechercher</h5>
                                <p class="text-muted">Trouvez un livre spécifique</p>
                            </div>
                        </a>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <div class="card action-card h-100 text-center">
                            <div class="card-body">
                                <i class="fas fa-chart-bar fa-3x text-info mb-3"></i>
                                <h5>Statistiques</h5>
                                <p class="text-muted">Vue d'ensemble de la bibliothèque</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Derniers livres ajoutés -->
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-history me-2"></i>Derniers Livres Ajoutés</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($derniersLivres)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Titre</th>
                                    <th>Auteur</th>
                                    <th>Date</th>
                                    <th>Exemplaires</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($derniersLivres as $livre): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($livre['titre']); ?></strong>
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-tag me-1"></i><?php echo $livre['categorie']; ?>
                                        </small>
                                    </td>
                                    <td><?php echo htmlspecialchars($livre['auteur']); ?></td>
                                    <td>
                                        <small class="text-muted">
                                            <?php echo date('d/m/Y', strtotime($livre['created_at'])); ?>
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo $livre['exemplaires'] > 0 ? 'success' : 'danger'; ?>">
                                            <?php echo $livre['exemplaires']; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <a href="index.php?action=list" class="btn btn-outline-primary">
                            <i class="fas fa-eye me-1"></i>Voir tous les livres
                        </a>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-book fa-3x text-muted mb-3"></i>
                        <p>Aucun livre dans la bibliothèque</p>
                        <a href="index.php?action=create" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Ajouter le premier livre
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-chart-pie me-2"></i>Catégories</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($statsCategories)): ?>
                    <div id="chartCategories"></div>
                    <div class="mt-3">
                        <ul class="list-group list-group-flush">
                            <?php foreach ($statsCategories as $categorie): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>
                                    <i class="fas fa-circle me-2" style="color: <?php echo $categorie['couleur']; ?>"></i>
                                    <?php echo $categorie['categorie']; ?>
                                </span>
                                <span class="badge bg-primary rounded-pill">
                                    <?php echo $categorie['nombre']; ?>
                                </span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                        <p>Aucune catégorie définie</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Script pour le graphique -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if (!empty($statsCategories)): ?>
    var categoriesData = <?php echo json_encode($statsCategories); ?>;
    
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
                    size: '65%'
                }
            }
        },
        legend: {
            show: false
        },
        responsive: [{
            breakpoint: 480,
            options: {
                chart: {
                    height: 250
                }
            }
        }]
    };

    var chart = new ApexCharts(document.querySelector("#chartCategories"), options);
    chart.render();
    <?php endif; ?>
});
</script>

<?php require_once 'views/footer.php'; ?>