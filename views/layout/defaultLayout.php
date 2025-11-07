<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Tech For All' ?></title>
    <!-- Lien vers la feuille de style -->
    <link rel="stylesheet" href="/assets/style.css">
    
</head>
<body>

    <!-- Inclusion du header -->
    <?php include __DIR__ . '/../partials/header.partial.php'; ?>

    <!-- Contenu principal de la page -->
    <main class="container">
        <?= $content ?>
    </main>

    <!-- Inclusion du footer -->
    <?php include __DIR__ . '/../partials/footer.partial.php'; ?>

    <!-- Bouton de messagerie flottant -->
    <button id="messageToggleBtn" class="message-toggle-btn" title="Envoyer une suggestion">
        <i class="fas fa-comment-alt"></i>
    </button>

    <!-- Fenêtre de messagerie -->
    <div id="messageBox" class="message-box">
        <div class="message-box-header">
            <h3>Envoyer une suggestion</h3>
            <i class="fas fa-times" id="closeMessageBox"></i>
        </div>
        <div class="message-box-content">
            <p>Vous avez une suggestion de fruit à nous proposer ? Écrivez-nous, nous serions ravis d'avoir votre avis !</p>
        </div>
        <form id="messageForm" class="message-box-form">
            <textarea
                id="messageInput"
                rows="4"
                placeholder="Votre message ici..."
                required
                maxlength="1000"
            ></textarea>
            <small id="charCount">0/1000 caractères</small>
            <button type="submit" id="sendMessageBtn">
                <i class="fas fa-paper-plane"></i> Envoyer
            </button>
        </form>
    </div>

    <!-- Inclure Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Inclure le JavaScript de la messagerie -->
    <script src="/assets/messaging.js"></script>

</body>
</html>
