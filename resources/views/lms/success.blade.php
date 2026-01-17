<x-app-layout>
    <div class="py-20 bg-[#EAE9E7] min-h-screen flex items-center justify-center">
        <div class="max-w-2xl w-full px-6 text-center">
            <!-- Success Animation/Icon -->
            <div class="w-24 h-24 bg-[#DAAD29] rounded-full mx-auto mb-10 flex items-center justify-center text-white text-5xl shadow-2xl shadow-[#DAAD29]/40 animate-bounce">
                <i class="bi bi-check-lg"></i>
            </div>

            <h1 class="text-5xl font-serif text-[#3E350E] mb-6">¡Inscripción Exitosa!</h1>
            <p class="text-[#3E350E]/70 text-lg mb-12">
                Gracias por confiar en Agostina Selva Studio. Ya tienes acceso a:
                <br>
                <strong class="text-[#3E350E]">
                    @foreach($courses as $c)
                    {{ $c['title'] }}{{ !$loop->last ? ' e ' : '' }}
                    @endforeach
                </strong>.
            </p>

            <!-- Invoice Result Box -->
            <div class="bg-white rounded-[2rem] p-10 border border-[#DAAD29]/10 shadow-sm text-left mb-12">
                <div class="flex justify-between items-start mb-8 border-b border-[#EAE9E7] pb-6">
                    <div>
                        <h3 class="text-sm font-bold uppercase tracking-widest text-[#DAAD29]">Comprobante Generado</h3>
                        <p class="text-xs opacity-40">Factura C (Simulada)</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-bold uppercase">{{ $factura['punto_venta'] }}-{{ str_pad($factura['nro_comprobante'], 8, '0', STR_PAD_LEFT) }}</p>
                        <p class="text-[10px] opacity-40">{{ $factura['fecha'] }}</p>
                    </div>
                </div>

                <div class="space-y-4 mb-8">
                    <div class="flex justify-between text-sm">
                        <span class="opacity-60">Emisor:</span>
                        <span class="font-bold">{{ $factura['emisor'] }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="opacity-60 text-wrap max-w-[60%]">Detalle:</span>
                        <span class="font-bold text-right">{{ $factura['item'] }}</span>
                    </div>
                    <div class="flex justify-between text-xl font-serif pt-4 border-t border-[#EAE9E7]">
                        <span>Importe Total</span>
                        <span class="text-[#DAAD29] font-bold text-2xl">
                            ${{ number_format($factura['importe_total'], 0, ',', '.') }} {{ $factura['moneda'] }}
                        </span>
                    </div>
                </div>

                <p class="text-[10px] italic text-[#3E350E]/60 opacity-60">
                    * Este es un comprobante de facturación mínima generado automáticamente. Recibirás el PDF legal en tu correo.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('lms.dashboard') }}" class="px-10 py-4 bg-[#3E350E] text-white rounded-full font-bold hover:bg-[#DAAD29] transition-all shadow-xl shadow-[#3E350E]/10">
                    Ir a mis Cursos
                </a>
                <button onclick="window.print()" class="px-10 py-4 border-2 border-[#3E350E] rounded-full font-bold hover:bg-[#3E350E] hover:text-white transition-all">
                    Imprimir Comprobante
                </button>
            </div>
        </div>
    </div>
</x-app-layout>