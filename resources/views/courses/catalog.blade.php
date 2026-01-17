<!DOCTYPE html>
<html lang="es" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Cursos - Agostina Selva Studio</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .font-serif {
            font-family: 'Playfair Display', serif;
        }

        .font-sans {
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: #EAE9E7;
            color: #3E350E;
        }

        .bg-gold-gradient {
            background: linear-gradient(135deg, #DAAD29 0%, #F2DD6C 100%);
        }

        .hero-pattern {
            background-color: #EAE9E7;
            background-image: radial-gradient(#DAAD29 0.5px, transparent 0.5px);
            background-size: 20px 20px;
            opacity: 0.1;
        }

        .floating-wa {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .floating-wa:hover {
            transform: scale(1.1) translateY(-5px);
        }
    </style>
</head>

<body class="font-sans antialiased text-[#3E350E]">

    <!-- Simple Navigation -->
    <nav class="py-8 px-6 md:px-12 flex justify-between items-center relative z-50">
        <a href="/" class="flex items-center gap-4 group">
            <div class="w-10 h-10 rounded-full border border-[#DAAD29]/20 flex items-center justify-center group-hover:bg-[#DAAD29] group-hover:text-white transition-all">
                <i class="bi bi-arrow-left"></i>
            </div>
            <span class="text-[10px] uppercase font-bold tracking-widest opacity-60 group-hover:opacity-100 transition-opacity">Volver al Inicio</span>
        </a>

        <div class="flex flex-col items-center">
            <img src="{{ asset('assets/media/logo.png') }}" alt="Logo" class="w-16 h-16 rounded-full object-cover border-2 border-[#DAAD29] shadow-lg mb-2">
            <span class="font-serif text-[10px] uppercase tracking-[0.4em] font-bold text-[#DAAD29]">Agostina Selva</span>
        </div>

        <div class="hidden md:flex gap-8 text-[10px] font-bold uppercase tracking-widest opacity-40">
            <span class="cursor-pointer hover:text-[#DAAD29] hover:opacity-100 transition-all">Soporte</span>
            <span class="cursor-pointer hover:text-[#DAAD29] hover:opacity-100 transition-all">Mi Cuenta</span>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-12 pb-24 overflow-hidden">
        <div class="absolute inset-0 hero-pattern z-0"></div>
        <div class="container mx-auto px-6 relative z-10 text-center">
            <span class="inline-block px-4 py-1.5 rounded-full bg-white/50 backdrop-blur-sm border border-[#DAAD29]/20 text-[10px] font-bold uppercase tracking-[0.2em] mb-8">E-Learning Experience</span>
            <h1 class="text-6xl md:text-8xl font-serif leading-tight mb-6">Cursos y <br><span class="italic font-normal">Formación Profesional</span></h1>
            <p class="max-w-2xl mx-auto text-[#3E350E]/70 text-lg leading-relaxed font-light">
                Elevá tu técnica con nuestros programas especializados en <span class="font-bold text-[#3E350E]">Make Up & Nails</span>. Aprendizaje boutique de alta gama para profesionales exigentes.
            </p>
        </div>
    </section>

    <!-- Course Grid -->
    <section class="pb-32 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-2 gap-12">

                @foreach ($courses as $course)
                <!-- Curso Dinámico -->
                <x-courses.card
                    :id="$course->id"
                    :title="$course->title"
                    :image="$course->image_path"
                    :description="$course->description"
                    :modules="$course->modules->pluck('title')->toArray()"
                    :priceArs="$course->price_ars"
                    :priceUsd="$course->price_usd"
                    badge="Certificación Pro" />
                @endforeach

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

    <!-- Floating WhatsApp -->
    <a href="https://wa.me/5491168218169?text=Hola%20Agostina!%20Me%20interesa%20inscribirme%20en%20uno%20de%20tus%20cursos%20online..."
        target="_blank"
        class="fixed bottom-10 right-10 z-[100] floating-wa">
        <div class="absolute inset-0 bg-[#DAAD29]/20 blur-2xl rounded-full scale-110 animate-pulse"></div>
        <div class="relative bg-white text-[#3E350E] w-16 h-16 rounded-full flex items-center justify-center text-3xl shadow-xl border border-[#DAAD29]/10">
            <i class="bi bi-whatsapp"></i>
        </div>
        <div class="absolute -top-2 -right-2 bg-[#DAAD29] text-white text-[8px] font-bold px-2 py-1 rounded-full uppercase tracking-tighter animate-bounce">Consultas</div>
    </a>

</body>

</html>