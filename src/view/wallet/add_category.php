<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wallet - Ajouter une Catégorie</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 min-h-screen flex items-center justify-center p-4">
   
    <div class="w-full max-w-md">
        <div class="bg-slate-800 bg-opacity-50 backdrop-blur-lg rounded-3xl shadow-2xl p-8 border border-slate-700">
            <!-- Header -->
            <div class="flex items-center mb-6">
                <a href="index.php?action=dashboard" class="text-purple-400 hover:text-purple-300 transition mr-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <h1 class="text-2xl font-bold text-white">Ajouter une Catégorie</h1>
            </div>

            <?php if (isset($_SESSION['category_error'])): ?>
                <div class="mb-6 p-3 bg-red-500 bg-opacity-20 border border-red-500 rounded-lg">
                    <p class="text-red-400 text-sm"><?php echo htmlspecialchars($_SESSION['category_error']); unset($_SESSION['category_error']); ?></p>
                </div>
            <?php endif; ?>

            <form action="index.php?action=add-category" method="POST" class="space-y-5">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token ?? ''); ?>">
              
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Nom de la catégorie</label>
                    <input 
                        type="text" 
                        name="name" 
                        placeholder="Ex: Alimentation, Transport, Loisirs..." 
                        class="w-full px-4 py-3 bg-slate-700 bg-opacity-50 border border-slate-600 rounded-xl text-white placeholder-slate-400 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition" 
                        required
                        autocomplete="off"
                    >
                </div>
                
                <div class="flex space-x-3">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-purple-600 to-pink-600 text-white py-3 rounded-xl font-semibold hover:from-purple-700 hover:to-pink-700 transition duration-200 shadow-lg">
                        Ajouter la catégorie
                    </button>
                    <a href="index.php?action=dashboard" class="px-6 py-3 bg-slate-700 hover:bg-slate-600 text-white rounded-xl font-semibold transition duration-200">
                        Annuler
                    </a>
                </div>
            </form>

            <!-- Existing Categories -->
            <?php if (!empty($categories)): ?>
                <div class="mt-8 pt-6 border-t border-slate-700">
                    <h3 class="text-lg font-semibold text-white mb-4">Catégories existantes</h3>
                    <div class="space-y-2 max-h-40 overflow-y-auto">
                        <?php foreach ($categories as $category): ?>
                            <div class="bg-slate-700 bg-opacity-50 rounded-lg px-3 py-2 text-slate-300">
                                <?php echo htmlspecialchars($category->getName()); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
