<section class="relative overflow-hidden bg-white min-h-[100vh] flex items-center">
    {{-- Subtle Background Gradient --}}
    <div class="absolute inset-0 bg-gradient-to-br from-slate-50 via-white to-gray-50"></div>
    
    <div class="container mx-auto px-4 py-16 md:py-24 relative z-10">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            {{-- Left Content --}}
            <div class="text-center md:text-left">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-gray-50 border border-gray-100 shadow-sm mb-8">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    <span class="text-gray-600 text-sm font-medium">Live Sekarang</span>
                    <span class="text-gray-300 text-sm">•</span>
                    <span class="text-gray-500 text-sm">Jastip Titipanquw</span>
                </div>
                
                {{-- Clean Title --}}
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold tracking-tight mb-6">
                    <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Jastip Live Shopping</span>
                    <span class="block text-gray-800 mt-3">Titip Barang Tanpa Ribet</span>
                </h1>
                
                {{-- Simple Description --}}
                <p class="text-lg text-gray-500 mb-10 max-w-lg mx-auto md:mx-0 leading-relaxed">
                    Screenshot barang dari TikTok Live, kirim ke admin WhatsApp. 
                    <span class="text-gray-700 font-medium">Mudah, cepat, & terpercaya.</span>
                </p>
                
                {{-- Clean CTA Buttons --}}
                <div class="flex flex-col sm:flex-row gap-3 justify-center md:justify-start">
                    <a href="https://wa.me/6281234567890?text=Halo%20admin%2C%20saya%20mau%20titip%20barang!" target="_blank" rel="noopener noreferrer">
                        <button class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white px-8 py-3.5 text-base rounded-xl transition-all duration-200 font-medium w-full sm:w-auto shadow-sm hover:shadow-md">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            Titip Sekarang
                        </button>
                    </a>
                    
                    <a href="#cara-pesan">
                        <button class="inline-flex items-center justify-center gap-2 bg-white border border-gray-200 hover:border-gray-300 text-gray-600 hover:text-gray-900 px-8 py-3.5 text-base rounded-xl transition-all duration-200 font-medium w-full sm:w-auto">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Cara Kerja
                        </button>
                    </a>
                </div>
            </div>
            
            {{-- Right Content - Simple Image --}}
            <div class="flex justify-center">
                <div class="relative">
                    {{-- Simple Shadow Effect --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-100 to-transparent rounded-2xl -z-10"></div>
                    
                    <img
                        src="{{ asset('images/hero-shopping.png') }}"
                        alt="Live Shopping Jastip"
                        class="relative w-full max-w-md"
                        onerror="this.src='https://via.placeholder.com/500x500?text=Jastip+Live+Shopping'"
                    />
                </div>
            </div>
        </div>
    </div>
</section>