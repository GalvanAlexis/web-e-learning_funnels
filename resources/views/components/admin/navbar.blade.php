<div x-data="{ userMenuOpen: false, notificationsOpen: false }" class="bg-[#EAE9E7] border-b border-[#DAAD29]/30 px-6 py-3 flex items-center justify-between sticky top-0 z-50">

    <!-- Left: Logo Section -->
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.dashboard') }}" class="flex flex-col">
            <span class="font-serif italic text-xl leading-none text-[#3E350E]">Agostina</span>
            <span class="font-serif uppercase text-lg tracking-[0.2em] leading-none text-[#DAAD29] font-bold">Selva</span>
        </a>

        <!-- R2 Status Indicator (Simulated) -->
        <div class="hidden lg:flex items-center gap-2 ml-6 px-3 py-1 bg-white/50 rounded-full border border-[#DAAD29]/10">
            <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
            <span class="text-[9px] uppercase font-bold tracking-widest text-[#3E350E]/60">R2 Cloudflare Active</span>
        </div>
    </div>

    <!-- Center: Search Bar (Minimalist) -->
    <div class="hidden md:flex flex-1 max-w-md mx-10">
        <div class="relative w-full group">
            <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-[#3E350E]/40 group-focus-within:text-[#DAAD29] transition-colors"></i>
            <input type="text"
                placeholder="Buscar alumnas, órdenes, cobros..."
                class="w-full bg-white/80 border-none rounded-full py-2.5 pl-12 pr-4 text-sm focus:ring-2 focus:ring-[#DAAD29] transition-all placeholder:text-[#3E350E]/30 text-[#3E350E] shadow-sm">
        </div>
    </div>

    <!-- Right: Actions & User -->
    <div class="flex items-center gap-3">

        <!-- Web Link -->
        <a href="/" target="_blank" class="hidden sm:flex items-center gap-2 px-4 py-2 rounded-full border border-[#3E350E]/20 text-[10px] font-bold uppercase tracking-widest text-[#3E350E] hover:bg-[#DAAD29] hover:text-white hover:border-[#DAAD29] transition-all">
            <span>Ir a la Web</span>
            <i class="bi bi-box-arrow-up-right"></i>
        </a>

        <!-- Notifications -->
        <div class="relative">
            <button @click="notificationsOpen = !notificationsOpen" class="w-10 h-10 rounded-full flex items-center justify-center text-[#3E350E] hover:bg-[#DAAD29]/10 transition-colors relative">
                <i class="bi bi-bell text-xl"></i>
                <span class="absolute top-2 right-2 w-2 h-2 bg-[#DAAD29] rounded-full border-2 border-[#EAE9E7]"></span>
            </button>

            <!-- Notifications Dropdown (Alpine) -->
            <div x-show="notificationsOpen" @click.away="notificationsOpen = false" x-cloak
                class="absolute right-0 mt-3 w-80 bg-white rounded-3xl shadow-2xl border border-[#DAAD29]/10 overflow-hidden animate-fade-in">
                <div class="p-4 border-b border-[#EAE9E7] flex justify-between items-center bg-[#EAE9E7]/30">
                    <span class="text-xs font-bold uppercase tracking-widest text-[#3E350E]">Notificaciones</span>
                    <span class="text-[10px] text-[#DAAD29] font-bold">2 nuevas</span>
                </div>
                <div class="max-h-64 overflow-y-auto">
                    <div class="p-4 border-b border-[#EAE9E7] hover:bg-[#EAE9E7]/20 transition-colors cursor-pointer">
                        <p class="text-[11px] text-[#3E350E] font-bold">Nueva venta vía Mercado Pago</p>
                        <p class="text-[10px] text-[#3E350E]/60 mt-1">Especialista en Uñas Pro - $45.000 ARS</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Profile Dropdown -->
        <div class="relative ml-2">
            <button @click="userMenuOpen = !userMenuOpen" class="flex items-center gap-3 p-1 rounded-full hover:bg-white/50 transition-all border border-transparent hover:border-[#DAAD29]/20">
                <div class="w-9 h-9 rounded-full overflow-hidden border-2 border-[#DAAD29]/30">
                    <img src="{{ asset('assets/media/logo.png') }}" class="w-full h-full object-cover">
                </div>
                <div class="hidden lg:flex flex-col text-left">
                    <span class="text-xs font-bold text-[#3E350E]">Agostina</span>
                    <span class="text-[9px] uppercase tracking-tighter text-[#DAAD29] font-bold">Studio Admin</span>
                </div>
                <i class="bi bi-chevron-down text-[10px] text-[#3E350E]/40 mr-2"></i>
            </button>

            <!-- User Menu (Alpine) -->
            <div x-show="userMenuOpen" @click.away="userMenuOpen = false" x-cloak
                class="absolute right-0 mt-3 w-64 bg-white rounded-3xl shadow-2xl border border-[#DAAD29]/10 overflow-hidden animate-fade-in">
                <div class="p-6 bg-[#EAE9E7]/30 border-b border-[#EAE9E7]">
                    <p class="text-xs font-bold text-[#3E350E]">Agostina Selva</p>
                    <p class="text-[10px] text-[#3E350E]/60 truncate">admin@agostinaselva.com</p>
                </div>
                <div class="py-2">
                    <a href="#" class="flex items-center gap-3 px-6 py-3 text-xs text-[#3E350E] hover:bg-[#EAE9E7]/30 hover:text-[#DAAD29] transition-all">
                        <i class="bi bi-gear"></i> Configuración del Estudio
                    </a>
                    <a href="#" class="flex items-center gap-3 px-6 py-3 text-xs text-[#3E350E] hover:bg-[#EAE9E7]/30 hover:text-[#DAAD29] transition-all">
                        <i class="bi bi-wallet2"></i> Gestión de Pagos
                    </a>
                    <div class="border-t border-[#EAE9E7] mt-2 pt-2">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="flex items-center gap-3 px-6 py-3 w-full text-left text-xs text-red-600 hover:bg-red-50 transition-all font-bold">
                                <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>