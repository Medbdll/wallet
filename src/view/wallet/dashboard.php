<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wallet - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-white">Bienvenue dans votre Wallet, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
            <div class="flex space-x-3">
                <a href="index.php?action=add-expense" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-xl transition font-semibold shadow-lg flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Ajouter une dépense
                </a>
                <a href="index.php?action=add-auto-expense" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl transition font-semibold shadow-lg flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Dépense auto
                </a>
                <a href="index.php?action=add-category" class="bg-slate-700 hover:bg-slate-600 text-white px-6 py-3 rounded-xl transition font-semibold shadow-lg flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    Catégorie
                </a>
                <a href="index.php?action=logout" class="bg-red-600 hover:bg-red-700 text-white px-4 py-3 rounded-xl transition">Déconnexion</a>
            </div>
        </div>

        <?php if (isset($_SESSION['expense_success'])): ?>
            <div class="mb-6 p-4 bg-green-500 bg-opacity-20 border border-green-500 rounded-lg">
                <p class="text-green-400"><?php echo htmlspecialchars($_SESSION['expense_success']); unset($_SESSION['expense_success']); ?></p>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['expense_error'])): ?>
            <div class="mb-6 p-4 bg-red-500 bg-opacity-20 border border-red-500 rounded-lg">
                <p class="text-red-400"><?php echo htmlspecialchars($_SESSION['expense_error']); unset($_SESSION['expense_error']); ?></p>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['category_success'])): ?>
            <div class="mb-6 p-4 bg-green-500 bg-opacity-20 border border-green-500 rounded-lg">
                <p class="text-green-400"><?php echo htmlspecialchars($_SESSION['category_success']); unset($_SESSION['category_success']); ?></p>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['category_error'])): ?>
            <div class="mb-6 p-4 bg-red-500 bg-opacity-20 border border-red-500 rounded-lg">
                <p class="text-red-400"><?php echo htmlspecialchars($_SESSION['category_error']); unset($_SESSION['category_error']); ?></p>
            </div>
        <?php endif; ?>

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
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-slate-800 bg-opacity-50 backdrop-blur-lg rounded-3xl p-6 border border-slate-700">
                <h2 class="text-xl font-semibold text-white mb-4">Budget Mensuel</h2>
                <p class="text-3xl font-bold text-purple-400">€<?php echo number_format($monthlyBudget, 2, ',', ' '); ?></p>
                <p class="text-sm text-slate-400 mt-2"><?php echo date('F Y'); ?></p>
            </div>
            
            <div class="bg-slate-800 bg-opacity-50 backdrop-blur-lg rounded-3xl p-6 border border-slate-700">
                <h2 class="text-xl font-semibold text-white mb-4">Total Dépenses</h2>
                <p class="text-3xl font-bold text-red-400">€<?php echo number_format($totalExpenses, 2, ',', ' '); ?></p>
                <p class="text-sm text-slate-400 mt-2"><?php echo count($expenses); ?> transactions</p>
            </div>
            
            <div class="bg-slate-800 bg-opacity-50 backdrop-blur-lg rounded-3xl p-6 border border-slate-700">
                <h2 class="text-xl font-semibold text-white mb-4">Solde Restant</h2>
                <p class="text-3xl font-bold <?php echo $remainingBalance >= 0 ? 'text-green-400' : 'text-red-400'; ?>">
                    €<?php echo number_format($remainingBalance, 2, ',', ' '); ?>
                </p>
                <p class="text-sm text-slate-400 mt-2"><?php echo $remainingBalance >= 0 ? 'Disponible' : 'Dépassement'; ?></p>
            </div>

            <div class="bg-slate-800 bg-opacity-50 backdrop-blur-lg rounded-3xl p-6 border border-slate-700">
                <h2 class="text-xl font-semibold text-white mb-4">Utilisation</h2>
                <p class="text-2xl font-bold <?php echo $budgetUtilization <= 80 ? 'text-green-400' : ($budgetUtilization <= 100 ? 'text-yellow-400' : 'text-red-400'); ?>">
                    <?php echo number_format($budgetUtilization, 1); ?>%
                </p>
                <div class="mt-2 bg-slate-700 bg-opacity-50 rounded-full h-2 overflow-hidden">
                    <div class="h-full <?php echo $budgetUtilization <= 80 ? 'bg-green-500' : ($budgetUtilization <= 100 ? 'bg-yellow-500' : 'bg-red-500'); ?>" 
                         style="width: <?php echo min($budgetUtilization, 100); ?>%"></div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-slate-800 bg-opacity-50 backdrop-blur-lg rounded-3xl p-6 border border-slate-700">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-semibold text-white">Dépenses Récentes</h2>
                        <a href="index.php?action=add-expense" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition text-sm">
                            + Ajouter une dépense
                        </a>
                    </div>
                    
                    <?php if (empty($expenses)): ?>
                        <p class="text-gray-400 text-center py-8">Aucune dépense enregistrée</p>
                    <?php else: ?>
                        <div class="space-y-3">
                            <?php foreach ($expenses as $expense): ?>
                                <div class="bg-slate-700 bg-opacity-50 rounded-xl p-4 flex justify-between items-center">
                                    <div class="flex-1">
                                        <h3 class="text-white font-medium"><?php echo htmlspecialchars($expense->getTitle()); ?></h3>
                                        <p class="text-slate-400 text-sm"><?php echo htmlspecialchars($expense->category_name ?? 'Non catégorisé'); ?> • <?php echo date('d/m/Y', strtotime($expense->getDate())); ?></p>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <span class="text-red-400 font-bold">-€<?php echo number_format($expense->getAmount(), 2, ',', ' '); ?></span>
                                        <a href="index.php?action=delete-expense&id=<?php echo $expense->getId(); ?>" 
                                           onclick="return confirm('Supprimer cette dépense?')" 
                                           class="text-red-500 hover:text-red-400 transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

              
            </div>

            <div class="space-y-6">
                <div class="bg-slate-800 bg-opacity-50 backdrop-blur-lg rounded-3xl p-6 border border-slate-700">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-semibold text-white">Catégories</h2>
                        <a href="index.php?action=add-category" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition text-sm">
                            + Ajouter
                        </a>
                    </div>
                    
                    <?php if (empty($categories)): ?>
                        <p class="text-gray-400 text-center py-8">Aucune catégorie</p>
                    <?php else: ?>
                        <div class="space-y-3">
                            <?php foreach ($categories as $category): ?>
                                <div class="bg-slate-700 bg-opacity-50 rounded-xl p-4 flex justify-between items-center">
                                    <div>
                                        <h3 class="text-white font-medium"><?php echo htmlspecialchars($category->getName()); ?></h3>
                                        <p class="text-slate-400 text-sm">
                                            €<?php echo number_format($categoryTotals[$category->getId()]['total'] ?? 0, 2, ',', ' '); ?>
                                        </p>
                                    </div>
                                    <a href="index.php?action=delete-category&id=<?php echo $category->getId(); ?>" 
                                       onclick="return confirm('Supprimer cette catégorie?')" 
                                       class="text-red-500 hover:text-red-400 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="bg-slate-800 bg-opacity-50 backdrop-blur-lg rounded-3xl p-6 border border-slate-700">
                    <h2 class="text-xl font-semibold text-white mb-4">Actions Rapides</h2>
                    <div class="space-y-3">
                        <a href="index.php?action=add-expense" class="block w-full bg-purple-600 hover:bg-purple-700 text-white px-4 py-3 rounded-xl transition text-center">
                            + Nouvelle Dépense
                        </a>
                        <a href="index.php?action=add-category" class="block w-full bg-slate-700 hover:bg-slate-600 text-white px-4 py-3 rounded-xl transition text-center">
                            + Nouvelle Catégorie
                        </a>
                        <a href="index.php?action=manage-budget" class="block w-full bg-gradient-to-r from-green-600 to-teal-600 hover:from-green-700 hover:to-teal-700 text-white px-4 py-3 rounded-xl transition text-center">
                            💰 Gérer le Budget
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($categoryTotals)): ?>
        <script>
            const ctx = document.getElementById('categoryChart').getContext('2d');
            const categoryData = <?php echo json_encode(array_values($categoryTotals)); ?>;
            
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: categoryData.map(item => item.name),
                    datasets: [{
                        data: categoryData.map(item => item.total),
                        backgroundColor: [
                            '#8B5CF6',
                            '#EC4899',
                            '#10B981',
                            '#F59E0B',
                            '#EF4444',
                            '#3B82F6',
                            '#14B8A6'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#E2E8F0',
                                padding: 15
                            }
                        }
                    }
                }
            });
        </script>
    <?php endif; ?>
</body>
</html>