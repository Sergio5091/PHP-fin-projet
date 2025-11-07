<!DOCTYPE html>
<html class="dark" lang="fr">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Ajouter un nouveau fruit</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
<style type="text/tailwindcss">
    body {
        font-family: 'Inter', sans-serif;
        background-color: #1E1E2F;
    }
    .form-input {
        background-color: #27293D;
        border: 1px solid #3d3f57;
        color: #E2E8F0;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-input:focus {
        outline: none;
        border-color: #4ADE80;
        box-shadow: 0 0 0 2px rgba(74, 222, 128, 0.3);
    }
    .form-input::placeholder {
        color: #6B7280;
    }
</style>
</head>
<body class="bg-[#1E1E2F]">
<div class="relative flex min-h-screen w-full flex-col items-center justify-center p-4 sm:p-6 lg:p-8" style="font-family: 'Inter', sans-serif;">
<div class="w-full max-w-2xl rounded-xl bg-[#27293D] p-6 sm:p-8 shadow-lg">
<!-- Header Card -->
<div class="mb-8">
<h1 class="text-2xl font-bold text-[#E2E8F0]">Ajouter un nouveau fruit</h1>
<p class="mt-1 text-base text-[#6B7280]">Remplissez les informations ci-dessous pour ajouter un fruit au catalogue.</p>
</div>
<!-- Form -->
<form action="/admin/create" method="post" enctype="multipart/form-data" class="grid grid-cols-1 gap-6">
<!-- Nom du fruit -->
<label class="flex flex-col">
<p class="pb-2 text-sm font-medium text-[#E2E8F0]">Nom du fruit</p>
<input class="form-input flex h-12 w-full flex-1 resize-none overflow-hidden rounded-lg p-3 text-base font-normal leading-normal ring-0 focus:outline-none focus:ring-0" placeholder="Ex: Fraise" type="text" name="nom" required/>
</label>
<!-- Description -->
<label class="flex flex-col">
<p class="pb-2 text-sm font-medium text-[#E2E8F0]">Description</p>
<textarea class="form-input flex w-full min-h-[120px] flex-1 resize-y overflow-hidden rounded-lg p-3 text-base font-normal leading-normal ring-0 focus:outline-none focus:ring-0" placeholder="Décrivez le fruit, son origine, ses caractéristiques..." name="description" required></textarea>
</label>
<!-- Prix -->
<label class="flex flex-col">
<p class="pb-2 text-sm font-medium text-[#E2E8F0]">Prix</p>
<div class="relative">
<input class="form-input flex h-12 w-full flex-1 resize-none overflow-hidden rounded-lg p-3 pr-8 text-base font-normal leading-normal ring-0 focus:outline-none focus:ring-0" placeholder="0.00" type="number" name="prix" step="0.01" required/>
<span class="absolute inset-y-0 right-3 flex items-center text-base text-[#6B7280]">€</span>
</div>
</label>
<!-- Date de création -->
<label class="flex flex-col">
<p class="pb-2 text-sm font-medium text-[#E2E8F0]">Date de création (optionnel)</p>
<input class="form-input flex h-12 w-full flex-1 resize-none overflow-hidden rounded-lg p-3 text-base font-normal leading-normal ring-0 focus:outline-none focus:ring-0" type="datetime-local" name="created_at"/>
</label>
<!-- Image Uploader -->
<div>
<p class="pb-2 text-sm font-medium text-[#E2E8F0]">Image du fruit</p>
<div class="flex flex-col items-center gap-4 rounded-lg border-2 border-dashed border-[#3d3f57] px-6 py-10 text-center">
<span class="material-symbols-outlined text-4xl text-[#6B7280]">upload_file</span>
<div class="flex flex-col items-center gap-1">
<p class="text-base font-semibold text-[#E2E8F0]">Glissez-déposez une image ici, ou cliquez pour sélectionner</p>
<p class="text-sm text-[#6B7280]">Image max 1 MB</p>
</div>
<input type="file" name="image" accept="image/*" required style="display:none;" id="imageInput">
<button type="button" onclick="document.getElementById('imageInput').click()" class="mt-2 flex h-10 min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg bg-[#3d3f57] px-4 text-sm font-bold leading-normal text-[#E2E8F0] transition-colors hover:bg-[#4a4d6b]">
<span>Télécharger l'image</span>
</button>
</div>
<img id="image-preview" class="mt-4 max-w-xs rounded-lg mx-auto" style="display: none;">
</div>
<!-- Action Buttons -->
<div class="mt-8 flex flex-col-reverse justify-end gap-3 sm:flex-row">
<a href="/admin" class="flex h-11 w-full items-center justify-center rounded-lg bg-transparent px-6 text-sm font-bold text-[#E2E8F0] ring-1 ring-[#6B7280] transition-colors hover:bg-[#3d3f57] sm:w-auto">
<span class="truncate">Annuler</span>
</a>
<button type="submit" class="flex h-11 w-full items-center justify-center rounded-lg bg-[#4ADE80] px-6 text-sm font-bold text-[#1E1E2F] transition-opacity hover:opacity-90 sm:w-auto">
<span class="truncate">Enregistrer</span>
</button>
</div>
</form>
    </div>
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
