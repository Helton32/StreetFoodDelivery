<x-guest-layout>
    <!-- En-tête de la page -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-serif font-bold text-blue-800 mb-2">Connexion</h1>
        <p class="text-gray-600">Accédez à votre compte StreetFood Gourmet</p>
    </div>

    <!-- Statut de Session -->
    @if (session('status'))
        <div class="bg-amber-50 border-2 border-amber-500 text-amber-700 p-4 mb-6 rounded-lg flex items-center" role="alert">
            <i class="fas fa-info-circle text-amber-500 mr-3"></i>
            <p>{{ session('status') }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="mb-6">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-envelope text-amber-600 mr-2"></i>Adresse email
            </label>
            <div class="relative">
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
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
        <div class="mb-6">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-lock text-amber-600 mr-2"></i>Mot de passe
            </label>
            <div class="relative">
                <input id="password" type="password" name="password" required autocomplete="current-password"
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
        </div>

        <!-- Se souvenir de moi -->
        <div class="flex items-center mb-6">
            <input id="remember_me" type="checkbox" name="remember" 
                class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
            <label for="remember_me" class="ml-2 text-sm text-gray-600">
                Se souvenir de moi
            </label>
        </div>

        <!-- Bouton de connexion -->
        <button type="submit" class="w-full bg-gradient-to-r from-blue-700 to-blue-500 hover:from-blue-800 hover:to-blue-600 text-white font-medium py-3 px-4 rounded-lg transition duration-300 flex items-center justify-center btn-hover-effect mb-6">
            <i class="fas fa-sign-in-alt mr-2"></i> Se connecter
        </button>

        <!-- Liens additionnels -->
        <div class="flex flex-col sm:flex-row items-center justify-between space-y-4 sm:space-y-0 mt-4">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-800 transition flex items-center">
                    <i class="fas fa-key mr-2 text-amber-600"></i> Mot de passe oublié?
                </a>
            @endif
            
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="text-sm text-blue-600 hover:text-blue-800 transition flex items-center">
                    <i class="fas fa-user-plus mr-2 text-amber-600"></i> Créer un compte
                </a>
            @endif
        </div>
    </form>

    <!-- Séparateur décoratif -->
    <div class="relative flex items-center mt-8 mb-6">
        <div class="flex-grow border-t border-gray-300"></div>
        <span class="flex-shrink mx-3 text-gray-500">ou</span>
        <div class="flex-grow border-t border-gray-300"></div>
    </div>

    <!-- Options de connexion alternatives (fictives) -->
    <div class="flex flex-col space-y-3">
        <button type="button" class="w-full bg-white border border-gray-300 text-gray-700 font-medium py-3 px-4 rounded-lg hover:bg-gray-50 transition duration-300 flex items-center justify-center">
            <i class="fab fa-google text-red-500 mr-2"></i> Continuer avec Google
        </button>
        <button type="button" class="w-full bg-blue-600 border border-blue-700 text-white font-medium py-3 px-4 rounded-lg hover:bg-blue-700 transition duration-300 flex items-center justify-center">
            <i class="fab fa-facebook-f mr-2"></i> Continuer avec Facebook
        </button>
    </div>
</x-guest-layout>