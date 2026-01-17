<x-guest-layout>
    <div class="text-center mb-10">
        <h2 class="font-serif text-3xl mb-2 italic">Ingresar al Studio</h2>
        <p class="text-xs opacity-60 uppercase tracking-widest font-bold">Bienvenida, es momento de brillar</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="space-y-2">
            <label for="email" class="text-[10px] font-bold uppercase tracking-widest opacity-60 ml-4">Tu Correo Electrónico</label>
            <input id="email" class="block w-full bg-white/50 border-brand-gold/10 focus:border-brand-gold focus:ring-brand-gold/20 rounded-full px-6 py-4 text-sm transition-all shadow-sm" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="ejemplo@estudio.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-6 space-y-2">
            <label for="password" class="text-[10px] font-bold uppercase tracking-widest opacity-60 ml-4">Contraseña de acceso</label>
            <input id="password" class="block w-full bg-white/50 border-brand-gold/10 focus:border-brand-gold focus:ring-brand-gold/20 rounded-full px-6 py-4 text-sm transition-all shadow-sm"
                type="password"
                name="password"
                required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Pass -->
        <div class="flex flex-wrap items-center justify-between gap-y-4 mt-8 px-2">
            <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                <input id="remember_me" type="checkbox" class="rounded-full border-brand-gold/20 text-[#DAAD29] shadow-sm focus:ring-[#DAAD29]/20" name="remember">
                <span class="ms-2 text-[10px] opacity-60 font-bold uppercase tracking-widest group-hover:opacity-100 transition-opacity">{{ __('Recordarme') }}</span>
            </label>

            @if (Route::has('password.request'))
            <a class="text-[10px] font-bold uppercase tracking-widest text-[#DAAD29] hover:text-[#3E350E] transition-colors" href="{{ route('password.request') }}">
                {{ __('¿Olvidaste tu contraseña?') }}
            </a>
            @endif
        </div>

        <div class="mt-10 space-y-4">
            <button type="submit" class="w-full bg-[#3E350E] text-white font-bold uppercase tracking-[0.3em] text-xs py-5 rounded-full hover:bg-[#DAAD29] hover:shadow-2xl hover:shadow-brand-gold/40 transition-all duration-500 transform active:scale-95">
                {{ __('Entrar al Área de Alumnas') }}
            </button>

            <a href="{{ route('lms.dashboard') }}" class="block w-full text-center bg-white/50 border border-brand-gold/20 text-[#3E350E] font-bold uppercase tracking-[0.3em] text-xs py-5 rounded-full hover:bg-white hover:border-brand-gold transition-all duration-500 transform active:scale-95">
                Ingresar como Invitada
            </a>

            <div class="pt-4 flex justify-center">
                <a href="{{ route('admin.bypass') }}" class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#3E350E]/40 hover:text-[#DAAD29] transition-colors border-b border-transparent hover:border-[#DAAD29] pb-1">
                    Ingresar como Admin
                </a>
            </div>
        </div>
    </form>
</x-guest-layout>