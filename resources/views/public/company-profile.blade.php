@extends('public.layouts.landing')

@section('page_title', 'BM Garage - Premium Workshop')

@section('content')
<style>
  /* 1. Scroll Reveal Premium */
  .reveal {
    opacity: 0;
    transform: translateY(40px);
    transition: all 1s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .reveal.active {
    opacity: 1;
    transform: translateY(0);
  }
  
  /* 2. Gradien Teks Bergerak */
  .bg-animated-gradient {
    background-size: 200% 200%;
    animation: gradientMove 5s ease infinite;
  }
  @keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }

  /* 3. Pola Latar Belakang */
  .bg-dot-slate {
    background-image: radial-gradient(rgba(15, 23, 42, 0.05) 2px, transparent 2px);
    background-size: 24px 24px;
  }

  /* 4. ANIMASI GELOMBANG PARALLAX */
  .waves {
    position: relative;
    width: 100%;
    height: 12vh;
    margin-bottom: -7px;
    min-height: 80px;
    max-height: 120px;
  }
  .parallax > use {
    animation: move-forever 25s cubic-bezier(.55,.5,.45,.5) infinite;
  }
  .parallax > use:nth-child(1) { animation-delay: -2s; animation-duration: 7s; }
  .parallax > use:nth-child(2) { animation-delay: -3s; animation-duration: 10s; }
  .parallax > use:nth-child(3) { animation-delay: -4s; animation-duration: 13s; }
  .parallax > use:nth-child(4) { animation-delay: -5s; animation-duration: 20s; }
  
  @keyframes move-forever {
    0% { transform: translate3d(-90px, 0, 0); }
    100% { transform: translate3d(85px, 0, 0); }
  }

  /* Animasi Elemen Mengambang Halus */
  .float-anim {
    animation: floating 4s ease-in-out infinite;
  }
  @keyframes floating {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
  }
</style>

