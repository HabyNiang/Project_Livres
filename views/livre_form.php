<?php require_once 'views/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="fas fa-<?php echo isset($livre) ? 'edit' : 'plus'; ?> me-2"></i>
                    <?php echo isset($livre) ? 'Modifier le livre' : 'Ajouter un nouveau livre'; ?>
                </h4>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="livres.php?action=<?php echo isset($livre) ? 'update' : 'create'; ?>">
                    <?php if (isset($livre)): ?>
                        <input type="hidden" name="id" value="<?php echo $livre['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Titre *</label>
                            <input type="text" name="titre" class="form-control form-control-lg" 
                                   value="<?php echo htmlspecialchars($livre['titre'] ?? ''); ?>" 
                                   required placeholder="Titre du livre">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Auteur *</label>
                            <input type="text" name="auteur" class="form-control form-control-lg" 
                                   value="<?php echo htmlspecialchars($livre['auteur'] ?? ''); ?>" 
                                   required placeholder="Nom de l'auteur">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Année de publication</label>
                            <input type="number" name="annee" class="form-control" 
                                   value="<?php echo $livre['annee'] ?? date('Y'); ?>"
                                   min="1000" max="<?php echo date('Y'); ?>">
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Catégorie</label>
                            <select name="categorie" class="form-select">
                                <option value="">Sélectionnez une catégorie</option>
                                <option value="Roman" <?php echo ($livre['categorie'] ?? '') == 'Roman' ? 'selected' : ''; ?>>Roman</option>
                                <option value="Science-fiction" <?php echo ($livre['categorie'] ?? '') == 'Science-fiction' ? 'selected' : ''; ?>>Science-fiction</option>
                                <option value="Histoire" <?php echo ($livre['categorie'] ?? '') == 'Histoire' ? 'selected' : ''; ?>>Histoire</option>
                                <option value="Poésie" <?php echo ($livre['categorie'] ?? '') == 'Poésie' ? 'selected' : ''; ?>>Poésie</option>
                                <option value="Théâtre" <?php echo ($livre['categorie'] ?? '') == 'Théâtre' ? 'selected' : ''; ?>>Théâtre</option>
                                <option value="Biographie" <?php echo ($livre['categorie'] ?? '') == 'Biographie' ? 'selected' : ''; ?>>Biographie</option>
                                <option value="Essai" <?php echo ($livre['categorie'] ?? '') == 'Essai' ? 'selected' : ''; ?>>Essai</option>
                                <option value="Jeunesse" <?php echo ($livre['categorie'] ?? '') == 'Jeunesse' ? 'selected' : ''; ?>>Jeunesse</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Nombre d'exemplaires</label>
                            <input type="number" name="exemplaires" class="form-control" 
                                   value="<?php echo $livre['exemplaires'] ?? 1; ?>" 
                                   min="1" max="1000">
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="livres.php?action=list" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                        </a>
                        <button type="submit" class="btn btn-success px-4">
                            <i class="fas fa-save me-2"></i>
                            <?php echo isset($livre) ? 'Mettre à jour' : 'Enregistrer'; ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'views/footer.php'; ?>