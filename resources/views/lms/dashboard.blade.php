<x-lms-layout>
    <div x-data="{ mobileMenuOpen: false }" class="bg-[#EAE9E7] min-h-screen font-sans text-[#3E350E]">
        <!-- Premium Student Navigation -->
        <nav class="bg-white/80 backdrop-blur-md border-b border-[#DAAD29]/10 sticky top-0 z-[100]">
            <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <img src="{{ asset('assets/media/logo.png') }}" alt="Logo" class="w-10 h-10 rounded-full object-cover">
                    <span class="font-serif text-lg font-bold tracking-tighter uppercase sm:block hidden">Agostina Selva Studio</span>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-10 text-[11px] font-bold uppercase tracking-widest">
                    <a href="#" class="text-[#DAAD29]">Mis Cursos</a>
                    <a href="{{ route('profile.edit') }}" class="hover:text-[#DAAD29] transition-colors">Mi Perfil</a>
                    <a href="https://wa.me/5491168218169" target="_blank" class="hover:text-[#DAAD29] transition-colors">Soporte</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="opacity-40 hover:opacity-100 transition-opacity">Cerrar Sesión</button>
                    </form>
                </div>

                <!-- Mobile Hamburger -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-[#3E350E] text-2xl">
                    <i :class="mobileMenuOpen ? 'bi bi-x' : 'bi bi-list'"></i>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div x-show="mobileMenuOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-4"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-4"
                style="display: none;"
                class="md:hidden bg-white border-b border-[#DAAD29]/10 p-8 flex flex-col gap-6 text-[12px] font-bold uppercase tracking-widest shadow-xl">
                <a href="#" class="text-[#DAAD29]">Mis Cursos</a>
                <a href="{{ route('profile.edit') }}">Mi Perfil</a>
                <a href="https://wa.me/5491168218169" target="_blank">Soporte</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-left w-full opacity-40">Cerrar Sesión</button>
                </form>
            </div>
        </nav>

        <div class="max-w-7xl mx-auto px-6 py-16">
            <div class="flex flex-col lg:flex-row gap-16">
                <!-- Main Content -->
                <div class="lg:w-3/4">
                    <!-- Welcome Header -->
                    <header class="mb-16">
                        <span class="text-[#DAAD29] text-xs font-bold uppercase tracking-[0.3em] mb-4 block">Área de Alumnas</span>
                        <h1 class="text-5xl md:text-6xl font-serif text-[#3E350E] mb-6">Bienvenida, {{ Auth::check() ? Auth::user()->name : 'Invitada' }}</h1>
                        <p class="text-lg text-[#3E350E]/60 italic font-light max-w-2xl">
                            "La belleza comienza en el momento en que decides ser tú misma. Tu próxima obra maestra está a un clic de distancia."
                        </p>
                    </header>

                    <!-- Course Grid -->
                    <div class="grid md:grid-cols-2 gap-10">
                        @forelse ($enrollments as $enrollment)
                        @php
                        $course = $enrollment->course;
                        $firstLesson = $course->modules()->first()?->lessons()->first();
                        @endphp
                        <!-- Dynamic Course Card -->
                        <div class="group bg-white rounded-[2.5rem] overflow-hidden border border-[#DAAD29]/5 hover:border-[#DAAD29]/20 shadow-sm hover:shadow-2xl transition-all duration-500">
                            <div class="relative aspect-video overflow-hidden">
                                <img src="{{ $course->image_path }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                                <div class="absolute bottom-6 left-6 text-white">
                                    <span class="text-[10px] font-bold uppercase tracking-widest text-[#DAAD29] mb-1 block">Curso Inscrito</span>
                                    <h3 class="text-2xl font-serif">{{ $course->title }}</h3>
                                </div>
                            </div>
                            <div class="p-8">
                                <div class="mb-8">
                                    <div class="flex justify-between text-[11px] font-bold uppercase tracking-widest mb-3">
                                        <span class="opacity-40">Estado</span>
                                        <span class="{{ $enrollment->status === 'completed' ? 'text-green-600' : 'text-[#DAAD29]' }}">
                                            {{ ucfirst($enrollment->status) }}
                                        </span>
                                    </div>
                                    <div class="w-full h-1.5 bg-[#EAE9E7] rounded-full overflow-hidden">
                                        <div class="h-full {{ $enrollment->status === 'completed' ? 'bg-green-500' : 'bg-[#DAAD29]' }}" style="width: {{ $enrollment->status === 'completed' ? '100%' : '5%' }}"></div>
                                    </div>
                                </div>
                                @if($firstLesson)
                                <a href="{{ route('lms.player', $firstLesson->slug) }}" class="block w-full py-4 bg-[#3E350E] text-white rounded-full text-center text-xs font-bold tracking-widest uppercase hover:bg-[#DAAD29] shadow-xl shadow-[#3E350E]/10 transition-all active:scale-95">
                                    {{ $enrollment->status === 'completed' ? 'Repasar Clases' : 'Empezar a Ver' }}
                                </a>
                                @else
                                <button disabled class="block w-full py-4 bg-gray-200 text-gray-400 rounded-full text-center text-xs font-bold tracking-widest uppercase cursor-not-allowed">
                                    Sin Lecciones Aún
                                </button>
                                @endif
                            </div>
                        </div>
                        @empty
                        <div class="col-span-2 text-center py-20 bg-white rounded-[2.5rem] border border-dashed border-[#DAAD29]/30">
                            <p class="text-[#3E350E]/40 uppercase text-xs font-bold tracking-widest mb-4">No tienes cursos todavía</p>
                            <a href="{{ route('courses.catalog') }}" class="text-[#DAAD29] font-serif text-2xl hover:underline">Ir al catálogo de cursos</a>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Sidebar Desktop -->
                <aside class="lg:w-1/4">
                    <div class="sticky top-32 space-y-8">
                        <!-- Community Card -->
                        <div class="bg-gradient-to-br from-[#3E350E] to-black rounded-[2rem] p-8 text-white shadow-2xl relative overflow-hidden group">
                            <div class="absolute -top-10 -right-10 w-32 h-32 bg-[#DAAD29]/20 rounded-full blur-3xl group-hover:bg-[#DAAD29]/40 transition-all duration-700"></div>
                            <h4 class="text-xl font-serif mb-4 relative z-10">Comunidad Exclusiva</h4>
                            <p class="text-white/60 text-sm mb-6 relative z-10 leading-relaxed">Únete a nuestro grupo privado de WhatsApp y conecta con otras profesionales.</p>
                            <a href="https://wa.me/5491168218169" target="_blank" class="inline-flex items-center gap-2 text-[#DAAD29] text-sm font-bold tracking-widest uppercase group-hover:translate-x-2 transition-transform">
                                Unirse Ahora <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                        <!-- Resources Card -->
                        <div class="bg-white rounded-[2rem] p-8 border border-[#DAAD29]/10 shadow-sm relative overflow-hidden group">
                            <h4 class="text-[#3E350E] font-serif text-xl mb-6">Recursos</h4>
                            <div class="space-y-4">
                                <a href="#" class="flex items-center gap-3 p-3 rounded-xl hover:bg-[#EAE9E7]/50 transition-colors group">
                                    <div class="w-10 h-10 bg-[#DAAD29]/10 rounded-lg flex items-center justify-center text-[#DAAD29]">
                                        <i class="bi bi-file-earmark-pdf text-xl"></i>
                                    </div>
                                    <span class="text-xs font-bold uppercase tracking-tight">Guía de Pincelería.pdf</span>
                                </a>
                                <a href="#" class="flex items-center gap-3 p-3 rounded-xl hover:bg-[#EAE9E7]/50 transition-colors group">
                                    <div class="w-10 h-10 bg-[#DAAD29]/10 rounded-lg flex items-center justify-center text-[#DAAD29]">
                                        <i class="bi bi-camera-video text-xl"></i>
                                    </div>
                                    <span class="text-xs font-bold uppercase tracking-tight">Setup de Iluminación.mp4</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
    </x-app-layout>