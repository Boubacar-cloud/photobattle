<x-guest-layout>

<div class="text-center mb-4">
    <h4 class="fw-bold">
        <i class="bi bi-box-arrow-in-right text-primary me-2"></i>
        Connexion
    </h4>
    <p class="text-muted">Accède à ton espace PhotoBattle</p>
</div>

<!-- MESSAGE SESSION -->
@if (session('status'))
    <div class="alert alert-success text-center">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('status') }}
    </div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf

    <!-- EMAIL -->
    <div class="mb-3">
        <label class="form-label">Adresse email</label>
        <div class="input-group">
            <span class="input-group-text">
                <i class="bi bi-envelope-fill"></i>
            </span>
            <input type="email" name="email" class="form-control" required autofocus>
        </div>

        @error('email')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
    </div>

    <!-- MOT DE PASSE -->
    <div class="mb-3">
        <label class="form-label">Mot de passe</label>
        <div class="input-group">
            <span class="input-group-text">
                <i class="bi bi-lock-fill"></i>
            </span>
            <input type="password" name="password" class="form-control" required>
        </div>

        @error('password')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
    </div>

    <!-- REMEMBER -->
    <div class="form-check mb-3">
        <input type="checkbox" name="remember" class="form-check-input" id="remember">
        <label class="form-check-label" for="remember">
            Se souvenir de moi
        </label>
    </div>

    <!-- ACTIONS -->
    <div class="d-flex justify-content-between align-items-center mb-3">

        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="text-decoration-none small">
                Mot de passe oublié ?
            </a>
        @endif

    </div>

    <!-- BOUTON -->
    <button class="btn btn-primary w-100 mb-3">
        <i class="bi bi-box-arrow-in-right me-2"></i>
        Se connecter
    </button>

    <!-- REGISTER -->
    <div class="text-center">
        <span class="text-muted">Pas encore de compte ?</span>
        <a href="{{ route('register') }}" class="text-decoration-none">
            S'inscrire
        </a>
    </div>

</form>

</x-guest-layout>