<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wallet - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-white">Welcome to your Wallet, <?php echo htmlspecialchars($_SESSION['user_nom']); ?>!</h1>
            <a href="/wallet/logout" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition">Logout</a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Placeholder cards for wallet features -->
            <div class="bg-slate-800 bg-opacity-50 backdrop-blur-lg rounded-3xl p-6 border border-slate-700">
                <h2 class="text-xl font-semibold text-white mb-4">Balance</h2>
                <p class="text-3xl font-bold text-green-400">$0.00</p>
            </div>
            
            <div class="bg-slate-800 bg-opacity-50 backdrop-blur-lg rounded-3xl p-6 border border-slate-700">
                <h2 class="text-xl font-semibold text-white mb-4">Transactions</h2>
                <p class="text-gray-400">No transactions yet</p>
            </div>
            
            <div class="bg-slate-800 bg-opacity-50 backdrop-blur-lg rounded-3xl p-6 border border-slate-700">
                <h2 class="text-xl font-semibold text-white mb-4">Categories</h2>
                <p class="text-gray-400">Manage your categories</p>
            </div>
        </div>
    </div>
</body>
</html>