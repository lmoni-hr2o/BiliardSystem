<?php
/**
 * Template Part: Technical Specifications Bento Grid
 * Description: Interactive 3-column bento grid with 3D tilt micro-interactions & GSAP reveal.
 *
 * @package LuxuryDTCChild
 */
?>

<!-- TECHNICAL SPECS BENTO GRID SECTION -->
<section id="specs-bento-section" class="relative w-full bg-[#0a0a0c] text-white py-32 px-6 md:px-16 overflow-hidden">
  <!-- Subtle Grid Pattern & Ambient Glow -->
  <div class="pointer-events-none absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:4rem_4rem]"></div>


  <div class="max-w-7xl mx-auto relative z-10">
    <!-- Header -->
    <div class="max-w-3xl mb-16 space-y-4">
      <span class="text-xs uppercase tracking-[0.2em] text-neutral-400 font-mono">Precision Engineering</span>
      <h2 class="text-3xl md:text-5xl font-black uppercase tracking-tight text-neutral-100">
        Specifiche Costruttive &amp; Architettura
      </h2>
      <p class="text-neutral-400 text-sm md:text-base font-light">
        Tolleranze millimetriche e materiali certificati per competizioni mondiali. Ciascun componente rispetta i più rigorosi standard di aerodinamica, stabilità e restituzione elastica.
      </p>
    </div>

    <!-- 3-Column Bento Grid Container -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 auto-rows-[280px]">

      <!-- Card 1 (Span 2 cols on lg): Ardesia Ligure Rettificata -->
      <article data-tilt-card class="bento-spec-card group relative lg:col-span-2 rounded-2xl bg-neutral-900/60 border border-white/10 p-8 flex flex-col justify-between overflow-hidden backdrop-blur-xl [transform-style:preserve-3d] will-change-transform">

        <div class="relative z-10 [transform:translateZ(30px)]">
          <div class="flex items-center justify-between font-mono text-xs text-neutral-500 uppercase tracking-widest mb-4">
            <span>Tolleranza ±0.02 mm</span>
            <span class="text-[#153e7e] font-semibold">01 // Fondazione</span>
          </div>
          <h3 class="text-2xl md:text-3xl font-black uppercase tracking-tight text-neutral-100">
            Ardesia Rettificata Monolitica
          </h3>
          <p class="text-neutral-400 text-sm mt-2 max-w-md font-light leading-relaxed">
            Tre lastre accoppiate a registro con perni di centratura conica. Superficie lappata al diamante per garantire la planarità assoluta priva di qualsiasi deviazione sferica.
          </p>
        </div>
        <div class="relative z-10 flex items-center justify-between pt-6 border-t border-white/10 font-mono text-xs text-neutral-400 [transform:translateZ(20px)]">
          <span>Spessore: 30mm - 50mm Pro</span>
          <span class="text-[#153e7e] group-hover:translate-x-1 transition-transform">Certificato WPA ✓</span>
        </div>
      </article>

      <!-- Card 2: Panno Termico Iwan Simonis -->
      <article data-tilt-card class="bento-spec-card group relative rounded-2xl bg-neutral-900/60 border border-white/10 p-8 flex flex-col justify-between overflow-hidden backdrop-blur-xl [transform-style:preserve-3d] will-change-transform">
        <div class="pointer-events-none absolute -right-10 -bottom-10 w-44 h-44 bg-cyan-500/10 rounded-full blur-2xl group-hover:scale-125 transition-transform duration-700"></div>
        <div class="relative z-10 [transform:translateZ(30px)]">
          <div class="flex items-center justify-between font-mono text-xs text-neutral-500 uppercase tracking-widest mb-4">
            <span>Attrito Zero</span>
            <span class="text-cyan-400 font-bold">02 // Superficie</span>
          </div>
          <h3 class="text-xl md:text-2xl font-black uppercase tracking-tight text-neutral-100">
            Panno Termico Simonis 860
          </h3>
          <p class="text-neutral-400 text-xs md:text-sm mt-2 font-light leading-relaxed">
            90% lana pettinata / 10% nylon. Trama ad altissima densità priva di pelo superficiale che impedisce bruciature da attrito e assicura traiettorie impeccabili.
          </p>
        </div>
        <div class="relative z-10 pt-4 border-t border-white/10 font-mono text-xs text-neutral-400 [transform:translateZ(20px)]">
          <span>Riscaldamento termostatico integrato</span>
        </div>
      </article>

      <!-- Card 3: Sponde in Gomma Artemis Intercontinental -->
      <article data-tilt-card class="bento-spec-card group relative rounded-2xl bg-neutral-900/60 border border-white/10 p-8 flex flex-col justify-between overflow-hidden backdrop-blur-xl [transform-style:preserve-3d] will-change-transform">
        <div class="pointer-events-none absolute -left-10 -top-10 w-44 h-44 bg-amber-500/10 rounded-full blur-2xl group-hover:scale-125 transition-transform duration-700"></div>
        <div class="relative z-10 [transform:translateZ(30px)]">
          <div class="flex items-center justify-between font-mono text-xs text-neutral-500 uppercase tracking-widest mb-4">
            <span>Klematch P86</span>
            <span class="text-amber-400 font-bold">03 // Rimbalzo</span>
          </div>
          <h3 class="text-xl md:text-2xl font-black uppercase tracking-tight text-neutral-100">
            Profilo Gomma Artemis K66
          </h3>
          <p class="text-neutral-400 text-xs md:text-sm mt-2 font-light leading-relaxed">
            Miscela vulcanizzata a risposta lineare costante nel tempo. Angolo d'impatto e ritorno elastico privo di assorbimento d'inerzia.
          </p>
        </div>
        <div class="relative z-10 pt-4 border-t border-white/10 font-mono text-xs text-neutral-400 [transform:translateZ(20px)]">
          <span>Indice di resilienza: 99.4%</span>
        </div>
      </article>

      <!-- Card 4 (Span 2 cols on lg): Telaio Strutturale Antivibrazione -->
      <article data-tilt-card class="bento-spec-card group relative lg:col-span-2 rounded-2xl bg-neutral-900/60 border border-white/10 p-8 flex flex-col justify-between overflow-hidden backdrop-blur-xl [transform-style:preserve-3d] will-change-transform">
        <div class="pointer-events-none absolute -right-14 -bottom-14 w-52 h-52 bg-rose-500/10 rounded-full blur-2xl group-hover:scale-125 transition-transform duration-700"></div>
        <div class="relative z-10 [transform:translateZ(30px)]">
          <div class="flex items-center justify-between font-mono text-xs text-neutral-500 uppercase tracking-widest mb-4">
            <span>Acciaio Hardox &amp; Lamellare</span>
            <span class="text-rose-400 font-bold">04 // Telaio</span>
          </div>
          <h3 class="text-2xl md:text-3xl font-black uppercase tracking-tight text-neutral-100">
            Gabbia Strutturale Iso-Rigida
          </h3>
          <p class="text-neutral-400 text-sm mt-2 max-w-lg font-light leading-relaxed">
            Cross-beam multi-asse brevettato con 24 punti di livellamento micrometrico a testa sferica. Neutralizza qualunque flessione o vibrazione torsionale generata dall'ambiente.
          </p>
        </div>
        <div class="relative z-10 flex items-center justify-between pt-6 border-t border-white/10 font-mono text-xs text-neutral-400 [transform:translateZ(20px)]">
          <span>Carico Max Testato: 1.800 kg</span>
          <span class="text-rose-400">Zero Torsion Architecture</span>
        </div>
      </article>

    </div>
  </div>
</section>
