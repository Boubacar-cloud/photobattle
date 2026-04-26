<nav x-data="{ open: false }" class="bg-white border-b shadow-sm">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <!-- 🔷 LOGO -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="text-xl font-bold text-gray-800">
                    <i class="bi bi-camera-fill text-primary me-1"></i>
                    PhotoBattle
                </a>
            </div>

            <!-- 🖥️ MENU VERSION ORDINATEUR -->
            <div class="hidden sm:flex sm:items-center space-x-5">

                <!-- Accueil -->
                <a href="{{ route('home') }}"
                   class="text-gray-700 hover:text-primary transition">
                    <i class="bi bi-house-door-fill me-1"></i>
                    Accueil
                </a>

                <!-- Profil -->
                <a href="{{ route('profile.edit') }}"
                   class="text-gray-700 hover:text-primary transition">
                    <i class="bi bi-person-circle me-1"></i>
                    Profil
                </a>

                <!-- 👤 Informations utilisateur -->
                <div class="flex items-center space-x-3">

                    <span class="text-gray-600 fw-semibold">
                        {{ Auth::user()->name }}
                    </span>

                    <!-- 🔒 Bouton de déconnexion sécurisé (POST obligatoire) -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>

                </div>

            </div>

            <!-- 📱 Bouton menu mobile -->
            <div class="sm:hidden">
                <button @click="open = !open"
                        class="text-gray-700 text-2xl">
                    <i class="bi bi-list"></i>
                </button>
            </div>

        </div>
    </div>

    <!-- 📱 MENU VERSION MOBILE -->
    <div x-show="open" class="sm:hidden px-4 pb-4 space-y-2">

        <!-- Accueil -->
        <a href="{{ route('home') }}"
           class="block py-2 text-gray-700">
            <i class="bi bi-house-door-fill me-1"></i>
            Accueil
        </a>

        <!-- Profil -->
        <a href="{{ route('profile.edit') }}"
           class="block py-2 text-gray-700">
            <i class="bi bi-person-circle me-1"></i>
            Profil
        </a>

        <!-- Séparation -->
        <div class="border-t pt-2">

            <!-- Nom utilisateur -->
            <div class="text-gray-600 mb-2">
                {{ Auth::user()->name }}
            </div>

            <!-- 🔒 Déconnexion version mobile -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full text-start text-red-500">
                    <i class="bi bi-box-arrow-right me-1"></i>
                    Déconnexion
                </button>
            </form>

        </div>

    </div>

</nav>