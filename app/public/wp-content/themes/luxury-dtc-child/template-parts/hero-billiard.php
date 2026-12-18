<?php
/**
 * Template Part: Hero Luxury Billiard Section
 * Description: Hero and interactive specification section with Lenis, GSAP, Tailwind.
 *
 * @package LuxuryDTCChild
 */
?>

<!-- HERO PINNED CONTAINER -->
<section id="hero-pinned-wrap" class="relative w-full min-h-screen bg-[#0a0a0c] text-neutral-100 overflow-hidden select-none">
  <!-- Subtle Ambient Glow -->
  <div class="pointer-events-none absolute -top-40 left-1/2 -translate-x-1/2 w-[45rem] h-[45rem] bg-emerald-500/10 rounded-full blur-[130px]"></div>

  <!-- Background Giant Brutalist Typography -->
  <div class="absolute inset-0 flex flex-col justify-between py-12 md:py-20 px-6 md:px-16 pointer-events-none z-0">
    <div class="flex justify-between items-center text-xs md:text-sm uppercase tracking-[0.35em] text-neutral-500 font-mono">
      <span>Biliard System // Ed. 2026</span>
      <span>Luxury Craftsmanship</span>
    </div>

    <div class="w-full text-center">
      <h1 class="hero-title leading-[0.82] font-black uppercase tracking-tighter text-[15vw] md:text-[13vw] lg:text-[12.5vw] font-sans text-neutral-200">
        <span class="block overflow-hidden"><span class="title-line inline-block">PRECISIONE</span></span>
        <span class="block overflow-hidden"><span class="title-line inline-block text-transparent bg-clip-text bg-gradient-to-b from-white via-neutral-300 to-neutral-600">&amp; DESIGN</span></span>
      </h1>
    </div>

    <div class="flex flex-col md:flex-row justify-between items-end gap-6 text-xs md:text-sm uppercase tracking-wider text-neutral-400">
      <div class="max-w-xs text-left normal-case tracking-normal text-neutral-400 font-light text-sm">
        Tavoli da biliardo sartoriali e componenti d'alta ingegneria, progettati per residenze esclusive e club d'élite.
      </div>
      <div class="flex items-center gap-3">
        <span class="inline-block w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
        <span class="font-mono text-xs tracking-widest text-neutral-400">Scroll per esplorare</span>
      </div>
    </div>
  </div>

  <!-- Floating Parallax Elements (Mousemove + Scroll Micro-interactions) -->
  <div class="pointer-events-none absolute inset-0 z-20 overflow-hidden">
    <!-- Ball 3 (Red) -->
    <div data-depth="0.04" class="parallax-ball absolute top-[18%] left-[8%] md:left-[12%] w-16 h-16 md:w-24 md:h-24 rounded-full bg-gradient-to-br from-rose-500 via-red-700 to-black shadow-[0_25px_50px_rgba(0,0,0,0.8),inset_5px_5px_15px_rgba(255,255,255,0.4)] flex items-center justify-center border border-white/10">
      <div class="w-7 h-7 md:w-9 md:h-9 rounded-full bg-white text-black font-black text-xs md:text-sm flex items-center justify-center shadow-inner">3</div>
    </div>

    <!-- Ball 9 (Yellow Stripe) -->
    <div data-depth="0.07" class="parallax-ball absolute bottom-[22%] left-[10%] md:left-[18%] w-14 h-14 md:w-20 md:h-20 rounded-full bg-neutral-100 shadow-[0_25px_50px_rgba(0,0,0,0.8)] overflow-hidden flex items-center justify-center border border-white/20">
      <div class="absolute inset-x-0 h-1/2 bg-amber-400 flex items-center justify-center">
        <div class="w-6 h-6 md:w-8 md:h-8 rounded-full bg-white text-black font-black text-[10px] md:text-xs flex items-center justify-center">9</div>
      </div>
    </div>

    <!-- Ball 1 (Solid Gold) -->
    <div data-depth="0.05" class="parallax-ball absolute top-[28%] right-[8%] md:right-[14%] w-14 h-14 md:w-20 md:h-20 rounded-full bg-gradient-to-br from-amber-300 via-yellow-600 to-neutral-900 shadow-[0_25px_50px_rgba(0,0,0,0.8),inset_4px_4px_12px_rgba(255,255,255,0.5)] flex items-center justify-center border border-white/10">
      <div class="w-6 h-6 md:w-8 md:h-8 rounded-full bg-white text-black font-black text-[10px] md:text-xs flex items-center justify-center shadow-inner">1</div>
    </div>
  </div>

  <!-- Centerpiece Isolated 8-Ball -->
  <div class="hero-centerpiece-wrap pointer-events-none absolute inset-0 z-30 flex items-center justify-center">
    <div id="hero-main-ball" class="relative w-64 h-64 sm:w-80 sm:h-80 md:w-96 md:h-96 rounded-full bg-radial from-neutral-800 via-neutral-950 to-black shadow-[0_35px_90px_rgba(0,0,0,0.95),inset_-18px_-18px_40px_rgba(0,0,0,0.9),inset_14px_14px_28px_rgba(255,255,255,0.25)] flex items-center justify-center will-change-transform">
      <!-- 8-Ball Number Core -->
      <div class="w-24 h-24 sm:w-28 sm:h-28 md:w-36 md:h-36 rounded-full bg-neutral-100 flex items-center justify-center shadow-[inset_0_4px_10px_rgba(0,0,0,0.3)] border border-neutral-300">
        <span class="font-black text-black text-4xl sm:text-5xl md:text-6xl font-sans tracking-tight">8</span>
      </div>
      <!-- Specular Reflection Highlight -->
      <div class="pointer-events-none absolute top-6 left-10 w-24 h-14 bg-white/20 rounded-full blur-[6px] -rotate-45"></div>
      <div class="pointer-events-none absolute bottom-5 inset-x-12 h-6 bg-emerald-500/10 rounded-full blur-md"></div>
    </div>
  </div>
