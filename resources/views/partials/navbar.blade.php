<nav class="fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-lg border-b border-gray-100 shadow-sm transition-all duration-300" id="navbar">
  <div class="container mx-auto px-4 flex items-center justify-between h-16 md:h-20">
    {{-- Logo --}}
    <a href="#" class="flex items-center gap-2 font-extrabold text-xl text-gray-900 group">
      <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent group-hover:from-indigo-700 group-hover:to-purple-700 transition-all">
        Titipanquw
      </span>
    </a>
    
    {{-- Desktop Menu --}}
    <div class="hidden md:flex items-center gap-8">
      <div class="flex items-center gap-6 text-sm font-medium">
        <a href="#cara-pesan" class="text-gray-600 hover:text-indigo-600 transition-all duration-300 relative group">
          <span>Cara Pesan</span>
          <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-indigo-600 to-purple-600 transition-all duration-300 group-hover:w-full"></span>
        </a>
        <a href="#jadwal" class="text-gray-600 hover:text-indigo-600 transition-all duration-300 relative group">
          <span>Jadwal</span>
          <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-indigo-600 to-purple-600 transition-all duration-300 group-hover:w-full"></span>
        </a>
        <a href="#reward" class="text-gray-600 hover:text-indigo-600 transition-all duration-300 relative group">
          <span>Reward</span>
          <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-indigo-600 to-purple-600 transition-all duration-300 group-hover:w-full"></span>
        </a>
        <a href="#testimonial" class="text-gray-600 hover:text-indigo-600 transition-all duration-300 relative group">
          <span>Testimoni</span>
          <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-indigo-600 to-purple-600 transition-all duration-300 group-hover:w-full"></span>
        </a>
        <a href="#faq" class="text-gray-600 hover:text-indigo-600 transition-all duration-300 relative group">
          <span>FAQ</span>
          <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-indigo-600 to-purple-600 transition-all duration-300 group-hover:w-full"></span>
        </a>
      </div>
      
      {{-- CTA Button Desktop --}}
      <a href="#contact" rel="noopener noreferrer">
        <button class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white px-5 py-2 rounded-xl text-sm font-semibold transition-all duration-300 transform hover:scale-105 shadow-md">
          Titip Sekarang
        </button>
      </a>
    </div>
    
    {{-- Mobile Menu Button --}}
    <button class="md:hidden text-gray-900 p-2 hover:bg-gray-100 rounded-lg transition-colors" id="menuBtn">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="3" y1="12" x2="21" y2="12"/>
        <line x1="3" y1="6" x2="21" y2="6"/>
        <line x1="3" y1="18" x2="21" y2="18"/>
      </svg>
    </button>
  </div>
  
  {{-- Mobile Menu --}}
  <div class="md:hidden bg-white/95 backdrop-blur-lg border-b border-gray-100 px-4 py-4 space-y-3 hidden transition-all duration-300" id="mobileMenu">
    <a href="#cara-pesan" class="block py-2 text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 px-3 rounded-lg transition-all duration-300 font-medium">Cara Kerja</a>
    <a href="#jadwal" class="block py-2 text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 px-3 rounded-lg transition-all duration-300 font-medium">Jadwal</a>
    <a href="#reward" class="block py-2 text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 px-3 rounded-lg transition-all duration-300 font-medium">Reward</a>
    <a href="#testimonial" class="block py-2 text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 px-3 rounded-lg transition-all duration-300 font-medium">Testimoni</a>
    <a href="#faq" class="block py-2 text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 px-3 rounded-lg transition-all duration-300 font-medium">FAQ</a>
    
    {{-- CTA Button Mobile --}}
    <a href="https://wa.me/6281234567890?text=Halo%20admin%2C%20saya%20mau%20titip%20barang!" target="_blank" rel="noopener noreferrer" class="block mt-4">
      <button class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white px-5 py-3 rounded-xl font-semibold transition-all duration-300">
        Titip Sekarang via WhatsApp
      </button>
    </a>
  </div>
</nav>