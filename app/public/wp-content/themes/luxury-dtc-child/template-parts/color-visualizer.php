<?php
/**
 * Template Part: Interactive Billiard Color Visualizer
 * Description: Real-time billiard cloth color customizer with SVG layer tinting and GSAP transitions.
 *
 * @package LuxuryDTCChild
 */
?>

<!-- INTERACTIVE COLOR VISUALIZER SECTION -->
<section id="configuratore" class="relative w-full bg-[#0a0a0c] text-white py-32 px-6 md:px-16 overflow-hidden select-none">
  <!-- Dynamic Ambient Glow Shift (Removed for clean look) -->

  <div class="max-w-6xl mx-auto relative z-10 flex flex-col items-center">
    <!-- Header -->
    <div class="text-center max-w-2xl mb-12 space-y-4">
      <span class="text-xs uppercase tracking-[0.2em] text-neutral-400 font-mono">Configuratore Sartoriale</span>
      <h2 class="text-4xl md:text-5xl lg:text-6xl font-light uppercase tracking-tight text-white">
        Personalizza il Panno
      </h2>
      <p class="text-neutral-400 text-base md:text-lg font-light max-w-lg mx-auto">
        Scegli la colorazione in panno pettinato Simonis 860 per armonizzare il tavolo con l'ambiente circostante.
      </p>
    </div>

    <!-- Active Finish Spec Badge -->
    <div class="inline-flex items-center gap-4 px-6 py-3 rounded-full bg-neutral-900 border border-white/5 mb-10">
      <span id="visualizer-color-indicator" class="w-3 h-3 rounded-full bg-[#1b4d3e]"></span>
      <span class="text-xs font-mono text-neutral-500 uppercase tracking-widest">Finitura:</span>
      <span id="visualizer-color-name" class="text-sm font-sans font-semibold text-white uppercase tracking-widest">Classic Green</span>
    </div>

    <!-- Billiard Table SVG Container -->
    <div class="relative w-full max-w-4xl aspect-[16/9] flex items-center justify-center p-4 rounded-3xl bg-neutral-900/40 border border-white/10 backdrop-blur-xl shadow-[0_30px_90px_rgba(0,0,0,0.8)]">
      <svg id="billiard-table-svg" viewBox="0 0 1000 560" class="w-full h-full drop-shadow-2xl overflow-visible" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <radialGradient id="table-cushion-shade" cx="50%" cy="50%" r="50%">
            <stop offset="70%" stop-color="#000000" stop-opacity="0" />
            <stop offset="100%" stop-color="#000000" stop-opacity="0.6" />
          </radialGradient>
          <filter id="table-drop-shadow" x="-5%" y="-5%" width="110%" height="110%">
            <feDropShadow dx="0" dy="25" stdDeviation="30" flood-color="#000000" flood-opacity="0.9" />
          </filter>
        </defs>

        <!-- Solid Hardwood Exterior Frame -->
        <rect x="50" y="40" width="900" height="480" rx="36" fill="#1c1917" stroke="#292524" stroke-width="6" filter="url(#table-drop-shadow)"/>
        
        <!-- Frame Woodgrain Inset Trim -->
        <rect x="75" y="65" width="850" height="430" rx="24" fill="#0c0a09" stroke="#44403c" stroke-width="2"/>

        <!-- DYNAMIC CLOTH PLAYFIELD LAYER (TINTED ON CLICK) -->
        <rect id="cloth-playfield" x="120" y="110" width="760" height="340" rx="8" fill="#1b4d3e" class="transition-colors will-change-[fill]"/>
        
        <!-- Cloth Depth Vignette Overlay -->
        <rect x="120" y="110" width="760" height="340" rx="8" fill="url(#table-cushion-shade)" pointer-events="none"/>

        <!-- Playfield Sights (Diamond Inlays) -->
        <g fill="#d4d4d8" opacity="0.8">
          <!-- Top Row -->
          <circle cx="310" cy="85" r="4"/><circle cx="500" cy="85" r="4"/><circle cx="690" cy="85" r="4"/>
          <!-- Bottom Row -->
          <circle cx="310" cy="475" r="4"/><circle cx="500" cy="475" r="4"/><circle cx="690" cy="475" r="4"/>
          <!-- Left Col -->
          <circle cx="95" cy="225" r="4"/><circle cx="95" cy="335" r="4"/>
          <!-- Right Col -->
          <circle cx="905" cy="225" r="4"/><circle cx="905" cy="335" r="4"/>
        </g>

        <!-- 6 Precision Cut Pockets (Cast Metal & Leather) -->
        <!-- Corner Pockets -->
        <path d="M 115 105 A 28 28 0 0 1 135 125 L 120 125 A 15 15 0 0 0 115 110 Z" fill="#09090b"/>
        <circle cx="120" cy="110" r="26" fill="#050505" stroke="#27272a" stroke-width="4"/>
        <circle cx="880" cy="110" r="26" fill="#050505" stroke="#27272a" stroke-width="4"/>
        <circle cx="120" cy="450" r="26" fill="#050505" stroke="#27272a" stroke-width="4"/>
        <circle cx="880" cy="450" r="26" fill="#050505" stroke="#27272a" stroke-width="4"/>
        <!-- Side Pockets -->
        <circle cx="500" cy="105" r="22" fill="#050505" stroke="#27272a" stroke-width="4"/>
        <circle cx="500" cy="455" r="22" fill="#050505" stroke="#27272a" stroke-width="4"/>

        <!-- Subtle Ambient Billiard Balls on Table -->
        <!-- Cue Ball -->
        <circle cx="320" cy="280" r="14" fill="#fafafa" stroke="#e4e4e7" stroke-width="1.5" filter="drop-shadow(2px 5px 6px rgba(0,0,0,0.6))"/>
        <!-- 8 Ball -->
        <circle cx="650" cy="280" r="14" fill="#18181b" stroke="#27272a" stroke-width="1.5" filter="drop-shadow(2px 5px 6px rgba(0,0,0,0.6))"/>
        <circle cx="650" cy="280" r="6" fill="#f4f4f5"/>
      </svg>
    </div>

    <!-- Color Picker Pills -->
    <div class="mt-16 flex flex-wrap items-center justify-center gap-4">
      <!-- Classic Green -->
      <button type="button" data-color-btn data-color="#1b4d3e" data-name="Classic Green" class="visualizer-pill group active-pill flex items-center gap-3 px-6 py-4 rounded-full bg-neutral-900 border border-white/20 hover:border-white/50 transition-all">
        <span class="w-4 h-4 rounded-full bg-[#1b4d3e]"></span>
        <span class="font-sans text-xs uppercase tracking-widest text-neutral-300 font-semibold group-hover:text-white">Classic Green</span>
      </button>

      <!-- Tournament Blue -->
      <button type="button" data-color-btn data-color="#1e3f66" data-name="Tournament Blue" class="visualizer-pill group flex items-center gap-3 px-6 py-4 rounded-full bg-neutral-900 border border-white/5 hover:border-white/50 transition-all">
        <span class="w-4 h-4 rounded-full bg-[#1e3f66]"></span>
        <span class="font-sans text-xs uppercase tracking-widest text-neutral-300 font-semibold group-hover:text-white">Tournament Blue</span>
      </button>

      <!-- Burgundy -->
      <button type="button" data-color-btn data-color="#6b1d2f" data-name="Burgundy" class="visualizer-pill group flex items-center gap-3 px-6 py-4 rounded-full bg-neutral-900 border border-white/5 hover:border-white/50 transition-all">
        <span class="w-4 h-4 rounded-full bg-[#6b1d2f]"></span>
        <span class="font-sans text-xs uppercase tracking-widest text-neutral-300 font-semibold group-hover:text-white">Burgundy</span>
      </button>

      <!-- Matte Black -->
      <button type="button" data-color-btn data-color="#111111" data-name="Matte Black" class="visualizer-pill group flex items-center gap-3 px-6 py-4 rounded-full bg-neutral-900 border border-white/5 hover:border-white/50 transition-all">
        <span class="w-4 h-4 rounded-full bg-[#111111]"></span>
        <span class="font-sans text-xs uppercase tracking-widest text-neutral-300 font-semibold group-hover:text-white">Matte Black</span>
      </button>
    </div>
  </div>
</section>
