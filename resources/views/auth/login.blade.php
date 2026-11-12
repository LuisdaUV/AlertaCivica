<x-guest-layout>
    <div class="ac-form-heading">
        <span class="ac-form-kicker">QUÉ BUENO TENERTE DE VUELTA</span>
        <h2>Inicia sesión</h2>
        <p>Ingresa a tu cuenta para gestionar tus reportes ciudadanos.</p>
    </div>
    <x-auth-session-status class="mb-4 ac-status-message" :status="session('status')" />
    <form method="POST" action="{{ route('login') }}" class="ac-auth-form">
        @csrf
        <div>
            <x-input-label for="email" value="Correo electrónico" />
            <x-text-input id="email" class="block mt-2 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nombre@correo.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div class="mt-5">
            <div class="flex items-center justify-between gap-3">
                <x-input-label for="password" value="Contraseña" />
                @if (Route::has('password.request'))
                    <a class="ac-text-link text-sm" href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
                @endif
            </div>
            <x-text-input id="password" class="block mt-2 w-full" type="password" name="password" required autocomplete="current-password" placeholder="Ingresa tu contraseña" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <label for="remember_me" class="ac-check-row mt-5">
            <input id="remember_me" type="checkbox" name="remember">
            <span>Recordar mi sesión</span>
        </label>
        <button type="submit" class="ac-submit-button">Entrar a mi cuenta <span>→</span></button>
    </form>
    <div class="ac-auth-switch">¿Todavía no tienes una cuenta? <a href="{{ route('register') }}">Regístrate gratis</a></div>
    <a href="{{ route('home') }}" class="ac-back-home">← Volver al inicio</a>
</x-guest-layout>
