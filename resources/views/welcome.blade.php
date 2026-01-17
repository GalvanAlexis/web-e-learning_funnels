<!DOCTYPE html>
<html lang="es" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agostina Selva Studio - Formación Boutique</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Livewire Styles -->
    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }

        .bg-beige {
            background-color: #EAE9E7;
        }

        .text-olive {
            color: #3E350E;
        }

        .border-gold {
            border-color: #DAAD29;
        }

        .bg-gold-gradient {
            background: linear-gradient(135deg, #DAAD29 0%, #F2DD6C 100%);
        }

        .card-luxury {
            background: white;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-luxury:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(62, 53, 14, 0.08);
        }
    </style>
</head>

<body class="bg-beige text-olive font-sans selection:bg-brand-gold selection:text-white">

    <!-- Navigation (SPA Feel with Alpine.js) -->
    <nav x-data="{ atTop: true, mobileMenuOpen: false }"
        @scroll.window="atTop = (window.pageYOffset > 50 ? false : true)"
        :class="{ 'bg-beige/95 backdrop-blur-md shadow-lg py-3': !atTop, 'bg-transparent py-5': atTop }"
        class="fixed top-0 w-full z-[100] transition-all duration-300 px-6 md:px-12 flex justify-between items-center">

        <div class="flex items-center gap-3">
            <img src="{{ asset('assets/media/logo.png') }}" alt="Logo" class="w-12 h-12 rounded-full object-cover">
            <h1 class="font-serif text-lg md:text-xl font-bold tracking-tighter uppercase">Agostina Selva Studio <span class="text-[10px] md:text-xs block font-sans tracking-widest opacity-60">LMS & Beauty Studio</span></h1>
        </div>

        <div class="hidden md:flex gap-10 font-bold uppercase text-[11px] tracking-[0.2em]">
            <a href="{{ route('courses.catalog') }}" class="hover:text-brand-gold transition-colors">Cursos Online</a>
            <a href="#servicios" class="hover:text-brand-gold transition-colors">Estudio</a>
            <a href="#testimonios" class="hover:text-brand-gold transition-colors">Alumnas</a>
            <a href="/login" class="px-6 py-2 rounded-full bg-brand-dark-olive text-white hover:bg-brand-gold transition-all">Acceso Alumno</a>
        </div>

        <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-2xl">
            <i :class="mobileMenuOpen ? 'bi bi-x' : 'bi bi-list'"></i>
        </button>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-4"
            class="absolute top-full left-0 w-full bg-beige/95 backdrop-blur-lg border-b border-brand-gold/10 p-6 md:hidden flex flex-col gap-6 font-bold uppercase text-[12px] tracking-widest shadow-2xl"
            style="display: none;">
            <a @click="mobileMenuOpen = false" href="{{ route('courses.catalog') }}" class="py-2 border-b border-brand-gold/5">Cursos Online</a>
            <a @click="mobileMenuOpen = false" href="#servicios" class="py-2 border-b border-brand-gold/5">Servicios de Estudio</a>
            <a @click="mobileMenuOpen = false" href="#testimonios" class="py-2 border-b border-brand-gold/5">Alumnas</a>
            <a @click="mobileMenuOpen = false" href="/login" class="py-4 bg-brand-dark-olive text-white rounded-full text-center hover:bg-brand-gold transition-all">Iniciar Sesión</a>
        </div>
    </nav>

    <!-- Hero LMS Section -->
    <section class="relative min-h-screen flex items-center pt-20">
        <div class="absolute inset-0 z-0">
            <div class="absolute inset-0 bg-beige"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-3xl">
                <span class="inline-block px-4 py-1 rounded-full bg-brand-gold/10 text-brand-gold text-[10px] uppercase font-bold tracking-widest mb-6 border border-brand-gold/20">Donde la belleza se hace arte</span>
                <h2 class="text-6xl md:text-8xl font-serif leading-[0.9] mb-8">Transforma tu pasión en <span class="italic font-normal">Profesión</span></h2>
                <p class="text-lg md:text-xl text-brand-brown-muted mb-10 leading-relaxed max-w-xl">
                    Formación para manicuras y maquilladoras que buscan excelencia. Técnicas avanzadas explicadas paso a paso con calidad cinematográfica.
                </p>
                <div class="flex flex-wrap gap-5">
                    <a href="{{ route('courses.catalog') }}" class="bg-brand-dark-olive text-white px-10 py-4 rounded-full font-bold hover:bg-brand-gold transition-all shadow-xl shadow-brand-dark-olive/10">Ver Catálogo de Cursos</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Courses (LMS Grid) -->
    <section id="cursos" class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
                <div>
                    <h2 class="text-4xl md:text-5xl font-serif mb-4">Nuestras Formaciones</h2>
                    <p class="text-brand-brown-muted">Cursos diseñados para transformar tu carrera profesional.</p>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-12">
                @foreach($courses as $course)
                <!-- Course Card Dinámico -->
                <div class="card-luxury rounded-[2rem] overflow-hidden border border-brand-gold/10 flex flex-col lg:flex-row">
                    <div class="lg:w-1/2 h-64 lg:h-auto bg-cover bg-center" style="background-image: url('{{ $course->image_path }}')"></div>
                    <div class="lg:w-1/2 p-8 flex flex-col justify-between bg-white">
                        <div>
                            <span class="text-[10px] font-bold text-brand-gold uppercase tracking-widest">Nuestra Formación</span>
                            <h3 class="text-2xl mt-2 mb-4 font-serif">{{ $course->title }}</h3>
                            <p class="text-sm text-brand-brown-muted mb-6 leading-relaxed">{{ $course->description }}</p>
                            <div class="flex items-center gap-4 text-xs font-bold mb-8">
                                <span><i class="bi bi-play-circle mr-1"></i> {{ $course->lessons_count ?? 'Varios' }} Lecciones</span>
                                <span><i class="bi bi-clock mr-1"></i> ARS ${{ number_format($course->price_ars, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <a href="{{ route('checkout', $course->id) }}" class="text-brand-gold font-bold uppercase text-[10px] tracking-widest hover:translate-x-2 transition-transform inline-flex items-center gap-2">
                            Inscribirse Ahora <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
    </section>

    <!-- Aesthetic Services Section -->
    <section id="servicios" class="py-24 bg-beige/50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-20">
                <h2 class="text-4xl md:text-5xl font-serif mb-6">Servicios de Estudio</h2>
                <div class="w-20 h-1 bg-brand-gold mx-auto"></div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                @foreach (['Esmaltado Semipermanente', 'Kapping Gel', 'Esculpidas Polygel', 'Maquillaje Social', 'Novias', 'Quinceañeras'] as $service)
                <div class="bg-white p-4 md:p-8 rounded-2xl text-center border border-brand-gold/10 transition-all cursor-default group hover:-translate-y-1 hover:shadow-xl hover:shadow-brand-gold/10 hover:border-brand-gold/40">
                    <div class="w-10 h-10 md:w-14 md:h-14 bg-beige rounded-full mx-auto mb-3 md:mb-4 flex items-center justify-center text-brand-gold text-lg md:text-xl group-hover:bg-brand-gold group-hover:text-white transition-all duration-300">
                        <i class="bi bi-star"></i>
                    </div>
                    <h4 class="font-serif text-sm md:text-lg text-brand-olive break-words hyphens-auto">{{ $service }}</h4>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonios" class="py-24 bg-brand-dark-olive text-white">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-3 gap-12">
                <div class="md:col-span-1">
                    <h2 class="text-4xl font-serif mb-6 leading-tight">Lo que nuestras <span class="text-brand-gold">alumnas</span> dicen</h2>
                    <p class="opacity-60 mb-8">Más de 500 profesionales ya han pasado por nuestra academia boutique.</p>
                    <div class="flex gap-2 text-brand-gold">
                        @for($i=0; $i<5; $i++) <i class="bi bi-star-fill"></i> @endfor
                    </div>
                </div>
                <div class="md:col-span-2 grid md:grid-cols-2 gap-8">
                    <div class="bg-white/5 p-8 rounded-3xl border border-white/10 backdrop-blur-sm">
                        <p class="italic opacity-80 mb-6">"El curso de Polygel me cambió la forma de trabajar. Las clases tienen una calidad increible y Agostina explica cada detalle mínimo."</p>
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-brand-gold"></div>
                            <span class="font-bold text-sm">María Laura G.</span>
                        </div>
                    </div>
                    <div class="bg-white/5 p-8 rounded-3xl border border-white/10 backdrop-blur-sm">
                        <p class="italic opacity-80 mb-6">"Pude recuperar la inversión en mi primera semana de servicio. La plataforma es súper fácil de usar en el celu."</p>
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-brand-gold"></div>
                            <span class="font-bold text-sm">Sofía R.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Footer Simple -->
    <footer class="py-16 border-t border-[#DAAD29]/10 bg-white/30 backdrop-blur-sm">
        <div class="container mx-auto px-6 text-center">
            <div class="flex justify-center gap-12 mb-10">
                <a href="https://www.instagram.com/agostinaselvastudio/" target="_blank" class="text-2xl hover:text-[#DAAD29] transition-colors"><i class="bi bi-instagram"></i></a>
                <a href="https://wa.me/5491168218169" target="_blank" class="text-2xl hover:text-[#DAAD29] transition-colors"><i class="bi bi-whatsapp"></i></a>
            </div>
            <p class="text-[10px] uppercase font-bold tracking-[0.3em] opacity-40">Agostina Selva Studio &copy; {{ date('Y') }}</p>
            <div class="mt-4 opacity-10 flex items-center justify-center gap-2">
                <span class="text-[8px] uppercase tracking-widest font-black">AIDO Agencia Web</span>
            </div>
        </div>
    </footer>

    <!-- Floating CTAs -->
    <div class="fixed bottom-8 right-8 z-[150] flex flex-col gap-4">
        <!-- WhatsApp -->
        <a href="https://wa.me/5491168218169" target="_blank"
            class="bg-[#25D366] text-white w-14 h-14 rounded-full flex items-center justify-center text-2xl shadow-2xl hover:scale-110 transition-all">
            <i class="bi bi-whatsapp"></i>
        </a>
    </div>

    <!-- Livewire Scripts -->
    @livewireScripts
</body>

</html>