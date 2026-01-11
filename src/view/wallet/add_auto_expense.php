<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une dépense automatique - Wallet</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-md mx-auto">
            <div class="bg-slate-800 bg-opacity-50 backdrop-blur-lg rounded-3xl p-8 border border-slate-700">
                <h1 class="text-2xl font-bold text-white mb-6">Ajouter une dépense automatique</h1>
                
                <?php if (isset($_SESSION['auto_expense_success'])): ?>
                    <div class="mb-6 p-4 bg-green-500 bg-opacity-20 border border-green-500 rounded-lg">
                        <p class="text-green-400"><?php echo htmlspecialchars($_SESSION['auto_expense_success']); unset($_SESSION['auto_expense_success']); ?></p>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['auto_expense_error'])): ?>
                    <div class="mb-6 p-4 bg-red-500 bg-opacity-20 border border-red-500 rounded-lg">
                        <p class="text-red-400"><?php echo htmlspecialchars($_SESSION['auto_expense_error']); unset($_SESSION['auto_expense_error']); ?></p>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-6">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                    
                    <div>
                        <label for="title" class="block text-sm font-medium text-slate-300 mb-2">Titre de la dépense</label>
                        <input type="text" id="title" name="title" required
                               class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-xl text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                               placeholder="Ex: Loyer, Abonnement Netflix...">
                    </div>

                    <div>
                        <label for="amount" class="block text-sm font-medium text-slate-300 mb-2">Montant (€)</label>
                        <input type="number" id="amount" name="amount" step="0.01" min="0.01" required
                               class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-xl text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                               placeholder="0.00">
                    </div>

                    <div>
                        <label for="category_id" class="block text-sm font-medium text-slate-300 mb-2">Catégorie</label>
                        <select id="category_id" name="category_id" required
                                class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">Sélectionner une catégorie</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category->getId(); ?>"><?php echo htmlspecialchars($category->getName()); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="day_of_month" class="block text-sm font-medium text-slate-300 mb-2">Jour du mois (1-31)</label>
                        <select id="day_of_month" name="day_of_month" required
                                class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <?php for ($i = 1; $i <= 31; $i++): ?>
                                <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="flex space-x-4">
                        <button type="submit" 
                                class="flex-1 bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 px-6 rounded-xl transition duration-200 shadow-lg">
                            Ajouter la dépense automatique
                        </button>
                        <a href="index.php?action=dashboard" 
                           class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-semibold py-3 px-6 rounded-xl transition duration-200 text-center">
                            Annuler
                        </a>
                    </div>
                </form>

                <div class="mt-6 p-4 bg-slate-700 bg-opacity-50 rounded-xl">
                    <p class="text-slate-300 text-sm">
                        <strong>💡 Info:</strong> Cette dépense sera automatiquement ajoutée chaque mois à la date spécifiée.
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