</section>

<!-- TARGET PINNED DESTINATION SECTION -->
<section id="features-target" class="relative w-full min-h-screen bg-[#0e0e11] text-white py-32 px-6 md:px-16 flex items-center justify-center z-10">
  <div class="max-w-6xl w-full grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
    <div class="order-2 lg:order-1 space-y-6">
      <span class="text-xs uppercase tracking-[0.3em] text-emerald-400 font-mono">Dettaglio Costruttivo</span>
      <h2 class="text-4xl md:text-6xl font-black uppercase tracking-tight leading-none text-neutral-100">
        Geometria Assoluta.<br/><span class="text-neutral-500">Ardesia Rettificata.</span>
      </h2>
      <p class="text-neutral-400 text-base md:text-lg leading-relaxed font-light">
        Ogni piano di gioco Biliard System è realizzato con ardesia ligure calibrata a controllo numerico al centesimo di millimetro, montata su telaio strutturale antivibrazione brevettato.
      </p>
      <div class="pt-4 flex gap-4">
        <a href="#catalogo" class="px-8 py-4 bg-white text-black text-xs uppercase tracking-widest font-bold hover:bg-neutral-200 transition-colors">Configura</a>
        <a href="#progetti" class="px-8 py-4 border border-white/20 text-white text-xs uppercase tracking-widest font-bold hover:bg-white/5 transition-colors">Collezione</a>
      </div>
    </div>

    <!-- Drop target anchor where the 8-ball lands -->
    <div class="order-1 lg:order-2 flex items-center justify-center min-h-[300px] md:min-h-[420px] relative">
      <div id="ball-target-anchor" class="w-40 h-40 md:w-56 md:h-56 rounded-full border border-dashed border-white/10 flex items-center justify-center">
        <span class="text-[10px] uppercase font-mono tracking-widest text-neutral-600">Spec Node</span>
      </div>
    </div>
  </div>
</section>
