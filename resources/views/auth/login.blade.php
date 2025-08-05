@extends('layouts.guest')

@section('title', 'Connexion')

@section('content')
<h3 class="text-center mb-4">
    <i class="fas fa-sign-in-alt me-2"></i>Connexion
</h3>

<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="mb-3">
        <label for="email" class="form-label">
            <i class="fas fa-envelope me-2"></i>Adresse email
        </label>
        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
               name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
        @error('email')
            <div class="invalid-feedback">
                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">
            <i class="fas fa-lock me-2"></i>Mot de passe
        </label>
        <div class="input-group">
            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                   name="password" required autocomplete="current-password">
            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                <i class="fas fa-eye"></i>
            </button>
        </div>
        @error('password')
            <div class="invalid-feedback">
                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember">
                <i class="fas fa-check-square me-2"></i>Se souvenir de moi
            </label>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">
        <i class="fas fa-sign-in-alt me-2"></i>Se connecter
    </button>

    <div class="text-center mt-3">
        @if (Route::has('password.request'))
            <a class="btn btn-link" href="{{ route('password.request') }}">
                <i class="fas fa-key me-2"></i>Mot de passe oublié ?
            </a>
        @endif
    </div>

    <div class="divider">
        <span>ou</span>
    </div>

    <div class="text-center">
        <p class="text-muted mb-3">Pas encore de compte ?</p>
        <a href="{{ route('register') }}" class="btn btn-outline-primary">
            <i class="fas fa-user-plus me-2"></i>Créer un compte
        </a>
    </div>
</form>

<script>
document.getElementById('togglePassword').addEventListener('click', function() {
    const password = document.getElementById('password');
    const icon = this.querySelector('i');
    
    if (password.type === 'password') {
        password.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        password.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
});
</script>
@endsection
