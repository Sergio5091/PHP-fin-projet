<?php
if (isset($_SESSION['error'])) {
    $alertScript = "<script>alert('" . addslashes($_SESSION['error']) . "');</script>";
    unset($_SESSION['error']);
} else {
    $alertScript = '';
}
?>
<!DOCTYPE html>
<html class="dark" lang="fr">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Dashboard Admin – Gestion des Fruits</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300..700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
<style>
    .material-symbols-outlined {
        font-variation-settings:
        'FILL' 0,
        'wght' 400,
        'GRAD' 0,
        'opsz' 24
    }
</style>
<script>
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
                    "primary": "#6dec13",
                    "background-light": "#f7f8f6",
                    "background-dark": "#141811",
                    "slate-gray": "#1E1E2F",
                    "light-gray": "#E5E7EB",
                    "vibrant-blue": "#3b82f6",
                    "alert-red": "#ef4444"
                },
                fontFamily: {
                    "display": ["Space Grotesk", "sans-serif"]
                },
                borderRadius: {"DEFAULT": "0.5rem", "lg": "0.75rem", "xl": "1rem", "full": "9999px"},
            },
        },
    }
</script>
</head>
<body class="font-display bg-slate-gray overflow-hidden">
<?php echo $alertScript; ?>
<div class="relative flex min-h-screen w-full flex-row">
<!-- SideNavBar -->
<aside class="flex flex-col w-64 bg-[#141811] text-white hidden lg:flex">
<div class="flex flex-col justify-between flex-1 p-4">
<div class="flex flex-col gap-4">
<div class="flex items-center gap-3 p-2">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="Admin user avatar" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAZd21FoNVOIoeHFWtJQvfTTVMIxI-_mybrMmNniXCH_qcdP-bJ2nEb1iW5GUZk2PQbizTVzxH1nTrTURbrw8NUynxDXg-_uIf8X3_1vp10-r1Zy2r74mqDbuUPAdCsm0aZxkEg6deXBX9RXPsy8GRX-ZgWWNv7WKWhuvvB8tSRruPaEUg1gyO20Y2kjjceqvW99ufviCsZ9Hmd5rJnoHvULu_fk-62PsbBeaYQ6AlY28vWh7EUenYaiazzhVrG1aj5EJszQudv5Us");'></div>
<div class="flex flex-col">
<h1 class="text-base font-medium leading-normal text-white"><?php echo htmlspecialchars($_SESSION['user']['nom'] ?? 'Admin'); ?></h1>
<p class="text-sm font-normal leading-normal text-[#a8b99d]"><?php echo htmlspecialchars($_SESSION['user']['email'] ?? 'admin@example.com'); ?></p>
</div>
</div>
<nav class="flex flex-col gap-2 mt-4">
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-[#2f3928]/50 transition-colors duration-200" href="/admin">
<span class="material-symbols-outlined text-white">grid_view</span>
<p class="text-sm font-medium leading-normal text-white">Dashboard</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-[#2f3928]/50 transition-colors duration-200" href="/admin/messages">
<span class="material-symbols-outlined text-white">chat</span>
<p class="text-sm font-medium leading-normal text-white">Messages</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-[#2f3928]/50 transition-colors duration-200" href="/admin">
<span class="material-symbols-outlined text-white">inventory_2</span>
<p class="text-sm font-medium leading-normal text-white">Produits</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-[#2f3928]/50 transition-colors duration-200" href="#">
<span class="material-symbols-outlined text-white">receipt_long</span>
<p class="text-sm font-medium leading-normal text-white">Commandes</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-[#2f3928]/50 transition-colors duration-200" href="#">
<span class="material-symbols-outlined text-white">group</span>
<p class="text-sm font-medium leading-normal text-white">Clients</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-[#2f3928]/50 transition-colors duration-200" href="#">
<span class="material-symbols-outlined text-white">show_chart</span>
<p class="text-sm font-medium leading-normal text-white">Analyses</p>
</a>
</nav>
</div>
<div class="flex flex-col gap-4">
<a href="/logout" class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-[#141811] text-sm font-bold leading-normal tracking-[0.015em] hover:bg-primary/80 transition-colors duration-200">
<span class="truncate">Déconnexion</span>
</a>
<div class="flex flex-col gap-1">
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-[#2f3928]/50 transition-colors duration-200" href="#">
<span class="material-symbols-outlined text-white">settings</span>
<p class="text-sm font-medium leading-normal text-white">Paramètres</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-[#2f3928]/50 transition-colors duration-200" href="#">
<span class="material-symbols-outlined text-white">help</span>
<p class="text-sm font-medium leading-normal text-white">Aide</p>
</a>
</div>
</div>
</div>
</aside>
<div id="sidebar-backdrop" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden" onclick="closeSidebar()"></div>
<!-- Main Content -->
<main class="flex-1 p-4 md:p-8 bg-slate-gray overflow-hidden">
<div class="w-full max-w-7xl mx-auto h-screen overflow-auto">
<!-- PageHeading -->
<header class="flex flex-wrap items-center justify-between gap-4 mb-8">
<button id="sidebar-toggle" class="lg:hidden p-2 rounded-lg bg-[#141811] text-white hover:bg-[#2f3928] transition-colors duration-200" onclick="toggleSidebar()"><span class="material-symbols-outlined">menu</span></button>
<div class="flex flex-col gap-2">
<h1 class="text-2xl md:text-4xl font-black tracking-tighter text-light-gray">Dashboard Admin – Gestion des Fruits</h1>
<p class="text-base font-normal text-gray-400">Gérez et consultez le catalogue des fruits.</p>
</div>
<a href="/admin/create" class="flex items-center justify-center gap-2 min-w-[84px] cursor-pointer overflow-hidden rounded-lg h-11 px-6 bg-primary text-slate-gray text-sm font-bold leading-normal tracking-[0.015em] hover:bg-primary/80 transition-colors duration-200 shadow-lg shadow-primary/20">
<span class="material-symbols-outlined">add</span>
<span class="truncate">Ajouter un Fruit</span>
</a>
</header>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
<!-- Total Fruits -->
<div class="bg-[#28283d] rounded-lg shadow-md p-6">
<div class="flex items-center gap-4">
<div class="flex items-center justify-center w-12 h-12 bg-primary/20 rounded-lg">
<span class="material-symbols-outlined text-primary">inventory_2</span>
</div>
<div>
<h3 class="text-2xl font-bold text-light-gray"><?php echo $stats['total_fruits'] ?? 0; ?></h3>
<p class="text-sm text-gray-400">Total Fruits</p>
</div>
</div>
</div>

<!-- Total Messages -->
<div class="bg-[#28283d] rounded-lg shadow-md p-6">
<div class="flex items-center gap-4">
<div class="flex items-center justify-center w-12 h-12 bg-blue-500/20 rounded-lg">
<span class="material-symbols-outlined text-blue-500">chat</span>
</div>
<div>
<h3 class="text-2xl font-bold text-light-gray"><?php echo $stats['total_messages'] ?? 0; ?></h3>
<p class="text-sm text-gray-400">Total Messages</p>
</div>
</div>
</div>

<!-- Messages Non Lus -->
<div class="bg-[#28283d] rounded-lg shadow-md p-6">
<div class="flex items-center gap-4">
<div class="flex items-center justify-center w-12 h-12 bg-red-500/20 rounded-lg">
<span class="material-symbols-outlined text-red-500">mark_chat_unread</span>
</div>
<div>
<h3 class="text-2xl font-bold text-light-gray"><?php echo $stats['unread_messages'] ?? 0; ?></h3>
<p class="text-sm text-gray-400">Messages Non Lus</p>
</div>
</div>
</div>

<!-- Actions Rapides -->
<div class="bg-[#28283d] rounded-lg shadow-md p-6">
<div class="flex flex-col gap-3">
<h4 class="text-lg font-semibold text-light-gray">Actions Rapides</h4>
<div class="flex flex-col gap-2">
<a href="/admin/messages" class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-blue-400 bg-blue-500/10 rounded-md hover:bg-blue-500/20 transition-colors duration-200">
<span class="material-symbols-outlined text-sm">chat</span>
Voir Messages
</a>
<a href="/admin/create" class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-green-400 bg-green-500/10 rounded-md hover:bg-green-500/20 transition-colors duration-200">
<span class="material-symbols-outlined text-sm">add</span>
Ajouter Fruit
</a>
</div>
</div>
</div>
</div>

<!-- Recent Messages Section -->
<?php if (!empty($stats['recent_messages'])): ?>
<div class="bg-[#28283d] rounded-lg shadow-md p-6 mb-8">
<h4 class="text-lg font-semibold text-light-gray mb-4 flex items-center gap-2">
<span class="material-symbols-outlined">schedule</span>
Messages Récents
</h4>
<div class="space-y-3">
<?php foreach ($stats['recent_messages'] as $message): ?>
<div class="flex items-start gap-3 p-3 bg-[#1E1E2F] rounded-lg">
<div class="flex-shrink-0 w-8 h-8 bg-primary/20 rounded-full flex items-center justify-center">
<span class="material-symbols-outlined text-primary text-sm">person</span>
</div>
<div class="flex-1 min-w-0">
<p class="text-sm font-medium text-light-gray">
<?php echo htmlspecialchars($message['username'] ?? 'Anonyme'); ?>
<?php if (!$message['is_read']): ?>
<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-500/20 text-red-400 ml-2">Non lu</span>
<?php endif; ?>
</p>
<p class="text-sm text-gray-400 truncate"><?php echo htmlspecialchars(substr($message['message'], 0, 100)); ?><?php if (strlen($message['message']) > 100) echo '...'; ?></p>
<p class="text-xs text-gray-500"><?php echo date('d/m/Y H:i', strtotime($message['created_at'])); ?></p>
</div>
<a href="/admin/messages" class="flex-shrink-0 text-blue-400 hover:text-blue-300">
<span class="material-symbols-outlined text-sm">arrow_forward</span>
</a>
</div>
<?php endforeach; ?>
</div>
<div class="mt-4">
<a href="/admin/messages" class="text-sm font-medium text-blue-400 hover:text-blue-300 flex items-center gap-1">
Voir tous les messages <span class="material-symbols-outlined text-sm">arrow_right</span>
</a>
</div>
</div>
<?php endif; ?>

<!-- Card for filters with inputs -->
<div class="p-4 md:p-6 mb-8 bg-[#28283d] rounded-lg shadow-md">
<div class="flex flex-col gap-6">
<p class="text-base md:text-lg font-bold leading-tight text-light-gray">Filtrer par date de création</p>
<form method="post" class="flex flex-wrap items-end gap-4 md:gap-6">
<div class="flex flex-col gap-2">
<label for="debut" class="text-sm font-medium text-light-gray">Date de début</label>
<div class="flex items-center gap-2">
<input type="date" name="debut" id="debut" class="px-2 py-1 md:px-3 md:py-2 bg-[#1E1E2F] border border-white/10 rounded-lg text-light-gray focus:outline-none focus:ring-2 focus:ring-primary">
<span class="material-symbols-outlined text-light-gray">calendar_today</span>
</div>
</div>
<div class="flex flex-col gap-2">
<label for="fin" class="text-sm font-medium text-light-gray">Date de fin</label>
<div class="flex items-center gap-2">
<input type="date" name="fin" id="fin" class="px-2 py-1 md:px-3 md:py-2 bg-[#1E1E2F] border border-white/10 rounded-lg text-light-gray focus:outline-none focus:ring-2 focus:ring-primary">
<span class="material-symbols-outlined text-light-gray">calendar_today</span>
</div>
</div>
<div class="flex gap-2 mt-6">
<button type="submit" class="px-4 py-2 bg-primary text-slate-gray rounded-lg hover:bg-primary/80 transition-colors duration-200">Filtrer</button>
<a href="/admin" class="px-4 py-2 bg-white/10 text-light-gray rounded-lg hover:bg-white/20 transition-colors duration-200">Réinitialiser</a>
</div>
</form>
</div>
</div>
<!-- Table -->
<div class="overflow-auto max-h-96 bg-[#28283d] rounded-lg shadow-md">
<table class="w-full text-left">
<thead class="border-b border-b-white/10">
<tr>
<th class="p-2 md:p-4 text-sm font-medium text-gray-400">ID</th>
<th class="p-2 md:p-4 text-sm font-medium text-gray-400">Image</th>
<th class="p-2 md:p-4 text-sm font-medium text-gray-400">Nom</th>
<th class="p-2 md:p-4 text-sm font-medium text-gray-400">Description</th>
<th class="p-2 md:p-4 text-sm font-medium text-gray-400">Prix</th>
<th class="p-2 md:p-4 text-sm font-medium text-gray-400">Date de création</th>
<th class="p-2 md:p-4 text-sm font-medium text-right text-gray-400">Actions</th>
</tr>
</thead>
<tbody>
<?php foreach ($fruits as $fruit): ?>
<tr class="border-b border-b-white/10 hover:bg-white/5 transition-colors duration-200">
<td class="p-2 md:p-4 text-sm text-gray-400"><?= htmlspecialchars($fruit['id']) ?></td>
<td class="p-2 md:p-4">
<?php if (!empty($fruit['url_image'])): ?>
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="Image of <?= htmlspecialchars($fruit['nom']) ?>" style='background-image: url("<?= htmlspecialchars(str_replace('/public', '', $fruit['url_image'])) ?>");'></div>
<?php else: ?>
<div class="flex items-center justify-center size-10 rounded-full bg-gray-500 text-white text-xs">N/A</div>
<?php endif; ?>
</td>
<td class="p-2 md:p-4 text-sm font-medium text-light-gray"><?= htmlspecialchars($fruit['nom']) ?></td>
<td class="p-2 md:p-4 text-sm text-gray-400 max-w-xs truncate"><?= htmlspecialchars($fruit['description']) ?></td>
<td class="p-2 md:p-4 text-sm text-gray-400">€<?= htmlspecialchars($fruit['prix']) ?></td>
<td class="p-2 md:p-4 text-sm text-gray-400"><?= htmlspecialchars($fruit['created_at'] ?? '') ?></td>
<td class="p-2 md:p-4">
<div class="flex items-center justify-end gap-2">
<a href="/admin/edit?id=<?= $fruit['id'] ?>" class="flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-vibrant-blue bg-vibrant-blue/10 rounded-md hover:bg-vibrant-blue/20 transition-colors duration-200">
<span class="material-symbols-outlined text-base">edit</span>
Modifier
</a>
<a href="/admin/delete?id=<?= $fruit['id'] ?>" class="flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-alert-red bg-alert-red/10 rounded-md hover:bg-alert-red/20 transition-colors duration-200" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce fruit ?')">
<span class="material-symbols-outlined text-base">delete</span>
Supprimer
</a>
</div>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<!-- Empty State if no fruits -->
<?php if (empty($fruits)): ?>
<div class="flex flex-col items-center justify-center gap-4 py-16 text-center">
<span class="material-symbols-outlined text-5xl text-gray-500">sentiment_dissatisfied</span>
<h3 class="text-xl font-semibold text-light-gray">Aucun fruit trouvé</h3>
<p class="text-gray-400">Essayez d'ajuster vos filtres ou ajoutez un nouveau fruit.</p>
</div>
<?php endif; ?>
</div>
<!-- Pagination placeholder -->
<div class="flex items-center justify-between mt-6">
<p class="text-sm text-gray-400">Affiche 1 à <?= count($fruits) ?> résultats</p>
<div class="flex items-center gap-2">
<!-- Pagination buttons if needed -->
</div>
</div>
</div>
</main>
</div>
<script>
function toggleSidebar() {
    const sidebar = document.querySelector('aside');
    const backdrop = document.getElementById('sidebar-backdrop');
    sidebar.classList.toggle('hidden');
    backdrop.classList.toggle('hidden');
}
function closeSidebar() {
    const sidebar = document.querySelector('aside');
    const backdrop = document.getElementById('sidebar-backdrop');
    sidebar.classList.add('hidden');
    backdrop.classList.add('hidden');
}
</script>
</body>
</html>
