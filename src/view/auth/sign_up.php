<?php
use Wallet\Model\Security;

// CSRF token should already be generated in controller
// $csrf_token is passed from controller
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wallet - Inscription</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 min-h-screen flex items-center justify-center p-4">
   
    <div class="w-full max-w-md">
        <div class="bg-slate-800 bg-opacity-50 backdrop-blur-lg rounded-3xl shadow-2xl p-8 border border-slate-700">
            <!-- Logo/Icon -->
            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                </div>
            </div>

            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-white mb-2">Créer votre Wallet</h1>
                <p class="text-slate-400">Commencez à gérer vos finances en toute sécurité</p>
                
                <?php if (isset($_SESSION['register_error'])): ?>
                    <div class="mt-4 p-3 bg-red-500 bg-opacity-20 border border-red-500 rounded-lg">
                        <p class="text-red-400 text-sm"><?php echo htmlspecialchars($_SESSION['register_error']); unset($_SESSION['register_error']); ?></p>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['register_success'])): ?>
                    <div class="mt-4 p-3 bg-green-500 bg-opacity-20 border border-green-500 rounded-lg">
                        <p class="text-green-400 text-sm"><?php echo htmlspecialchars($_SESSION['register_success']); unset($_SESSION['register_success']); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <form action="/wallet/register/process" method="post" class="space-y-5" id="registerForm">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token ?? ''); ?>">
              
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Nom Complet</label>
                    <input 
                        type="text" 
                        name="name" 
                        placeholder="Jean Dupont" 
                        class="w-full px-4 py-3 bg-slate-700 bg-opacity-50 border border-slate-600 rounded-xl text-white placeholder-slate-400 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition" 
                        required
                        autocomplete="name"
                    >
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Adresse Email</label>
                    <input 
                        type="email" 
                        name="email" 
                        placeholder="vous@exemple.com" 
                        class="w-full px-4 py-3 bg-slate-700 bg-opacity-50 border border-slate-600 rounded-xl text-white placeholder-slate-400 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition" 
                        required
                        autocomplete="email"
                    >
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Mot de passe</label>
                    <input 
                        type="password" 
                        name="password" 
                        id="password"
                        placeholder="••••••••" 
                        class="w-full px-4 py-3 bg-slate-700 bg-opacity-50 border border-slate-600 rounded-xl text-white placeholder-slate-400 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition" 
                        required 
                        minlength="8"
                        autocomplete="new-password"
                    >
                    <p class="mt-1 text-xs text-slate-400">Doit contenir au moins 8 caractères</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Confirmer le mot de passe</label>
                    <input 
                        type="password" 
                        name="confirm_password" 
                        id="confirmPassword"
                        placeholder="••••••••" 
                        class="w-full px-4 py-3 bg-slate-700 bg-opacity-50 border border-slate-600 rounded-xl text-white placeholder-slate-400 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition" 
                        required
                        autocomplete="new-password"
                    >
                    <p id="passwordError" class="mt-1 text-xs text-red-400 hidden">Les mots de passe ne correspondent pas</p>
                </div>
                
                <div class="flex items-start">
                    <input 
                        type="checkbox" 
                        name="terms" 
                        id="terms"
                        class="w-4 h-4 mt-1 text-purple-600 bg-slate-700 border-slate-600 rounded focus:ring-purple-500" 
                        required
                    >
                    <label for="terms" class="ml-2 text-sm text-slate-300">
                        J'accepte les <a href="/wallet/terms" class="text-purple-400 hover:text-purple-300 transition">Conditions d'utilisation</a> et la <a href="/wallet/privacy" class="text-purple-400 hover:text-purple-300 transition">Politique de confidentialité</a>
                    </label>
                </div>
                
                <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white py-3 rounded-xl font-semibold hover:from-purple-700 hover:to-pink-700 transition duration-200 shadow-lg">
                    Créer un Wallet
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <p class="text-slate-400">Vous avez déjà un compte ? 
                    <a href="/wallet/login" class="text-purple-400 hover:text-purple-300 font-semibold transition">Se connecter</a>
                </p>
            </div>
            
            <!-- Security Badge -->
            <div class="mt-8 pt-6 border-t border-slate-700">
                <div class="flex items-center justify-center space-x-2 text-slate-400 text-xs">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                    </svg>
                    <span>Sécurisé avec chiffrement 256 bits</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Client-side password validation
        const form = document.getElementById('registerForm');
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirmPassword');
        const passwordError = document.getElementById('passwordError');

        confirmPassword.addEventListener('input', function() {
            if (password.value !== confirmPassword.value) {
                passwordError.classList.remove('hidden');
                confirmPassword.setCustomValidity('Les mots de passe ne correspondent pas');
            } else {
                passwordError.classList.add('hidden');
                confirmPassword.setCustomValidity('');
            }
        });

        form.addEventListener('submit', function(e) {
            if (password.value !== confirmPassword.value) {
                e.preventDefault();
                passwordError.classList.remove('hidden');
            }
        });
    </script>

</body>
</html>