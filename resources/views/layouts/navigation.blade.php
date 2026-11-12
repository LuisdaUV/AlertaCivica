<nav x-data="{ open: false }" class="ac-navbar">
    <div class="mx-auto flex h-[76px] max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-10">
            <a href="{{ route('home') }}" class="ac-nav-brand"><span class="ac-brand-mark">AC</span><span>Alerta<span>Cívica</span></span></a>
            <div class="hidden items-center gap-2 sm:flex">
                <a href="{{ route('dashboard') }}" class="ac-nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">Panel principal</a>
                <a href="{{ route('solicitudes.index') }}" class="ac-nav-link {{ request()->routeIs('solicitudes.*') ? 'is-active' : '' }}">Mis solicitudes</a>
            </div>
        </div>
        <div class="hidden items-center gap-4 sm:flex">
            <div class="ac-user-chip"><span class="ac-user-avatar">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span><span>{{ Auth::user()->name }}</span></div>
            <div x-data="{ menu: false }" class="relative">
                <button @click="menu = !menu" @click.outside="menu = false" class="ac-menu-button" aria-label="Abrir menú de usuario">⌄</button>
                <div x-show="menu" x-transition class="ac-user-menu" style="display:none">
                    <a href="{{ route('profile.edit') }}">Mi perfil</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Cerrar sesión</button></form>
                </div>
            </div>
        </div>
        <button @click="open = !open" class="ac-mobile-toggle sm:hidden" aria-label="Abrir navegación"><span x-show="!open">☰</span><span x-show="open">✕</span></button>
    </div>
    <div x-show="open" x-transition class="ac-mobile-menu sm:hidden" style="display:none">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}">Panel principal</a>
        <a href="{{ route('solicitudes.index') }}" class="{{ request()->routeIs('solicitudes.*') ? 'is-active' : '' }}">Mis solicitudes</a>
        <a href="{{ route('profile.edit') }}">Mi perfil</a>
        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Cerrar sesión</button></form>
    </div>
</nav>
