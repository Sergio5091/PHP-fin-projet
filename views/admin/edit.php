<!DOCTYPE html>
<html class="dark" lang="fr">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Modifier le fruit - Admin</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300..700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
<script>
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
                    "primary": "#4ade80",
                    "background-light": "#f6f8f7",
                    "background-dark": "#111827",
                },
                fontFamily: {
                    "display": ["Space Grotesk", "sans-serif"]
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
    .material-symbols-outlined {
        font-variation-settings:
        'FILL' 0,
        'wght' 400,
        'GRAD' 0,
        'opsz' 24
    }
    .material-symbols-outlined.fill {
        font-variation-settings: 'FILL' 1;
    }
</style>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-[#F3F4F6]">
<div class="flex min-h-screen">
<!-- SideNavBar -->
<aside class="w-64 flex-shrink-0 bg-[#1F2937] p-4 flex flex-col justify-between">
<div class="flex flex-col gap-8">
<div class="flex gap-3 items-center px-2">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="Admin Fructis logo with a green apple icon" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDex1dqtJJ990BaWbsnbSMBZm8AAofsU7jEqkp6xJwQYZtPWzXopKHO5nrEEbS12VH2W3WNonflobhMxF0ETwXNuV5jlHTART39AUO8fXro2NTwyPYMktpE9Clyhr6ltg7Bk7Ja-KfathN2kZW6pEShUcNcklWUO8UkrlMr4BBSuI8cdVxSRq8bjK7NpIZMrltpPUuHa-O7UsFV2lvRvRHgus_a5N3a-P06iuXWwyuO5MYoqishjLNezD_ccKfdqQqVyyvliYHQQ_I");'></div>
<div class="flex flex-col">
<h1 class="text-white text-base font-medium leading-normal">Admin Fructis</h1>
<p class="text-gray-400 text-sm font-normal leading-normal">Administrateur</p>
</div>
</div>
<nav class="flex flex-col gap-2">
<a class="flex items-center gap-3 px-3 py-2 text-gray-300 hover:bg-gray-700/50 hover:text-white rounded-lg" href="/admin">
<span class="material-symbols-outlined">dashboard</span>
<p class="text-sm font-medium leading-normal">Dashboard</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/20 text-primary" href="/admin">
<span class="material-symbols-outlined fill">inventory_2</span>
<p class="text-sm font-medium leading-normal">Catalogue de fruits</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 text-gray-300 hover:bg-gray-700/50 hover:text-white rounded-lg" href="#">
<span class="material-symbols-outlined">receipt_long</span>
<p class="text-sm font-medium leading-normal">Commandes</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 text-gray-300 hover:bg-gray-700/50 hover:text-white rounded-lg" href="#">
<span class="material-symbols-outlined">settings</span>
<p class="text-sm font-medium leading-normal">Paramètres</p>
</a>
</nav>
</div>
</aside>
<!-- Main Content -->
<main class="flex-1 p-6 lg:p-10">
<div class="max-w-4xl mx-auto">
<!-- PageHeading -->
<div class="flex flex-wrap justify-between items-center gap-4 mb-8">
<h1 class="text-white text-4xl font-black leading-tight tracking-[-0.033em]">Modifier le fruit : <?= htmlspecialchars($fruit['nom']) ?></h1>
</div>
<!-- Main Card for the form -->
<div class="bg-[#1F2937] rounded-xl p-6 md:p-8">
<form action="/admin/edit" method="post" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?= htmlspecialchars($fruit['id']) ?>">
<input type="hidden" name="current_url_image" value="<?= htmlspecialchars($fruit['url_image'] ?? '') ?>">
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
<!-- Left Section: Image Upload -->
<div class="lg:col-span-1">
<div class="flex flex-col items-stretch justify-start">
<p class="text-white text-lg font-bold leading-tight tracking-[-0.015em] mb-4">Image du produit</p>
<?php if (!empty($fruit['url_image'])): ?>
<img class="w-full aspect-square rounded-lg mb-4" src="<?= htmlspecialchars(str_replace('/public', '', $fruit['url_image'])) ?>" alt="Image actuelle">
<?php else: ?>
<div class="w-full aspect-square bg-gray-600 rounded-lg mb-4 flex items-center justify-center">
<span class="material-symbols-outlined text-4xl text-gray-400">image</span>
</div>
<?php endif; ?>
<div class="flex items-center gap-3 justify-between">
<p class="text-gray-400 text-sm font-normal leading-normal">Changer d'image</p>
<input type="file" name="image" accept="image/*" style="display:none;" id="imageInput">
<button type="button" onclick="document.getElementById('imageInput').click()" class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-gray-600 hover:bg-gray-500 text-white text-sm font-medium leading-normal transition-colors">
<span class="truncate">Parcourir</span>
</button>
</div>
<img id="image-preview" class="mt-4 w-full rounded-lg" style="display: none;">
</div>
</div>
<!-- Right Section: Form Fields -->
<div class="lg:col-span-2 flex flex-col gap-6">
<!-- TextField: Name -->
<label class="flex flex-col">
<p class="text-white text-base font-medium leading-normal pb-2">Nom</p>
<input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-white focus:outline-0 border border-gray-600 bg-[#111827] focus:border-primary focus:ring-2 focus:ring-primary/50 h-14 placeholder:text-gray-500 p-[15px] text-base font-normal leading-normal" name="nom" value="<?= htmlspecialchars($fruit['nom']) ?>" required/>
</label>
<!-- TextField: Description -->
<label class="flex flex-col">
<p class="text-white text-base font-medium leading-normal pb-2">Description</p>
<textarea class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-white focus:outline-0 border border-gray-600 bg-[#111827] focus:border-primary focus:ring-2 focus:ring-primary/50 min-h-36 placeholder:text-gray-500 p-[15px] text-base font-normal leading-normal" name="description" required><?= htmlspecialchars($fruit['description']) ?></textarea>
</label>
<!-- TextField: Price -->
<label class="flex flex-col">
<p class="text-white text-base font-medium leading-normal pb-2">Prix</p>
<div class="relative">
<div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
<span class="text-gray-400">€</span>
</div>
<input class="form-input pl-8 flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-white focus:outline-0 border border-gray-600 bg-[#111827] focus:border-primary focus:ring-2 focus:ring-primary/50 h-14 placeholder:text-gray-500 p-[15px] text-base font-normal leading-normal" name="prix" step="0.01" type="number" value="<?= htmlspecialchars($fruit['prix']) ?>" required/>
</div>
</label>
</div>
</div>
<!-- Action Buttons -->
<div class="flex flex-col sm:flex-row items-center justify-end gap-4 mt-8 pt-8 border-t border-gray-700">
<a href="/admin" class="w-full sm:w-auto flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-11 px-6 bg-gray-600 hover:bg-gray-500 text-white text-base font-medium leading-normal transition-colors">
<span class="truncate">Retour</span>
</a>
<button type="submit" class="w-full sm:w-auto flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-11 px-6 bg-primary hover:bg-green-500 text-gray-900 text-base font-bold leading-normal transition-colors">
<span class="truncate">Mettre à jour</span>
</button>
</div>
</form>
</div>
</div>
</main>
</div>
<script>
document.getElementById('imageInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const img = document.getElementById('image-preview');
    if (file) {
        const url = URL.createObjectURL(file);
        img.src = url;
        img.style.display = 'block';
    } else {
        img.style.display = 'none';
    }
});
</script>
</body>
</html>
