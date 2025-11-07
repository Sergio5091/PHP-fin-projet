<!-- header.php -->
<header class="header">
    <div class="header-container">
        <div class="logo">
            <!-- Lien vers la page d'accueil -->
            <a href="/index.php">🍎 La Boutique de Fruits Magiques</a>
        </div>
        <nav class="nav">
            <!-- Liens de navigation -->
            <a href="/">Accueil</a>
            <?php if(isset($_SESSION['user'])): 
            // Si utilisateur connecté
            ?>
                <?php if($_SESSION['user']['role'] === 'admin'): 
                // Si admin, lien vers admin
                ?>
                    <a href="/admin">Admin</a>
                <?php endif; ?>
                <!-- Lien de déconnexion -->
                <a href="/logout">Déconnexion</a>
            <?php else: 
            // Sinon, lien de connexion
            ?>
                <a href="/login">Connexion</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
