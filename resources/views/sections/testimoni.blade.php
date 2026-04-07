<section class="py-20 bg-white" id="testimonial">
  <div class="container mx-auto px-4">
    <div class="text-center mb-14">
      <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-3">
        Kata <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Pelanggan</span>
      </h2>
      <p class="text-gray-600 text-lg">Ribuan pelanggan puas dengan layanan kami</p>
    </div>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-5xl mx-auto">
      @forelse ( $testimonials as $testimoni )
        <div class="group">
          <div class="bg-white border border-gray-100 rounded-xl p-6 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
            {{-- Rating --}}
            <div class="flex gap-1 mb-4">
              @for ($i = 1; $i <= 5; $i++)
                  <svg 
                      class="w-4 h-4 {{ $i <= $testimoni->rating ? 'text-amber-400' : 'text-gray-300' }}" 
                      fill="currentColor" 
                      viewBox="0 0 20 20">
                      <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                  </svg>
              @endfor
            </div>
            
            {{-- Testimoni Text --}}
            <p class="text-gray-600 text-sm leading-relaxed mb-5">
              "{{ $testimoni->pesan }}"
            </p>
            
            {{-- Customer Info --}}
            <div class="flex items-center gap-3 pt-3 border-t border-gray-100">
              <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 font-medium text-sm">
                {{ strtoupper(substr($testimoni->nama, 0, 1)) }}
              </div>
              <div>
                <p class="font-medium text-gray-900 text-sm">{{ $testimoni->nama }}</p>
                <p class="text-xs text-gray-400">{{ $testimoni->role }}</p>
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="col-span-full">
          <div class="text-center py-16">
            <div class="w-24 h-24 bg-gradient-to-br from-indigo-50 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
              </svg>
            </div>
            <p class="text-xl font-bold text-gray-800 mb-2">Belum Ulasan Pelanggan</p>
            <p class="text-gray-400 text-sm">Ulasan akan segera hadir</p>
          </div>
        </div>
      @endforelse
    </div>
  </div>
</section>