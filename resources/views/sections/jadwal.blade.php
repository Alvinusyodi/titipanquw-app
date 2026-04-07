<section class="py-20 bg-gradient-to-br from-gray-50 to-white" id="jadwal">
  <div class="container mx-auto px-4">
    {{-- Header Tetap Seperti Sebelumnya --}}
    <div class="text-center mb-14">
      <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-3">
        Jadwal <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Trip Jastip</span>
      </h2>
      <p class="text-gray-600 text-lg">Jangan sampai ketinggalan sesi trip berikutnya!</p>
    </div>
    
    @php
      $openTrip = $jadwals->where('status_trip', 'open')->first();
    @endphp
    
    @if($openTrip)
      {{-- Modern Minimalist Trip Card --}}
      <div class="max-w-3xl mx-auto">
        <div class="relative">
          {{-- Decorative Element --}}
          <div class="absolute -top-6 -right-6 w-32 h-32 bg-indigo-50 rounded-full blur-2xl opacity-40"></div>
          <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-purple-50 rounded-full blur-2xl opacity-40"></div>
          
          {{-- Main Card --}}
          <div class="relative bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            {{-- Minimalist Status Bar --}}
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-indigo-500 to-purple-500"></div>
            
            <div class="p-8 md:p-10">
              {{-- Header dengan Status Badge --}}
              <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                  <div class="flex items-center gap-2 mb-2">
                    <span class="inline-block w-2 h-2 bg-green-500 rounded-full"></span>
                    <span class="text-xs font-medium text-green-600 uppercase tracking-wide">Aktif & Terbuka</span>
                  </div>
                  <h3 class="text-2xl md:text-3xl font-bold text-gray-900">
                    {{ $openTrip->nama_trip }}
                  </h3>
                </div>
                <div class="flex-shrink-0">
                  <div class="px-4 py-1.5 bg-green-50 border border-green-200 rounded-full">
                    <span class="text-xs font-semibold text-green-700 uppercase tracking-wide">Open Trip</span>
                  </div>
                </div>
              </div>
              
              {{-- Info Grid dengan Icon Berwarna --}}
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                {{-- Tanggal --}}
                <div class="flex items-center gap-4">
                  <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-50 to-purple-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                  </div>
                  <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Periode Trip</p>
                    <p class="text-sm font-medium text-gray-800">
                      {{ \Carbon\Carbon::parse($openTrip->tanggal_berangkat)->format('d F Y') }} - {{ \Carbon\Carbon::parse($openTrip->tanggal_pulang)->format('d F Y') }}
                    </p>
                  </div>
                </div>
                
                {{-- Durasi --}}
                <div class="flex items-center gap-4">
                  <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-50 to-purple-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                  </div>
                  <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Durasi</p>
                    <p class="text-sm font-medium text-gray-800">
                      @php
                        $start = \Carbon\Carbon::parse($openTrip->tanggal_berangkat);
                        $end = \Carbon\Carbon::parse($openTrip->tanggal_pulang);
                        $days = $start->diffInDays($end);
                      @endphp
                      {{ $days + 1 }} Hari
                    </p>
                  </div>
                </div>
              </div>
              
              {{-- Catatan (jika ada) --}}
              @if($openTrip->catatan)
                <div class="mb-8 p-4 bg-gradient-to-br from-indigo-50/50 to-purple-50/50 rounded-xl border border-indigo-100">
                  <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center flex-shrink-0">
                      <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                      </svg>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ $openTrip->catatan }}</p>
                  </div>
                </div>
              @endif
              
              {{-- CTA Button --}}
              <div class="flex flex-col sm:flex-row gap-3">
                <a href="#contact" 
                   class="flex-1 text-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white text-sm font-medium rounded-xl transition-all duration-200 shadow-sm">
                  Pesan Sekarang
                </a>
                <a href="#cara-pesan" 
                   class="flex-1 text-center px-6 py-3 border border-gray-200 hover:border-indigo-300 text-gray-600 hover:text-indigo-600 text-sm font-medium rounded-xl transition-all duration-200">
                  Lihat Cara Kerja
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    @else
      {{-- Empty State (tetap seperti sebelumnya) --}}
      <div class="max-w-2xl mx-auto text-center py-16 bg-white rounded-2xl shadow-sm border border-gray-100">
        <div class="relative mb-8">
          <div class="w-20 h-20 mx-auto bg-gradient-to-br from-indigo-50 to-purple-50 rounded-full flex items-center justify-center">
            <svg class="w-10 h-10 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
        
        <h3 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Trip Aktif</h3>
        <p class="text-gray-500 text-sm mb-6">Tenang, trip selanjutnya akan segera hadir!</p>
        
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
          <a href="https://instagram.com/jastiplive" target="_blank" class="inline-flex items-center justify-center gap-2 px-8 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-medium rounded-xl transition-all duration-200">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069z"/>
            </svg>
            Follow Instagram
          </a>
          <a href="#contact" class="inline-flex items-center justify-center gap-2 px-8 py-3 border border-gray-200 hover:border-indigo-300 text-gray-600 hover:text-indigo-600 font-medium rounded-xl transition-all duration-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            Hubungi Admin
          </a>
        </div>
      </div>
    @endif
  </div>
</section>