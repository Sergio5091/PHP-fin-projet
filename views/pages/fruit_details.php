<?php
$title = 'Détails du Fruit';
ob_start(); 
// Démarre la bufferisation
?>

<div class="container">
    <h2>Détails du Fruit: <?= htmlspecialchars($fruit['nom']) ?> 🍎</h2>
    <div class="fruit-details">
        <?php if (!empty($fruit['url_image'])): ?>
            <img src="<?= htmlspecialchars(str_replace('/public', '', $fruit['url_image'])) ?>" alt="<?= htmlspecialchars($fruit['nom']) ?>" class="fruit-image-large">
        <?php endif; ?>
        <!-- Affiche la description du fruit -->
        <p><strong>Description:</strong> <?= htmlspecialchars($fruit['description']) ?></p>
        <!-- Affiche le prix -->
        <p><strong>Prix:</strong> <?= htmlspecialchars($fruit['prix']) ?> €</p>
        <!-- Possibilité d'ajouter d'autres champs -->
        <!-- Lien de retour à la liste des fruits -->
        <a href="/fruits" class="btn">Retour aux Fruits</a>
    </div>
</div>

<?php $content = ob_get_clean(); 
// Capture le contenu
?>
<?php include __DIR__ . '/../layout/defaultLayout.php'; 
// Inclut le layout
?>