<div class="min-h-screen bg-slate-50 font-sans antialiased text-slate-800 selection:bg-teal-500 selection:text-white overflow-x-hidden">

  <!-- Navbar (Diberi padding & drop shadow lembut agar kontras) -->
  <div class="fixed top-0 w-full z-50 px-4 pt-4 sm:pt-6 pointer-events-none transition-all duration-500 ease-out" id="navbar-wrapper">
    <nav class="pointer-events-auto mx-auto max-w-6xl bg-white/80 backdrop-blur-xl border border-slate-200/50 rounded-full px-6 h-16 flex justify-between items-center shadow-[0_10px_35px_rgba(0,0,0,0.05)]">
      <a href="#beranda" class="flex items-center gap-3 group cursor-pointer">
        <div class="w-10 h-10 rounded-full bg-slate-950 flex items-center justify-center group-hover:rotate-[360deg] transition-transform duration-1000 shadow-lg relative overflow-hidden">
          <div class="absolute inset-0 bg-gradient-to-tr from-teal-500/20 to-transparent"></div>
          <i class="fas fa-wrench text-xs text-teal-400 relative z-10"></i>
        </div>
        <h1 class="text-xl font-black tracking-tighter text-slate-900">BM <span class="text-teal-600">GARAGE</span></h1>
      </a>
      
      <div class="hidden md:flex gap-8 text-[11px] font-extrabold uppercase tracking-[0.2em]">
        <a href="#beranda" class="relative text-slate-500 hover:text-teal-600 transition-colors py-2 group">Beranda
          <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-teal-600 transition-all duration-300 group-hover:w-full rounded-full"></span>
        </a>
        <a href="#tentang" class="relative text-slate-500 hover:text-teal-600 transition-colors py-2 group">Tentang
          <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-teal-600 transition-all duration-300 group-hover:w-full rounded-full"></span>
        </a>
        <a href="#layanan" class="relative text-slate-500 hover:text-teal-600 transition-colors py-2 group">Layanan
          <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-teal-600 transition-all duration-300 group-hover:w-full rounded-full"></span>
        </a>
        <a href="#sukucadang" class="relative text-slate-500 hover:text-teal-600 transition-colors py-2 group">Suku Cadang
          <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-teal-600 transition-all duration-300 group-hover:w-full rounded-full"></span>
        </a>
        <a href="#galeri" class="relative text-slate-500 hover:text-teal-600 transition-colors py-2 group">Galeri
          <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-teal-600 transition-all duration-300 group-hover:w-full rounded-full"></span>
        </a>
      </div>

      <div class="flex items-center gap-4">
        <a href="#kontak" class="hidden md:flex items-center justify-center bg-teal-600 hover:bg-teal-500 text-white px-7 py-2.5 rounded-full text-[11px] font-bold uppercase tracking-widest transition-all duration-300 shadow-lg shadow-teal-600/30 hover:-translate-y-1">
          Hubungi
        </a>
        <button id="mobile-menu-btn" class="md:hidden text-slate-600 hover:text-teal-600 focus:outline-none transition-colors">
          <i class="fas fa-bars text-xl"></i>
        </button>
      </div>
    </nav>
    
    <div id="mobile-menu" class="pointer-events-auto absolute top-24 left-4 right-4 bg-white/95 border border-slate-200 rounded-3xl p-6 hidden flex-col gap-4 shadow-2xl backdrop-blur-2xl z-40 origin-top">
      <a href="#beranda" class="mobile-link text-slate-800 font-bold text-lg border-b border-slate-100 pb-2">Beranda</a>
      <a href="#tentang" class="mobile-link text-slate-800 font-bold text-lg border-b border-slate-100 pb-2">Tentang</a>
      <a href="#layanan" class="mobile-link text-slate-800 font-bold text-lg border-b border-slate-100 pb-2">Layanan</a>
      <a href="#sukucadang" class="mobile-link text-slate-800 font-bold text-lg border-b border-slate-100 pb-2">Suku Cadang</a>
      <a href="#galeri" class="mobile-link text-slate-800 font-bold text-lg border-b border-slate-100 pb-2">Galeri</a>
      <a href="#kontak" class="mobile-link text-teal-600 font-black text-lg pt-2">Hubungi Kami</a>
    </div>
  </div>

  <!-- Hero Section -->
  <section id="beranda" class="relative min-h-[100svh] bg-[#0b1120] flex items-center justify-center pt-28 overflow-hidden">
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff04_1px,transparent_1px),linear-gradient(to_bottom,#ffffff04_1px,transparent_1px)] bg-[size:3rem_3rem]"></div>
    
    <div class="absolute top-1/4 right-1/4 w-[500px] h-[500px] bg-teal-600/10 rounded-full blur-[120px] pointer-events-none float-anim"></div>
    <div class="absolute bottom-1/4 left-1/4 w-[400px] h-[400px] bg-blue-600/10 rounded-full blur-[100px] pointer-events-none float-anim" style="animation-delay: -2s;"></div>

    <div class="relative z-10 max-w-5xl mx-auto px-6 text-center pb-24">
      <div class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-slate-800/80 border border-slate-700/80 text-teal-400 text-[10px] font-bold uppercase tracking-[0.3em] mb-8 backdrop-blur-md reveal shadow-xl">
        <span class="w-2 h-2 rounded-full bg-teal-400 animate-pulse shadow-[0_0_10px_rgba(45,212,191,0.8)]"></span> Presisi & Kualitas
      </div>
      
      <h1 class="text-5xl md:text-7xl lg:text-[5rem] font-black tracking-tight leading-[1.05] mb-6 text-white reveal" style="transition-delay: 100ms;">
        Evolusi <br class="md:hidden">
        <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-400 via-emerald-300 to-teal-500 bg-animated-gradient drop-shadow-lg">Performa Anda.</span>
      </h1>
      
      <p class="text-lg md:text-xl text-slate-400 max-w-2xl mx-auto font-medium leading-relaxed mb-12 reveal" style="transition-delay: 200ms;">
        Tinggalkan batasan standar. Kami merawat kendaraan Anda dengan diagnostik canggih, mekanik andal, dan suku cadang original.
      </p>
      
      <div class="flex flex-col sm:flex-row gap-4 justify-center items-center reveal" style="transition-delay: 300ms;">
        <a href="#layanan" class="group relative w-full sm:w-auto px-8 py-4 bg-teal-500 text-slate-950 rounded-full text-sm font-black uppercase tracking-widest transition-all duration-300 shadow-[0_0_30px_rgba(20,184,166,0.3)] hover:shadow-[0_0_40px_rgba(20,184,166,0.5)] hover:-translate-y-1 overflow-hidden">
          <span class="absolute inset-0 w-full h-full bg-white/20 -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-out"></span>
          Lihat Layanan
        </a>
      </div>
    </div>
    
    <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-[0]">
      <svg class="waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
        <defs>
          <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
        </defs>
        <g class="parallax">
          <use xlink:href="#gentle-wave" x="48" y="0" fill="rgba(255,255,255,0.2)" />
          <use xlink:href="#gentle-wave" x="48" y="3" fill="rgba(255,255,255,0.4)" />
          <use xlink:href="#gentle-wave" x="48" y="5" fill="rgba(255,255,255,0.6)" />
          <use xlink:href="#gentle-wave" x="48" y="7" fill="#ffffff" />
        </g>
      </svg>
    </div>
  </section>

  <!-- SECTION TENTANG (Optimalisasi Keseimbangan Gambar & Grid Statistik) -->
  <section id="tentang" class="py-24 lg:py-32 bg-white relative scroll-mt-20 overflow-hidden">
  <div class="max-w-7xl mx-auto px-6 relative z-10">
    
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
      <div class="lg:col-span-5 reveal">
        <div class="relative rounded-[2rem] overflow-hidden shadow-[0_20px_50px_rgba(0,0,0,0.1)] border border-slate-100 max-h-[550px] aspect-[4/5]">
          @if($about->image)
            <img src="{{ asset('storage/' . $about->image) }}" 
                 class="w-full h-full object-cover object-center transition-transform duration-700 hover:scale-105" 
                 alt="BM Garage">
          @else
            <div class="w-full h-full bg-gradient-to-br from-slate-900 to-slate-800 flex items-center justify-center">
              <i class="fas fa-wrench text-[120px] text-teal-500/10"></i>
            </div>
          @endif
        </div>
      </div>

      <div class="lg:col-span-7 space-y-8 reveal" style="transition-delay: 150ms;">
        <div>
          <span class="inline-block text-teal-600 text-[10px] font-black uppercase tracking-[0.3em] bg-teal-50 border border-teal-100 px-4 py-1.5 rounded-full shadow-sm mb-4">
            {{ $about->subtitle ?? 'FILOSOFI KERJA' }}
          </span>
          <h2 class="text-4xl md:text-5xl font-black tracking-tight text-slate-900 leading-tight">
            {{ $about->title ?? 'Tentang BM Garage' }}
          </h2>
        </div>

        <div class="text-slate-600 text-base md:text-lg leading-relaxed font-normal text-justify">
          {!! nl2br(e($about->description ?? 'Belum ada deskripsi.')) !!}
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-4">
          @if($about->stat_count_1)
          <div class="bg-slate-50/80 border border-slate-200/60 rounded-2xl p-5 text-center hover:bg-white hover:shadow-xl hover:shadow-teal-500/5 transition-all duration-300 group">
            <div class="text-3xl font-black text-teal-600 group-hover:scale-105 transition-transform">
              {{ $about->stat_count_1 }}
            </div>
            <div class="text-xs font-semibold text-slate-500 mt-2 tracking-wide uppercase">{{ $about->stat_label_1 ?? 'Pengalaman' }}</div>
          </div>
          @endif

          @if($about->stat_count_2)
          <div class="bg-slate-50/80 border border-slate-200/60 rounded-2xl p-5 text-center hover:bg-white hover:shadow-xl hover:shadow-teal-500/5 transition-all duration-300 group">
            <div class="text-3xl font-black text-teal-600 group-hover:scale-105 transition-transform">
              {{ $about->stat_count_2 }}
            </div>
            <div class="text-xs font-semibold text-slate-500 mt-2 tracking-wide uppercase">{{ $about->stat_label_2 ?? 'Motor Terlayani' }}</div>
          </div>
          @endif

          <div class="bg-slate-50/80 border border-slate-200/60 rounded-2xl p-5 text-center hover:bg-white hover:shadow-xl hover:shadow-teal-500/5 transition-all duration-300 group">
            <div class="text-3xl font-black text-teal-600 group-hover:scale-105 transition-transform">98%</div>
            <div class="text-xs font-semibold text-slate-500 mt-2 tracking-wide uppercase">Kepuasan</div>
          </div>

          <div class="bg-slate-50/80 border border-slate-200/60 rounded-2xl p-5 text-center hover:bg-white hover:shadow-xl hover:shadow-teal-500/5 transition-all duration-300 group">
            <div class="text-3xl font-black text-teal-600 group-hover:scale-105 transition-transform">24/7</div>
            <div class="text-xs font-semibold text-slate-500 mt-2 tracking-wide uppercase">Dukungan</div>
          </div>
        </div>
      </div>
    </div>
    
  </div>
</section>

  <!-- SECTION LAYANAN -->
  <section id="layanan" class="py-24 lg:py-32 bg-slate-100 relative shadow-[inset_0_10px_30px_rgba(0,0,0,0.03)] border-t border-slate-200 scroll-mt-20 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 relative z-10">
      <div class="text-center mb-16 reveal">
        <span class="text-teal-600 text-[10px] font-bold uppercase tracking-[0.3em] bg-teal-50 border border-teal-100 px-4 py-1.5 rounded-full shadow-sm">LAYANAN UNGGULAN</span>
        <h2 class="text-4xl md:text-5xl font-black tracking-tight text-slate-900 mt-5">Spesialisasi <span class="text-teal-600">Layanan</span></h2>
        <p class="text-slate-500 mt-4 font-medium max-w-xl mx-auto">Paket perawatan terukur untuk menjaga kestabilan dan performa motor.</p>
      </div>
      
      <div class="grid md:grid-cols-3 gap-8">
        @forelse($services ?? [] as $service)
        <div class="bg-white rounded-3xl p-10 border border-white hover:border-teal-200 shadow-[0_10px_40px_rgb(0,0,0,0.04)] hover:shadow-2xl hover:shadow-teal-500/15 hover:-translate-y-3 transition-all duration-500 group reveal">
          <div class="w-16 h-16 rounded-2xl bg-slate-950 text-teal-400 flex items-center justify-center mb-8 group-hover:bg-teal-500 group-hover:text-white group-hover:rotate-12 transition-all duration-500 shadow-lg">
            <i class="{{ $service->icon }} text-3xl"></i>
          </div>
          <h3 class="text-2xl font-bold text-slate-900 mb-4 group-hover:text-teal-600 transition-colors">{{ $service->title }}</h3>
          <p class="text-slate-500 text-[15px] leading-relaxed">{{ $service->description }}</p>
          @if($service->price_label)
          <div class="mt-6 text-teal-600 font-medium text-sm">
            {{ $service->price_label }}
          </div>
          @endif
        </div>
        @empty
        <div class="col-span-3 text-center py-12 text-slate-400">
            Belum ada data layanan. Tambahkan dari menu Admin → Layanan.
        </div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- SECTION SUKU CADANG -->
  <section id="sukucadang" class="py-24 lg:py-32 bg-white relative scroll-mt-20 overflow-hidden">
  <div class="max-w-7xl mx-auto px-6 relative z-10">
    <div class="text-center mb-16 reveal">
      <span class="text-teal-600 text-[10px] font-bold uppercase tracking-[0.3em] bg-teal-50 border border-teal-100 px-4 py-1.5 rounded-full shadow-sm">Komponen Berkualitas</span>
      <h2 class="text-4xl md:text-5xl font-black tracking-tight text-slate-900 mt-5">Suku Cadang <span class="text-slate-400">Pilihan</span></h2>
      
      <!-- PERUBAHAN UTAMA: max-w diperlebar ke 4xl, text-center dikembalikan agar jarak antar-kata normal, dan kalimat memanjang ke samping -->
      <p class="text-slate-500 mt-4 font-medium max-w-4xl mx-auto leading-relaxed text-center">
        Kami hanya menyediakan produk bergaransi resmi untuk menjaga keandalan berkendara jangka panjang.
    </div>

      <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
        @forelse($spareParts ?? $parts ?? [] as $index => $part)
          <div class="group bg-white border border-slate-100 rounded-3xl overflow-hidden hover:shadow-xl hover:-translate-y-2 transition-all duration-500 reveal" style="transition-delay: {{ ($index % 12) * 40 }}ms;">
            
            <div class="aspect-square bg-slate-100 flex items-center justify-center p-6 relative overflow-hidden">
              @if($part->icon && file_exists(public_path('storage/' . $part->icon)))
                <img src="{{ asset('storage/' . $part->icon) }}" 
                     class="w-full h-full object-contain transition-transform duration-700 group-hover:scale-110" 
                     alt="{{ $part->nama_part }}">
              @else
                <i class="fas fa-cubes text-5xl text-slate-300 group-hover:scale-110 transition-transform duration-500"></i>
              @endif
            </div>

            <div class="p-5 text-center">
              <h4 class="font-semibold text-slate-900 line-clamp-2 text-base group-hover:text-teal-600 transition-colors">
                {{ $part->nama_part }}
              </h4>
              
              @if($part->kategori)
                <span class="inline-block mt-2 text-[10px] font-medium px-3 py-1 bg-teal-50 text-teal-700 rounded-full">
                  {{ $part->kategori }}
                </span>
              @endif

              @if($part->harga_jual)
                <div class="mt-4 text-teal-600 font-bold text-lg">
                  Rp {{ number_format($part->harga_jual, 0, ',', '.') }}
                </div>
              @endif
            </div>
          </div>
        @empty
          <div class="col-span-full text-center py-20">
            <i class="fas fa-box-open text-6xl text-slate-300 mb-4"></i>
            <p class="text-slate-500">Belum ada suku cadang tersedia.</p>
          </div>
        @endforelse
      </div>

      <div class="text-center mt-12">
        <a href="{{ route('all-spareparts') }}" 
           class="inline-flex items-center gap-3 bg-teal-600 hover:bg-teal-700 text-white font-semibold px-8 py-4 rounded-2xl transition-all duration-300 shadow-lg shadow-teal-600/30">
          Lihat Semua Suku Cadang
          <i class="fas fa-arrow-right"></i>
        </a>
      </div>
    </div>
  </section>

    <!-- SECTION GALERI AKTIVITAS -->
  <section id="galeri" class="py-32 bg-slate-100 relative shadow-[inset_0_10px_30px_rgba(0,0,0,0.02)] border-t border-slate-200 scroll-mt-20 overflow-hidden">
    <div class="absolute inset-0 bg-dot-slate pointer-events-none opacity-40"></div>
    
    <div class="max-w-7xl mx-auto px-6 relative z-10">
      <div class="text-center mb-16 reveal">
        <span class="text-teal-600 text-[10px] font-bold uppercase tracking-[0.3em] bg-teal-50 border border-teal-100 px-4 py-1.5 rounded-full shadow-sm">DOKUMENTASI</span>
        <h2 class="text-4xl md:text-5xl font-black tracking-tight text-slate-900 mt-5 mx-auto">Galeri <span class="text-slate-400">Aktivitas</span></h2>
        <p class="text-slate-500 mt-4 font-medium max-w-xl mx-auto">Dokumentasi kegiatan bengkel dan momen bersama customer</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
        @forelse($activities ?? [] as $index => $item)
          <div class="group relative bg-white rounded-3xl p-4 border border-slate-200/80 shadow hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 reveal cursor-pointer" 
               style="transition-delay: {{ ($index % 3) * 100 }}ms;"
               onclick="openModal('{{ asset('storage/' . $item->image) }}')">
            <div class="relative overflow-hidden rounded-2xl aspect-[4/3]">
              <img src="{{ asset('storage/' . $item->image) }}" 
                   class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" 
                   alt="{{ $item->title }}" loading="lazy">
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300"></div>
            </div>
            <div class="px-2 mt-5 text-center">
              <p class="font-bold text-slate-800 line-clamp-2">{{ $item->title }}</p>
              @if($item->description)
                <p class="text-slate-500 text-sm mt-2 line-clamp-2">{{ $item->description }}</p>
              @endif
            </div>
          </div>
        @empty
          <div class="col-span-full py-24 text-center border-2 border-dashed border-slate-200 rounded-3xl bg-white">
            <i class="fas fa-camera-retro text-5xl text-slate-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-slate-700">Galeri Masih Kosong</h3>
            <p class="text-slate-500 mt-2">Tambahkan foto aktivitas dari menu Admin → Galeri Aktivitas</p>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- Modal -->
  <div id="imageModal" class="fixed inset-0 bg-slate-950/90 backdrop-blur-xl hidden opacity-0 transition-all duration-400 items-center justify-center z-[100] p-4" onclick="closeModal()">
    <div class="relative w-full max-w-5xl flex flex-col items-center justify-center scale-95 transition-transform duration-400" id="modalContent" onclick="event.stopPropagation()">
      <button onclick="closeModal()" class="absolute -top-16 right-0 w-12 h-12 rounded-full bg-white/10 hover:bg-teal-500 hover:rotate-90 text-white flex items-center justify-center transition-all duration-300 border border-white/20">
        <i class="fas fa-times text-xl"></i>
      </button>
      <img id="modalImage" src="" class="max-h-[85vh] w-auto rounded-[2rem] shadow-[0_0_50px_rgba(0,0,0,0.5)] ring-1 ring-white/10 object-contain">
    </div>
  </div>

  <!-- Footer -->
  <footer id="kontak" class="bg-slate-950 pt-16 pb-10 scroll-mt-20 relative overflow-hidden">
    <div class="absolute bottom-0 left-0 w-[600px] h-[400px] bg-teal-600/10 rounded-full blur-[150px] pointer-events-none float-anim"></div>

    <div class="max-w-7xl mx-auto px-6 relative z-10">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-12 lg:gap-16 pb-16">
        <div class="md:col-span-5 space-y-6 reveal">
          <h2 class="text-3xl font-black text-white tracking-tighter">BM GARAGE<span class="text-teal-500">.</span></h2>
          <p class="text-slate-400 text-sm leading-relaxed max-w-sm">
            Kualitas servis standar bengkel resmi dipadukan dengan kenyamanan pelayanan yang ramah dan transparan.
          </p>
          
          <div class="flex gap-4 pt-2">
            <a href="https://wa.me/6285920321935" target="_blank" class="w-12 h-12 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-300 hover:bg-emerald-500 hover:border-emerald-500 hover:text-white transition-all duration-300 shadow-lg hover:-translate-y-1">
              <i class="fab fa-whatsapp text-xl"></i>
            </a>
            <a href="https://www.instagram.com/sihab.e_" target="_blank" class="w-12 h-12 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-300 hover:bg-gradient-to-tr hover:from-pink-500 hover:to-purple-600 hover:border-transparent hover:text-white transition-all duration-300 shadow-lg hover:-translate-y-1">
              <i class="fab fa-instagram text-xl"></i>
            </a>
            <a href="https://www.tiktok.com/@sihab.e" target="_blank" class="w-12 h-12 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-300 hover:bg-white hover:border-white hover:text-black transition-all duration-300 shadow-lg hover:-translate-y-1">
              <i class="fab fa-tiktok text-lg"></i>
            </a>
          </div>
        </div>

        <div class="md:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-10 reveal" style="transition-delay: 200ms;">
          <div class="space-y-6">
            <div>
              <p class="text-slate-500 text-[10px] font-bold uppercase tracking-widest mb-2">Koordinat Lokasi</p>
              <p class="text-slate-200 text-sm leading-relaxed">Kedung Malang, Kec. Kedung,<br>Kabupaten Jepara, Jawa Tengah</p>
            </div>
            <div>
              <p class="text-slate-500 text-[10px] font-bold uppercase tracking-widest mb-2">Reservasi & Info</p>
              <p class="text-teal-400 text-xl font-black hover:text-white transition-colors cursor-pointer">0859-2032-1935</p>
            </div>
          </div>
          
          <div class="bg-slate-900/80 backdrop-blur-sm rounded-[2rem] p-8 border border-slate-800 shadow-inner group hover:border-teal-900/50 transition-colors">
            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mb-4 group-hover:text-teal-500 transition-colors">Waktu Operasional</p>
            <div class="space-y-4">
              <div class="flex justify-between items-center border-b border-slate-800 pb-3">
                <span class="text-slate-300 text-sm font-medium">Senin - Minggu</span>
                <span class="text-slate-950 font-bold text-[10px] bg-teal-400 uppercase tracking-widest px-3 py-1 rounded-full shadow-sm">Buka</span>
              </div>
              <div class="flex justify-between items-center pt-1">
                <span class="text-slate-400 text-sm font-medium">Jam Layanan</span>
                <span class="text-white font-bold text-sm tracking-wider bg-slate-800 px-3 py-1.5 rounded-lg border border-slate-700">09.00 - 18.00</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="border-t border-slate-800/80 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-center">
        <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">
          &copy; 2026 BM GARAGE. All Rights Reserved.
        </p>
        <p class="text-slate-500 text-xs flex items-center gap-2 font-medium">
          Engineered in Jepara <i class="fas fa-tools text-slate-600"></i>
        </p>
      </div>
    </div>
  </footer>

</div>

<script>
// --- 1. Menu Mobile ---
const btnMenu = document.getElementById('mobile-menu-btn');
const mobileMenu = document.getElementById('mobile-menu');
const iconMenu = btnMenu.querySelector('i');
const mobileLinks = document.querySelectorAll('.mobile-link');

function toggleMobileMenu() {
  const isHidden = mobileMenu.classList.contains('hidden');
  if (isHidden) {
    mobileMenu.classList.remove('hidden');
    mobileMenu.classList.add('flex');
    iconMenu.classList.replace('fa-bars', 'fa-times');
  } else {
    mobileMenu.classList.add('hidden');
    mobileMenu.classList.remove('flex');
    iconMenu.classList.replace('fa-times', 'fa-bars');
  }
}

btnMenu.addEventListener('click', toggleMobileMenu);
mobileLinks.forEach(link => {
  link.addEventListener('click', () => {
    if (!mobileMenu.classList.contains('hidden')) toggleMobileMenu();
  });
});

// --- 2. Animasi Scroll Reveal ---
function reveal() {
  const reveals = document.querySelectorAll(".reveal");
  for (let i = 0; i < reveals.length; i++) {
    const windowHeight = window.innerHeight;
    const elementTop = reveals[i].getBoundingClientRect().top;
    const elementVisible = 100;

    if (elementTop < windowHeight - elementVisible) {
      reveals[i].classList.add("active");
    }
  }
}

window.addEventListener("scroll", reveal);
window.addEventListener("DOMContentLoaded", reveal);

// --- 3. Modal Image Zoom ---
function openModal(imageSrc) {
  const modal = document.getElementById('imageModal');
  const modalImg = document.getElementById('modalImage');
  const modalContent = document.getElementById('modalContent');
  
  modalImg.src = imageSrc;
  modal.classList.remove('hidden');
  modal.classList.add('flex');
  
  setTimeout(() => {
    modal.classList.add('opacity-100');
    modalContent.classList.remove('scale-95');
    modalContent.classList.add('scale-100');
  }, 10);
}

function closeModal() {
  const modal = document.getElementById('imageModal');
  const modalContent = document.getElementById('modalContent');
  
  modal.classList.remove('opacity-100');
  modalContent.classList.remove('scale-100');
  modalContent.classList.add('scale-95');
  
  setTimeout(() => {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }, 400);
}
</script>
@endsection