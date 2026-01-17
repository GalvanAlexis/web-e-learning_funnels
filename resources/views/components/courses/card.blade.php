@props([
'id',
'title',
'image',
'description',
'modules' => [],
'priceArs',
'priceUsd',
'badge' => 'Acceso Temporal'
])

<div class="bg-white rounded-[2.5rem] overflow-hidden border border-[#DAAD29]/10 shadow-sm hover:shadow-2xl hover:shadow-[#3E350E]/5 transition-all duration-500 group flex flex-col h-full">
    <!-- Image Header -->
    <div class="relative h-64 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-t from-[#3E350E]/60 to-transparent z-10"></div>
        <img src="{{ $image }}" alt="{{ $title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">

        <!-- Badge -->
        <div class="absolute top-6 left-6 z-20">
            <span class="bg-[#EAE9E7]/90 backdrop-blur-md text-[#3E350E] text-[10px] font-bold px-4 py-1.5 rounded-full uppercase tracking-widest border border-[#DAAD29]/20 shadow-sm">
                {{ $badge }}
            </span>
        </div>
    </div>

    <!-- Content -->
    <div class="p-10 flex flex-col flex-1">
        <h3 class="text-3xl font-serif text-[#3E350E] mb-4 leading-tight group-hover:text-[#DAAD29] transition-colors">{{ $title }}</h3>

        <p class="text-[13px] text-[#3E350E]/70 leading-relaxed mb-8 font-light">
            {{ $description }}
        </p>

        <!-- Modules List -->
        <div class="space-y-3 mb-10 flex-1">
            <p class="text-[10px] font-bold uppercase tracking-widest text-[#DAAD29] mb-4">Módulos Incluidos</p>
            @foreach($modules as $module)
            <div class="flex items-center gap-3 text-xs text-[#3E350E]/80">
                <span class="w-1.5 h-1.5 rounded-full bg-[#DAAD29]"></span>
                {{ $module }}
            </div>
            @endforeach
        </div>

        <!-- Pricing & Footer -->
        <div class="pt-8 border-t border-[#EAE9E7] mt-auto">
            <div class="text-center mb-8">
                <p class="text-[10px] uppercase font-bold text-[#3E350E]/40 mb-2 tracking-[0.2em]">Inversión Total</p>
                <div class="flex flex-col items-center justify-center">
                    <span class="text-4xl font-bold text-[#3E350E]">${{ number_format($priceArs, 0, ',', '.') }} <small class="text-[10px] font-normal opacity-50 uppercase tracking-tighter">ARS</small></span>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-lg font-medium text-[#DAAD29] italic">${{ $priceUsd }} <small class="text-[10px] not-italic opacity-60">USD</small></span>
                    </div>
                </div>
            </div>

            <a href="{{ route('checkout', $id) }}" class="w-full inline-block bg-[#3E350E] text-white py-5 rounded-full font-bold text-xs tracking-[0.3em] uppercase hover:bg-[#DAAD29] hover:shadow-2xl hover:shadow-[#DAAD29]/30 transition-all duration-500 transform active:scale-95 text-center">
                Inscribirme
            </a>
        </div>
    </div>
</div>