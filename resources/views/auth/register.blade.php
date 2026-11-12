<x-guest-layout>
    <div class="ac-form-heading">
        <span class="ac-form-kicker">SÉ PARTE DEL CAMBIO</span>
        <h2>Crea tu cuenta</h2>
        <p>Únete a AlertaCívica y ayuda a mejorar tu comunidad.</p>
    </div>
    <form method="POST" action="{{ route('register') }}" class="ac-auth-form">
        @csrf
        <div>
            <x-input-label for="name" value="Nombre completo" />
            <x-text-input id="name" class="block mt-2 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="¿Cómo te llamas?" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>
        <div class="mt-4">
            <x-input-label for="email" value="Correo electrónico" />
            <x-text-input id="email" class="block mt-2 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nombre@correo.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div class="mt-4">
            <x-input-label for="password" value="Contraseña" />
            <x-text-input id="password" class="block mt-2 w-full" type="password" name="password" required autocomplete="new-password" placeholder="Crea una contraseña segura" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Confirmar contraseña" />
            <x-text-input id="password_confirmation" class="block mt-2 w-full" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Repite tu contraseña" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>
        <button type="submit" class="ac-submit-button mt-6">Crear mi cuenta <span>→</span></button>
    </form>
    <div class="ac-auth-switch">¿Ya tienes una cuenta? <a href="{{ route('login') }}">Inicia sesión</a></div>
    <a href="{{ route('home') }}" class="ac-back-home">← Volver al inicio</a>
</x-guest-layout>
