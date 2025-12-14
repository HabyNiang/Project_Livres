<?php require_once 'views/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">
        <i class="fas fa-book me-2"></i> Liste des Livres
    </h2>
    <a href="livres.php?action=create" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i> Nouveau Livre
    </a>
</div>

<!-- Message de succès -->
<?php if (isset($_GET['message'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        <?php echo htmlspecialchars($_GET['message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Formulaire de recherche -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="livres.php" class="row g-3 align-items-center">
            <input type="hidden" name="action" value="search">
            <div class="col-md-8">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" name="keyword" class="form-control" 
                           placeholder="Rechercher par titre ou auteur..."
                           value="<?php echo htmlspecialchars($_GET['keyword'] ?? ''); ?>">
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">
                    <i class="fas fa-search me-2"></i> Rechercher
                </button>
            </div>
            <div class="col-md-2">
                <a href="livres.php?action=list" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-times me-2"></i> Effacer
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Table des livres -->
<div class="card shadow-sm">
    <div class="card-body">
        <?php if ($livres->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Titre</th>
                            <th>Auteur</th>
                            <th>Année</th>
                            <th>Catégorie</th>
                            <th>Exemplaires</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $livres->fetch_assoc()): ?>
                        <tr class="align-middle">
                            <td class="fw-semibold">#<?php echo $row['id']; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($row['titre']); ?></strong>
                                <?php if (isset($row['created_at'])): ?>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        Ajouté le <?php echo date('d/m/Y', strtotime($row['created_at'])); ?>
                                    </small>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['auteur']); ?></td>
                            <td>
                                <span class="badge bg-info">
                                    <?php echo $row['annee']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-secondary">
                                    <?php echo htmlspecialchars($row['categorie']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $row['exemplaires'] > 0 ? 'success' : 'danger'; ?>">
                                    <i class="fas fa-copy me-1"></i>
                                    <?php echo $row['exemplaires']; ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="livres.php?action=edit&id=<?php echo $row['id']; ?>" 
                                       class="btn btn-sm btn-warning" 
                                       title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="livres.php?action=delete&id=<?php echo $row['id']; ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce livre ?')"
                                       title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-book fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">Aucun livre trouvé</h4>
                <p class="text-muted mb-4">
                    <?php echo isset($_GET['keyword']) ? 
                        'Aucun résultat pour "' . htmlspecialchars($_GET['keyword']) . '"' : 
                        'Commencez par ajouter votre premier livre'; ?>
                </p>
                <a href="livres.php?action=create" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i> Ajouter un livre
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'views/footer.php'; ?>