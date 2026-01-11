<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wallet - Gérer le Budget</title>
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
                <h1 class="text-2xl font-bold text-white">Gérer le Budget</h1>
            </div>

            <?php if (isset($_SESSION['budget_error'])): ?>
                <div class="mb-6 p-3 bg-red-500 bg-opacity-20 border border-red-500 rounded-lg">
                    <p class="text-red-400 text-sm"><?php echo htmlspecialchars($_SESSION['budget_error']); unset($_SESSION['budget_error']); ?></p>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['budget_success'])): ?>
                <div class="mb-6 p-3 bg-green-500 bg-opacity-20 border border-green-500 rounded-lg">
                    <p class="text-green-400 text-sm"><?php echo htmlspecialchars($_SESSION['budget_success']); unset($_SESSION['budget_success']); ?></p>
                </div>
            <?php endif; ?>

            <form action="index.php?action=manage-budget" method="POST" class="space-y-5">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token ?? ''); ?>">
              
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Budget Mensuel (€)</label>
                    <input 
                        type="number" 
                        name="monthly_budget" 
                        placeholder="0.00" 
                        step="0.01"
                        min="0.01"
                        value="<?php echo htmlspecialchars($currentWallet ? number_format($currentWallet->getBudget(), 2, '.', '') : ''); ?>"
                        class="w-full px-4 py-3 bg-slate-700 bg-opacity-50 border border-slate-600 rounded-xl text-white placeholder-slate-400 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition" 
                        required
                        autocomplete="off"
                    >
                    <p class="mt-2 text-xs text-slate-400">Définissez votre budget mensuel pour suivre vos dépenses</p>
                </div>

                <?php if ($currentWallet): ?>
                    <div class="bg-slate-700 bg-opacity-50 rounded-xl p-4">
                        <h3 class="text-white font-medium mb-2">Budget Actuel</h3>
                        <p class="text-2xl font-bold text-purple-400">€<?php echo number_format($currentWallet->getBudget(), 2, ',', ' '); ?></p>
                        <p class="text-sm text-slate-400 mt-1">Mois: <?php echo date('F Y', strtotime($currentWallet->getMonth() . '-01')); ?></p>
                    </div>
                <?php endif; ?>
                
                <div class="flex space-x-3">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-purple-600 to-pink-600 text-white py-3 rounded-xl font-semibold hover:from-purple-700 hover:to-pink-700 transition duration-200 shadow-lg">
                        Mettre à jour le budget
                    </button>
                    <a href="index.php?action=dashboard" class="px-6 py-3 bg-slate-700 hover:bg-slate-600 text-white rounded-xl font-semibold transition duration-200">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
