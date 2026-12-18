<?php
/**
 * Template Part: Horizontal Showcase Section
 * Description: Horizontal pinned product showcase on vertical scroll.
 *
 * @package LuxuryDTCChild
 */
?>

<!-- HORIZONTAL PINNED SHOWCASE WRAPPER -->
<section id="showcase-pinned-section" class="relative w-full bg-[#0a0a0c] text-white overflow-hidden py-24 select-none">
  <!-- Section Intro Header -->
  <div class="max-w-7xl mx-auto px-6 md:px-16 mb-12 flex flex-col md:flex-row md:items-end justify-between gap-6">
    <div>
      <span class="text-xs uppercase tracking-[0.2em] text-[#153e7e] font-mono">Collezione Esclusiva</span>
      <h2 class="text-3xl md:text-5xl font-black uppercase tracking-tight text-neutral-100 mt-2">
        Ingegneria &amp; Manifattura
      </h2>
    </div>
    <div class="text-xs md:text-sm text-neutral-500 font-mono uppercase tracking-widest flex items-center gap-2">
      <span>01 / 04</span>
      <span class="w-12 h-[1px] bg-neutral-700 inline-block"></span>
      <span>Scorri Orizzontalmente</span>
    </div>
  </div>

  <!-- Horizontal Viewport Strip -->
  <div class="showcase-strip-container w-full h-[70vh] min-h-[520px] flex items-center overflow-hidden">
    <div id="showcase-track" class="flex gap-8 md:gap-14 pl-6 md:pl-16 pr-[35vw] will-change-transform">

      <!-- Card 1: Tavoli da Gioco -->
      <article data-showcase-card class="showcase-card group relative w-[80vw] sm:w-[55vw] md:w-[42vw] lg:w-[32vw] h-[55vh] min-h-[460px] flex-shrink-0 rounded-2xl bg-neutral-900/80 border border-white/10 p-8 flex flex-col justify-between overflow-hidden backdrop-blur-md transition-all duration-300">

        <div class="relative z-10">
          <div class="flex items-center justify-between font-mono text-xs uppercase tracking-widest text-neutral-500 mb-6">
            <span>Cat. 01</span>
            <span class="px-2.5 py-1 rounded-full bg-white/5 border border-white/10 text-[#153e7e]">Ardesia 30mm</span>
          </div>
          <h3 class="text-2xl md:text-3xl font-light uppercase tracking-tight text-neutral-100 group-hover:text-[#153e7e] transition-colors">
            Tavoli da Gioco
          </h3>
          <p class="text-neutral-400 text-sm mt-3 font-light leading-relaxed">
            Strutture monumentali in noce canaletto massello e ardesia calibrata al laser. Precisione da torneo internazionale.
          </p>
        </div>
        <div class="relative z-10 flex items-center justify-between pt-6 border-t border-white/10">
          <span class="text-xs font-mono uppercase tracking-wider text-neutral-400">Serie Titan / Monolith</span>
          <span class="w-10 h-10 rounded-full bg-white text-black flex items-center justify-center font-bold text-lg group-hover:translate-x-1 transition-transform">→</span>
        </div>
      </article>

      <!-- Card 2: Stecche Luxury -->
      <article data-showcase-card class="showcase-card group relative w-[80vw] sm:w-[55vw] md:w-[42vw] lg:w-[32vw] h-[55vh] min-h-[460px] flex-shrink-0 rounded-2xl bg-neutral-900/80 border border-white/10 p-8 flex flex-col justify-between overflow-hidden backdrop-blur-md transition-all duration-300">
        <div class="pointer-events-none absolute -right-20 -top-20 w-60 h-60 bg-cyan-500/10 rounded-full blur-3xl"></div>
        <div class="relative z-10">
          <div class="flex items-center justify-between font-mono text-xs uppercase tracking-widest text-neutral-500 mb-6">
            <span>Cat. 02</span>
            <span class="px-2.5 py-1 rounded-full bg-white/5 border border-white/10 text-cyan-400">Fibra di Carbonio</span>
          </div>
          <h3 class="text-2xl md:text-3xl font-black uppercase tracking-tight text-neutral-100 group-hover:text-cyan-400 transition-colors">
            Stecche Luxury
          </h3>
          <p class="text-neutral-400 text-sm mt-3 font-light leading-relaxed">
            Puntali ad alta deflessione controllata in fibra di carbonio aerospaziale e giunti bilanciati micrometricamente.
          </p>
        </div>
        <div class="relative z-10 flex items-center justify-between pt-6 border-t border-white/10">
          <span class="text-xs font-mono uppercase tracking-wider text-neutral-400">Edizione Apex Predator</span>
          <span class="w-10 h-10 rounded-full bg-white text-black flex items-center justify-center font-bold text-lg group-hover:translate-x-1 transition-transform">→</span>
        </div>
      </article>

      <!-- Card 3: Panni Termici -->
      <article data-showcase-card class="showcase-card group relative w-[80vw] sm:w-[55vw] md:w-[42vw] lg:w-[32vw] h-[55vh] min-h-[460px] flex-shrink-0 rounded-2xl bg-neutral-900/80 border border-white/10 p-8 flex flex-col justify-between overflow-hidden backdrop-blur-md transition-all duration-300">
        <div class="pointer-events-none absolute -right-20 -top-20 w-60 h-60 bg-amber-500/10 rounded-full blur-3xl"></div>
        <div class="relative z-10">
          <div class="flex items-center justify-between font-mono text-xs uppercase tracking-widest text-neutral-500 mb-6">
            <span>Cat. 03</span>
            <span class="px-2.5 py-1 rounded-full bg-white/5 border border-white/10 text-amber-400">Iwan Simonis Pro</span>
          </div>
          <h3 class="text-2xl md:text-3xl font-black uppercase tracking-tight text-neutral-100 group-hover:text-amber-400 transition-colors">
            Panni Termici
          </h3>
          <p class="text-neutral-400 text-sm mt-3 font-light leading-relaxed">
            Panni pettinati ad altissima scorrevolezza integrati con piastra termostatica per il controllo di umidità e velocità costante.
          </p>
        </div>
        <div class="relative z-10 flex items-center justify-between pt-6 border-t border-white/10">
          <span class="text-xs font-mono uppercase tracking-wider text-neutral-400">Controllo Termico TermoPlus</span>
          <span class="w-10 h-10 rounded-full bg-white text-black flex items-center justify-center font-bold text-lg group-hover:translate-x-1 transition-transform">→</span>
        </div>
      </article>

      <!-- Card 4: Accessori Sartoriali -->
      <article data-showcase-card class="showcase-card group relative w-[80vw] sm:w-[55vw] md:w-[42vw] lg:w-[32vw] h-[55vh] min-h-[460px] flex-shrink-0 rounded-2xl bg-neutral-900/80 border border-white/10 p-8 flex flex-col justify-between overflow-hidden backdrop-blur-md transition-all duration-300">
        <div class="pointer-events-none absolute -right-20 -top-20 w-60 h-60 bg-rose-500/10 rounded-full blur-3xl"></div>
        <div class="relative z-10">
          <div class="flex items-center justify-between font-mono text-xs uppercase tracking-widest text-neutral-500 mb-6">
            <span>Cat. 04</span>
            <span class="px-2.5 py-1 rounded-full bg-white/5 border border-white/10 text-rose-400">Aramith Black Edition</span>
          </div>
          <h3 class="text-2xl md:text-3xl font-black uppercase tracking-tight text-neutral-100 group-hover:text-rose-400 transition-colors">
            Accessori Sartoriali
          </h3>
          <p class="text-neutral-400 text-sm mt-3 font-light leading-relaxed">
            Set di biglie in resina fenolica Aramith Tournament, gessi al grafene e triangoli magnetici ricavati dal pieno.
          </p>
        </div>
        <div class="relative z-10 flex items-center justify-between pt-6 border-t border-white/10">
          <span class="text-xs font-mono uppercase tracking-wider text-neutral-400">Signature Collection</span>
          <span class="w-10 h-10 rounded-full bg-white text-black flex items-center justify-center font-bold text-lg group-hover:translate-x-1 transition-transform">→</span>
        </div>
      </article>

    </div>
  </div>
</section>
