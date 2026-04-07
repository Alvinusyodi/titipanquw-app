<section class="py-20 bg-white" id="faq">
  <div class="container mx-auto px-4 max-w-3xl">
    <div class="text-center mb-14">
      <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-3">
        Pertanyaan <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Umum</span>
      </h2>
      <p class="text-gray-600 text-lg">Jawaban untuk pertanyaan yang sering ditanyakan</p>
    </div>
    
    {{-- FAQ List --}}
    <div class="space-y-3">
      @forelse ( $faqs as $faq )
        <div class="border border-gray-100 rounded-lg overflow-hidden">
          <button class="faq-button w-full px-5 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition-colors group">
            <span class="font-medium text-gray-900">{{ $faq->pertanyaan }}</span>
            <svg class="faq-icon w-5 h-5 text-gray-400 transition-transform duration-300 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
          <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
            <div class="px-5 pb-4 text-gray-600 border-t border-gray-100">
              <p class="pt-3 text-sm leading-relaxed">
                {!! $faq->jawaban !!}
              </p>
            </div>
          </div>
        </div>
      @empty
        <div class="col-span-full">
          <div class="text-center py-16">
            <div class="w-24 h-24 bg-gradient-to-br from-indigo-50 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
              </svg>
            </div>
            <p class="text-xl font-bold text-gray-800 mb-2">Belum pertanyaan</p>
            <p class="text-gray-400 text-sm">Pertanyaan akan segera hadir</p>
          </div>
        </div>
      @endforelse
    </div>
  </div>
</section>