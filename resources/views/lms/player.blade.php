@php
$videoService = app(App\Services\VideoService::class);
$videoUrl = $videoService->getSecureVideoUrl($lesson->video_url);
$course = $lesson->module->course;
$allModules = $course->modules()->with('lessons')->get();
@endphp

<x-lms-layout>
    <div x-data="{ 
        mobileSidebarOpen: false, 
        activeTab: 'desc',
    }" class="bg-[#EAE9E7] min-h-screen font-sans text-[#3E350E]">

        <!-- Header / Nav -->
        <header class="bg-white/80 backdrop-blur-md border-b border-[#DAAD29]/10 sticky top-0 z-[100] h-16 flex items-center justify-between px-6">
            <div class="flex items-center gap-4">
                <a href="{{ route('lms.dashboard') }}" class="w-8 h-8 rounded-full bg-[#EAE9E7] flex items-center justify-center text-[#3E350E] hover:bg-[#DAAD29] hover:text-white transition-all">
                    <i class="bi bi-chevron-left"></i>
                </a>
                <div class="flex items-center gap-2">
                    <img src="{{ asset('assets/media/logo.png') }}" alt="Logo" class="w-8 h-8 rounded-full object-cover">
                    <h1 class="font-serif text-sm font-bold uppercase tracking-tighter sm:block hidden">{{ $course->title }}</h1>
                </div>
            </div>

            <div class="flex items-center gap-6">
                <!-- Mobile Toggle -->
                <button @click="mobileSidebarOpen = !mobileSidebarOpen" class="lg:hidden flex items-center gap-2 text-xs font-bold uppercase tracking-widest bg-[#3E350E] text-white px-4 py-2 rounded-full">
                    <i class="bi bi-list-ul"></i> Temario
                </button>

                <a href="https://wa.me/5491168218169" target="_blank" class="flex items-center gap-2 text-[#25D366] font-bold text-xs uppercase tracking-widest">
                    <i class="bi bi-whatsapp text-lg"></i> <span class="hidden sm:inline">Soporte</span>
                </a>
            </div>
        </header>

        <div class="flex flex-col lg:flex-row h-[calc(100vh-64px)] overflow-hidden">

            <!-- Main Content (Video Area) -->
            <main class="flex-1 overflow-y-auto custom-scrollbar">
                <!-- Video Container -->
                <div class="bg-black w-full aspect-video relative group">
                    <!-- Demo Video Player -->
                    <video
                        class="w-full h-full object-cover"
                        controls
                        autoplay
                        playsinline>
                        <source src="{{ $videoUrl }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>

                <!-- Lesson Info Area -->
                <div class="max-w-4xl mx-auto p-6 md:p-10">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
                        <div>
                            <span class="text-[#DAAD29] text-[10px] font-bold uppercase tracking-[0.3em] mb-2 block">Módulo: {{ $lesson->module->title }}</span>
                            <h2 class="text-3xl md:text-4xl font-serif">{{ $lesson->title }}</h2>
                        </div>
                        <button class="bg-[#DAAD29] text-white px-8 py-3 rounded-full text-xs font-bold uppercase tracking-widest hover:bg-[#3E350E] transform active:scale-95 transition-all shadow-xl shadow-[#DAAD29]/20">
                            Marcar como Completada
                        </button>
                    </div>

                    <!-- Tabs -->
                    <div class="mb-8 border-b border-[#3E350E]/10 flex gap-10">
                        <button @click="activeTab = 'desc'" :class="activeTab === 'desc' ? 'border-[#DAAD29] text-[#DAAD29]' : 'border-transparent opacity-40'" class="pb-4 border-b-2 text-[11px] font-bold uppercase tracking-widest transition-all">Descripción</button>
                        <button @click="activeTab = 'res'" :class="activeTab === 'res' ? 'border-[#DAAD29] text-[#DAAD29]' : 'border-transparent opacity-40'" class="pb-4 border-b-2 text-[11px] font-bold uppercase tracking-widest transition-all">Recursos</button>
                    </div>

                    <div x-show="activeTab === 'desc'" class="space-y-6 leading-relaxed text-[#3E350E]/80 font-light">
                        {!! $lesson->content !!}
                    </div>

                    <div x-show="activeTab === 'res'" style="display: none;" class="space-y-4">
                        <p class="text-sm opacity-50">No hay archivos adjuntos en esta lección.</p>
                    </div>

                    <!-- Course Description Summary -->
                    <div class="mt-20 p-8 rounded-[2.5rem] bg-white border border-[#DAAD29]/5">
                        <h4 class="text-xl font-serif mb-4">Sobre el Instructor</h4>
                        <p class="text-sm opacity-60 leading-relaxed">Agostina Selva es especialista en técnicas de alta gama para uñas y maquillaje social.</p>
                    </div>
                </div>
            </main>

            <!-- Sidebar (Desktop & Mobile Overly) -->
            <aside
                :class="mobileSidebarOpen ? 'translate-x-0' : 'translate-x-full lg:translate-x-0'"
                class="fixed inset-0 lg:static lg:block z-[200] lg:z-0 w-full lg:w-[400px] bg-[#3E350E] text-white transition-transform duration-500 ease-in-out h-full overflow-hidden flex flex-col">

                <!-- Sidebar Header -->
                <div class="hidden lg:flex p-8 items-center justify-between border-b border-white/5">
                    <div>
                        <h3 class="font-serif text-xl">Contenido</h3>
                        <p class="text-[10px] opacity-40 uppercase tracking-widest mt-1">Plan de Estudios</p>
                    </div>
                    <div class="w-12 h-12 rounded-full border border-white/10 flex items-center justify-center">
                        <i class="bi bi-collection-play"></i>
                    </div>
                </div>

                <!-- Progress Circle Mobile Header -->
                <div class="lg:hidden p-6 flex justify-between items-center bg-[#2D260A]">
                    <h3 class="text-xl font-serif">Plan de Estudios</h3>
                    <button @click="mobileSidebarOpen = false" class="text-2xl"><i class="bi bi-x"></i></button>
                </div>

                <!-- Lessons List -->
                <div class="flex-1 overflow-y-auto custom-scrollbar-sidebar p-4 space-y-4">
                    @foreach ($allModules as $module)
                    <div class="mb-4">
                        <h4 class="px-4 text-[10px] font-bold uppercase tracking-[0.3em] text-[#DAAD29] mb-2">{{ $module->title }}</h4>
                        <div class="space-y-1">
                            @foreach ($module->lessons as $item)
                            <a
                                href="{{ route('lms.player', $item->slug) }}"
                                class="w-full text-left p-4 rounded-xl flex items-center gap-4 transition-all group relative overflow-hidden {{ $lesson->id === $item->id ? 'bg-[#DAAD29] text-white' : 'hover:bg-white/5' }}">
                                <div class="flex-shrink-0 w-6 h-6 rounded-full border border-current flex items-center justify-center text-[8px] font-bold">
                                    {{ $loop->iteration }}
                                </div>
                                <div class="flex-1">
                                    <h5 class="text-[11px] font-bold uppercase tracking-tight">{{ $item->title }}</h5>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Sidebar Footer -->
                <div class="p-8 bg-[#2D260A]/50 border-t border-white/5 text-center">
                    <p class="text-[10px] opacity-40 uppercase tracking-widest">Agostina Selva Studio LMS</p>
                </div>
            </aside>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #DAAD2930;
            border-radius: 10px;
        }

        .custom-scrollbar-sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar-sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar-sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }
    </style>
    </x-app-layout>