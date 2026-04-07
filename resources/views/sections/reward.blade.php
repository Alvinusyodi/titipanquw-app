{{-- Hadiah Penukaran --}}
<section class="py-20 bg-gradient-to-br from-gray-50 to-white" id="reward">
  <div class="container mx-auto px-4">
    <div class="text-center mb-12">
      <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-3">
        Tukar <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Poinmu</span>
      </h2>
      <p class="text-gray-600 text-lg max-w-2xl mx-auto">
        Kumpulkan poin dan dapatkan hadiah menarik dari setiap transaksi jastip
      </p>
    </div>

    {{-- Grid Reward --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 max-w-7xl mx-auto">
  
      @forelse ( $rewards as $reward )
          <div class="group flex h-full">
            <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden">
              
              {{-- Image Container --}}
              <div class="relative aspect-square bg-gray-50 overflow-hidden">
                @if($reward->foto && file_exists(storage_path('app/public/' . $reward->foto)))
                  <img 
                    src="{{ asset('storage/' . $reward->foto) }}" 
                    alt="{{ $reward->nama_reward }}"
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                  >
                @else
                  <div class="w-full h-full flex items-center justify-center">
                    <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                  </div>
                @endif
              </div>
              
              {{-- Content --}}
              <div class="p-5 flex flex-col flex-grow">
                {{-- Title --}}
                <h3 class="font-semibold text-gray-900 mb-2 line-clamp-1">
                  {{ $reward->nama_reward }}
                </h3>
                
                {{-- Poin dibutuhkan Badge --}}
                <div>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gradient-to-r from-amber-400 to-orange-400 rounded-full shadow-sm mb-3">
                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    <span class="text-sm font-bold text-white">
                      {{ number_format($reward->poin_dibutuhkan) }} Poin
                    </span>
                  </div>
                </div>
                <div class="flex-grow">
                  @if($reward->deskripsi)
                    <p class="text-sm text-gray-500 leading-relaxed line-clamp-3">
                      {{ $reward->deskripsi }}
                    </p>
                  @else
                    <p class="text-sm text-gray-400 italic">Tidak ada deskripsi</p>
                  @endif
                </div>
              </div>
            </div>
          </div>
      @empty
        <div class="col-span-full">
          <div class="text-center py-16">
            <div class="w-24 h-24 bg-gradient-to-br from-indigo-50 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-10 h-10 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
              </svg>
            </div>
            <p class="text-xl font-bold text-gray-800 mb-2">Belum Ada Reward</p>
            <p class="text-gray-400 text-sm">Koleksi reward akan segera hadir</p>
          </div>
        </div>
      @endforelse
    </div>
  </div>
</section>