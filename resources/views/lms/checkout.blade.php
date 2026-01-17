<x-app-layout>
    <div x-data="{ 
        mainPrice: {{ $course['price_ars'] }}, 
        addOnPrice: {{ $otherCourse['price_ars'] ?? 0 }}, 
        mainTitle: '{{ $course['title'] }}',
        addOnTitle: '{{ $otherCourse['title'] ?? '' }}',
        showAddOn: false,
        method: 'mercadopago',
        get total() { 
            return this.mainPrice + (this.showAddOn ? this.addOnPrice : 0) 
        },
        formatPrice(price) {
            return new Intl.NumberFormat('es-AR').format(price);
        }
    }" class="py-20 bg-[#EAE9E7] min-h-screen">
        <div class="max-w-5xl mx-auto px-6 grid md:grid-cols-2 gap-16">
            <!-- Purchase Summary -->
            <div class="order-2 md:order-1">
                <h2 class="text-3xl font-serif mb-8 text-[#3E350E]">Finalizar Compra</h2>

                <div class="bg-white rounded-3xl p-8 border border-[#DAAD29]/10 shadow-sm mb-8">
                    <!-- Main Course -->
                    <div class="flex gap-6 mb-8">
                        <div class="w-24 h-24 bg-[#EAE9E7] rounded-2xl overflow-hidden flex-shrink-0">
                            <img src="{{ $course->image_path }}" class="w-full h-full object-cover" alt="{{ $course->title }}">
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-[#DAAD29] uppercase tracking-widest">Curso Online</span>
                            <h3 class="text-xl font-serif text-[#3E350E]">{{ $course->title }}</h3>
                            <p class="text-lg font-bold mt-2 text-[#3E350E]">$<span x-text="formatPrice(mainPrice)"></span> <small class="text-xs opacity-40">ARS</small></p>
                        </div>
                    </div>

                    <!-- Add-on Course (if selected) -->
                    <template x-if="showAddOn">
                        <div class="flex gap-6 mb-8 pt-6 border-t border-[#EAE9E7] animate-fade-in">
                            <div class="w-16 h-16 bg-[#EAE9E7] rounded-xl overflow-hidden flex-shrink-0">
                                <img src="{{ $otherCourse->image_path ?? '' }}" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <span class="text-[8px] font-bold text-[#DAAD29] uppercase tracking-widest">Agregado Especial</span>
                                <h3 class="text-sm font-serif text-[#3E350E]">{{ $otherCourse->title ?? '' }}</h3>
                                <p class="text-md font-bold text-[#3E350E]">$<span x-text="formatPrice(addOnPrice)"></span></p>
                            </div>
                        </div>
                    </template>

                    <div class="space-y-4 pt-6 border-t border-[#EAE9E7]">
                        <div class="flex justify-between text-sm">
                            <span class="opacity-60 text-[#3E350E]">Subtotal</span>
                            <span class="font-bold text-[#3E350E]">$<span x-text="formatPrice(total)"></span></span>
                        </div>
                        <div class="flex justify-between text-base font-serif pt-4">
                            <span class="text-[#3E350E]">Total</span>
                            <span class="text-[#DAAD29] font-bold text-2xl">$<span x-text="formatPrice(total)"></span></span>
                        </div>
                    </div>
                </div>

                @if($otherCourse)
                <!-- Order Bump Box -->
                <div class="bg-gradient-to-br from-[#3E350E] to-black rounded-3xl p-8 border border-[#DAAD29]/30 shadow-2xl mb-8 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 p-4">
                        <span class="bg-[#DAAD29] text-[#3E350E] text-[10px] font-bold px-3 py-1 rounded-full animate-pulse">OFERTA ÚNICA</span>
                    </div>

                    <div class="relative z-10">
                        <h4 class="text-white font-serif text-xl mb-2">¡Completa tu formación!</h4>
                        <p class="text-white/60 text-sm mb-6">Añade el curso <strong>{{ $otherCourse['title'] }}</strong> por solo <strong>${{ number_format($otherCourse['price_ars'], 0, ',', '.') }}</strong> adicionales y conviértete en una experta integral.</p>

                        <label class="flex items-center gap-4 cursor-pointer bg-white/10 p-4 rounded-2xl border border-white/5 hover:border-[#DAAD29]/50 transition-all">
                            <input type="checkbox" x-model="showAddOn" class="w-6 h-6 rounded border-white/20 text-[#DAAD29] focus:ring-[#DAAD29] bg-transparent">
                            <span class="text-white font-bold text-sm">Sí, quiero aprovechar esta oferta</span>
                        </label>
                    </div>
                </div>
                @endif

                <div class="flex items-center gap-4 text-xs opacity-40 text-[#3E350E]">
                    <i class="bi bi-shield-check text-xl text-[#DAAD29]"></i>
                    <p>Pago seguro encriptado. Tendrás acceso inmediato al material tras confirmar la compra.</p>
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="order-1 md:order-2">
                <h3 class="text-[11px] uppercase font-bold tracking-[0.2em] mb-8 text-[#3E350E]/60">Selecciona tu método de pago</h3>

                <form action="{{ route('payment.process') }}" method="POST" id="payment-form">
                    @csrf
                    <input type="hidden" name="course_id" value="{{ $course['id'] }}">
                    <template x-if="showAddOn">
                        <input type="hidden" name="add_on_id" value="{{ $otherCourse['id'] ?? '' }}">
                    </template>

                    <div class="space-y-4">
                        <!-- Mercado Pago (Locales) -->
                        <label
                            :class="method === 'mercadopago' ? 'border-[#DAAD29] shadow-lg translate-y-[-4px]' : 'border-[#DAAD29]/10 opacity-60'"
                            class="block p-6 bg-white border-2 rounded-2xl cursor-pointer transform transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="payment_method" value="mercadopago" x-model="method" class="text-[#DAAD29] focus:ring-[#DAAD29]">
                                    <span class="font-bold text-[#3E350E]">Mercado Pago / Tarjetas Argentina</span>
                                </div>
                                <img src="https://logodownload.org/wp-content/uploads/2019/06/mercado-pago-logo-0.png" class="h-6 opacity-80" alt="MP">
                            </div>
                        </label>

                        <!-- PayPal / Stripe (International) -->
                        <label
                            :class="method === 'paypal' ? 'border-[#DAAD29] shadow-lg translate-y-[-4px]' : 'border-[#DAAD29]/10 opacity-60'"
                            class="block p-6 bg-white border-2 rounded-2xl cursor-pointer transform transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="payment_method" value="paypal" x-model="method" class="text-[#DAAD29] focus:ring-[#DAAD29]">
                                    <span class="font-bold text-[#3E350E]" x-text="`PayPal / Pago Internacional (${(mainPrice/1000 + (showAddOn ? addOnPrice/1000 : 0)).toFixed(0)} USD)`"></span>
                                </div>
                                <div class="flex gap-2">
                                    <i class="bi bi-paypal text-blue-600 text-xl"></i>
                                </div>
                            </div>
                        </label>
                    </div>

                    <button type="submit" class="w-full mt-10 py-5 bg-[#3E350E] text-white rounded-full font-bold text-lg hover:bg-[#DAAD29] shadow-2xl transition-all flex items-center justify-center gap-3 active:scale-95">
                        <i class="bi bi-lock-fill"></i> Pagar $<span x-text="formatPrice(total)"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>