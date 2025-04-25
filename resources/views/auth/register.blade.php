<x-guest-layout>
    <!-- En-tête de la page -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-serif font-bold text-blue-800 mb-2">Créer un compte</h1>
        <p class="text-gray-600">Rejoignez la communauté StreetFood Gourmet</p>
    </div>
    
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Nom -->
        <div class="mb-5">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-user text-amber-600 mr-2"></i>Nom complet
            </label>
            <div class="relative">
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white/70"
                    placeholder="Jean Dupont">
                @error('name')
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                    </div>
                @enderror
            </div>
            @error('name')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div class="mb-5">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-envelope text-amber-600 mr-2"></i>Adresse email
            </label>
            <div class="relative">
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white/70"
                    placeholder="votre@email.com">
                @error('email')
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                    </div>
                @enderror
            </div>
            @error('email')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Mot de passe -->
        <div class="mb-5">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-lock text-amber-600 mr-2"></i>Mot de passe
            </label>
            <div class="relative">
                <input id="password" type="password" name="password" required autocomplete="new-password"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white/70"
                    placeholder="••••••••">
                @error('password')
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                    </div>
                @enderror
            </div>
            @error('password')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
            <p class="mt-1 text-xs text-gray-500"><i class="fas fa-info-circle mr-1"></i> Minimum 8 caractères</p>
        </div>

        <!-- Confirmation du mot de passe -->
        <div class="mb-6">
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-check-circle text-amber-600 mr-2"></i>Confirmer le mot de passe
            </label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white/70"
                placeholder="••••••••">
        </div>

        <!-- Conditions d'utilisation -->
        <div class="flex items-start mb-6">
            <div class="flex items-center h-5">
                <input id="terms" type="checkbox" name="terms" 
                    class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
            </div>
            <label for="terms" class="ml-2 text-sm text-gray-600">
                J'accepte les <a href="#" class="text-blue-600 hover:underline">conditions d'utilisation</a> et la <a href="#" class="text-blue-600 hover:underline">politique de confidentialité</a>
            </label>
        </div>

        <!-- Bouton d'inscription -->
        <button type="submit" class="w-full bg-gradient-to-r from-blue-700 to-blue-500 hover:from-blue-800 hover:to-blue-600 text-white font-medium py-3 px-4 rounded-lg transition duration-300 flex items-center justify-center btn-hover-effect mb-6">
            <i class="fas fa-user-plus mr-2"></i> S'inscrire
        </button>

        <!-- Lien vers connexion -->
        <div class="text-center mt-4">
            <p class="text-sm text-gray-600">
                Déjà inscrit? 
                <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 transition font-medium">
                    Se connecter <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </p>
        </div>
    </form>

    <!-- Séparateur décoratif -->
    <div class="relative flex items-center mt-8 mb-6">
        <div class="flex-grow border-t border-gray-300"></div>
        <span class="flex-shrink mx-3 text-gray-500">ou</span>
        <div class="flex-grow border-t border-gray-300"></div>
    </div>

    <!-- Options d'inscription alternatives (fictives) -->
    <div class="flex flex-col space-y-3">
        <button type="button" class="w-full bg-white border border-gray-300 text-gray-700 font-medium py-3 px-4 rounded-lg hover:bg-gray-50 transition duration-300 flex items-center justify-center">
            <i class="fab fa-google text-red-500 mr-2"></i> S'inscrire avec Google
        </button>
        <button type="button" class="w-full bg-blue-600 border border-blue-700 text-white font-medium py-3 px-4 rounded-lg hover:bg-blue-700 transition duration-300 flex items-center justify-center">
            <i class="fab fa-facebook-f mr-2"></i> S'inscrire avec Facebook
        </button>
    </div>
</x-guest-layout>