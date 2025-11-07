<!DOCTYPE html>
<html class="light" lang="fr">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Fruit Shop - Nos Fruits Magiques</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <!-- Lien vers notre feuille de style CSS -->
    <link rel="stylesheet" href="/assets/style.css">
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#29a847",
                        "background-light": "#f6f8f6",
                        "background-dark": "#131f16",
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    <style>
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }
    </style>
</head>

<body class="font-display bg-white dark:bg-background-dark text-gray-800 dark:text-gray-200">
    <div class="relative flex min-h-screen w-full flex-col group/design-root overflow-x-hidden">
        <div class="layout-container flex h-full grow flex-col">
            <!-- TopNavBar -->
            <header
                class="sticky top-0 z-50 w-full backdrop-blur-md bg-white/80 dark:bg-background-dark/80 border-b border-gray-200/80 dark:border-white/10">
                <div class="max-w-7xl mx-auto px-6 lg:px-8">
                    <div class="flex h-16 items-center justify-between">
                        <div class="flex items-center gap-4 text-gray-900 dark:text-white">
                            <div class="text-primary text-2xl">
                                <svg class="w-6 h-6" fill="none" viewbox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6 6H42L36 24L42 42H6L12 24L6 6Z" fill="currentColor"></path>
                                </svg>
                            </div>
                            <h2 class="text-lg font-bold tracking-tight">Fruit Shop</h2>
                        </div>
                        <div class="flex items-center gap-4">
                            <?php if (isset($_SESSION['user'])): ?>
                                <span class="text-sm text-gray-600 dark:text-gray-300">Bienvenue,
                                    <?= htmlspecialchars($_SESSION['user']['email']) ?></span>
                                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                    <a href="/admin"
                                        class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-primary dark:hover:text-primary transition-colors">Admin</a>
                                <?php endif; ?>
                                <a href="/logout"
                                    class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-full h-9 px-4 bg-primary text-white text-sm font-bold tracking-wide hover:bg-opacity-90 transition-colors">
                                    <span class="truncate">Logout</span>
                                </a>
                            <?php else: ?>
                                <a href="/login"
                                    class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-full h-9 px-4 bg-primary text-white text-sm font-bold tracking-wide hover:bg-opacity-90 transition-colors">
                                    <span class="truncate">Login</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </header>
            <main class="flex-1">
                <div class="px-6 lg:px-8 flex justify-center py-10 sm:py-16">
                    <div class="layout-content-container flex flex-col max-w-7xl flex-1">
                        <!-- HeadlineText -->
                        <h1
                            class="text-gray-900 dark:text-white tracking-tight text-4xl sm:text-5xl font-bold leading-tight text-center pb-8 pt-6">
                            Nos Fruits Magiques 🍎</h1>
                        <!-- ImageGrid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                            <?php foreach ($fruits as $fruit): ?>
                                <div
                                    class="card-hover flex flex-col overflow-hidden rounded-xl bg-white dark:bg-gray-800/20 shadow-sm border border-gray-200/80 dark:border-white/10">
                                    <?php if (!empty($fruit['url_image'])): ?>
                                        <div class="w-full bg-center bg-no-repeat aspect-square bg-cover"
                                            data-alt="<?= htmlspecialchars($fruit['nom']) ?>"
                                            style='background-image: url("<?= htmlspecialchars(str_replace('/public', '', $fruit['url_image'])) ?>");'>
                                        </div>
                                    <?php else: ?>
                                        <div
                                            class="w-full aspect-square bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                            <span class="material-symbols-outlined text-4xl text-gray-400">image</span>
                                        </div>
                                    <?php endif; ?>
                                    <div class="p-5 flex flex-col flex-1">
                                        <p class="text-gray-900 dark:text-white text-base font-bold leading-normal">
                                            <?= htmlspecialchars($fruit['nom']) ?></p>
                                        <p
                                            class="text-gray-600 dark:text-gray-400 text-sm font-normal leading-normal mt-1 flex-1">
                                            <?= htmlspecialchars($fruit['description']) ?></p>
                                        <p class="text-gray-500 dark:text-gray-300 text-sm font-medium leading-normal mt-2">
                                            <?= htmlspecialchars($fruit['prix']) ?> €</p>
                                        <a href="/fruit_details?id=<?= $fruit['id'] ?>"
                                            class="mt-4 w-full flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary/10 text-primary text-sm font-bold leading-normal tracking-[0.015em] hover:bg-primary/20 dark:hover:bg-primary/30 transition-colors">
                                            <span class="truncate">Voir Détails</span>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </main>
            <!-- Footer -->
            <footer
                class="bg-background-light dark:bg-background-dark/50 border-t border-gray-200/80 dark:border-white/10">
                <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12">
                    <div class="flex flex-col items-center gap-8">
                        <div class="flex flex-wrap items-center justify-center gap-x-8 gap-y-4">
                            <a class="text-sm text-gray-600 dark:text-gray-400 hover:text-primary dark:hover:text-primary transition-colors"
                                href="#">Conditions Générales de Vente</a>
                            <a class="text-sm text-gray-600 dark:text-gray-400 hover:text-primary dark:hover:text-primary transition-colors"
                                href="#">Politique de Confidentialité</a>
                            <a class="text-sm text-gray-600 dark:text-gray-400 hover:text-primary dark:hover:text-primary transition-colors"
                                href="#">Contact</a>
                        </div>
                        <div class="flex justify-center gap-6">
                            <a class="text-gray-500 dark:text-gray-400 hover:text-primary dark:hover:text-primary transition-colors"
                                href="#">
                                <span class="material-symbols-outlined">alternate_email</span>
                            </a>
                            <a class="text-gray-500 dark:text-gray-400 hover:text-primary dark:hover:text-primary transition-colors"
                                href="#">
                                <span class="material-symbols-outlined">photo_camera</span>
                            </a>
                            <a class="text-gray-500 dark:text-gray-400 hover:text-primary dark:hover:text-primary transition-colors"
                                href="#">
                                <span class="material-symbols-outlined">chat_bubble</span>
                            </a>
                        </div>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-4">© 2024 Fruit Shop. Tous droits
                            réservés.</p>
                    </div>
                </div>
            </footer>
        </div>
    </div>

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