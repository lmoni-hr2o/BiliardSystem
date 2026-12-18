<?php
/**
 * Template Name: Luxury DTC Homepage (Biliard System)
 * Template Post Type: page
 *
 * Clean, homogeneous 3D landing page styled 1:1 after the official BilliardSystem App & Admin UI.
 *
 * @package LuxuryDTCChild
 */

get_header();
?>

<!-- BREAK OUT OF ASTRA CONTAINERS TO GUARANTEE 100% WIDTH -->
<!-- Astra header.php opens: #page > #content > .ast-container — close those two -->
</div></div>
<style>
  #page { width: 100% !important; max-width: 100% !important; padding: 0 !important; margin: 0 !important; overflow-x: hidden; }
  #secondary, .sidebar-main { display: none !important; }
  /* Belt-and-suspenders: nasconde qualsiasi contenuto WP editor sulla homepage */
  body.home .entry-content,
  body.home .entry-header,
  body.front-page .entry-content,
  body.front-page .entry-header { display: none !important; }
</style>

<!-- MAIN CURTAIN WRAPPER -->
<main id="main-content-curtain-wrapper" class="relative z-10 w-full bg-[#f4f6fa] text-[#111827] overflow-hidden font-sans">

  <!-- ========================================== -->
  <!-- 1. HERO SECTION (APP STYLE + 3D IPHONE)    -->
  <!-- ========================================== -->
  <section id="hero-pinned-wrap" class="relative w-full min-h-screen bg-[#f4f6fa] text-[#111827] overflow-hidden flex flex-col justify-center px-6 md:px-16">

    <!-- Subtle App-Matched Ambient Glow -->
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
      <div class="absolute -top-[20%] -left-[10%] w-[45vw] h-[45vw] bg-[#1452b8]/10 rounded-full blur-[120px]"></div>
      <div class="absolute top-[15%] -right-[10%] w-[42vw] h-[42vw] bg-[#0d3b8c]/10 rounded-full blur-[130px]"></div>
    </div>

    <!-- 3D Floating Billiard Balls (Matching Official 3-Ball App Icon) -->
    <div class="pointer-events-none absolute inset-0 z-10 overflow-hidden">
      <div data-orb class="hidden md:flex absolute top-[16%] left-[45%] w-11 h-11 rounded-full bg-gradient-to-br from-white via-slate-100 to-slate-300 shadow-[0_14px_30px_rgba(15,41,92,0.16),inset_-4px_-6px_12px_rgba(0,0,0,0.1),inset_4px_4px_10px_rgba(255,255,255,0.9)] items-center justify-center border border-white">
        <span class="w-2 h-2 rounded-full bg-[#e02424]/75 -translate-x-1 -translate-y-1"></span>
      </div>
      <div data-orb class="hidden md:flex absolute bottom-[18%] left-[48%] w-12 h-12 rounded-full bg-gradient-to-br from-[#ffd23f] via-[#f4b904] to-[#b57c00] shadow-[0_16px_32px_rgba(181,124,0,0.22),inset_-4px_-6px_12px_rgba(0,0,0,0.2),inset_4px_4px_10px_rgba(255,255,255,0.6)] items-center justify-center">
        <span class="w-3.5 h-2 rounded-full bg-white/40 blur-[1px] -translate-x-1.5 -translate-y-2.5 -rotate-45"></span>
      </div>
      <div data-orb class="hidden lg:flex absolute top-[20%] right-[7%] w-14 h-14 rounded-full bg-gradient-to-br from-[#ff4d5a] via-[#d91424] to-[#7a0712] shadow-[0_18px_36px_rgba(217,20,36,0.22),inset_-5px_-7px_14px_rgba(0,0,0,0.28),inset_4px_4px_10px_rgba(255,255,255,0.5)] items-center justify-center">
        <span class="w-2 h-2 rounded-full bg-white/90 translate-x-1 -translate-y-2"></span>
      </div>
    </div>

    <div class="max-w-7xl mx-auto w-full grid grid-cols-1 lg:grid-cols-2 gap-12 items-center relative z-20 pt-24 lg:pt-10 pb-14">

      <!-- Left Side: Clean App Typography -->
      <div class="flex flex-col items-start z-20">
        <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full border border-[#1452b8]/15 bg-white text-xs tracking-wide text-[#1452b8] font-semibold mb-6 shadow-[0_4px_16px_rgba(15,41,92,0.06)]">
          <span class="w-2 h-2 rounded-full bg-[#287d3c] animate-pulse"></span>
          App Ufficiale &amp; Gestionale Sala
        </div>

        <h1 class="hero-title leading-[1.02] font-extrabold tracking-tight text-4xl sm:text-5xl md:text-6xl lg:text-[4.5rem] text-[#0f295c] mb-6">
          <span class="block overflow-hidden"><span class="title-line inline-block">BilliardSystem</span></span>
          <span class="block overflow-hidden"><span class="title-line inline-block text-[#1452b8]">La tua Sala, Live.</span></span>
        </h1>

        <p class="text-slate-600 text-base md:text-lg font-normal leading-relaxed max-w-lg mb-7" data-reveal-text>
          Tavoli in tempo reale, prenotazioni da smartphone per fascia oraria, gestione bar, ricariche e automazione luci con Badge RFID. Tutto sincronizzato tra App e Admin Sala.
        </p>

        <!-- App Quick Status Legend (Matches Prenota Tavoli screen) -->
        <div class="flex flex-wrap items-center gap-3.5 px-4 py-2.5 rounded-2xl bg-white border border-[#e2e8f0] shadow-[0_4px_16px_rgba(15,41,92,0.05)] mb-8 text-xs font-semibold text-slate-600" data-reveal-text>
          <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-[#287d3c]"></span> Libero</span>
          <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-[#ef8a00]"></span> Prenotato</span>
          <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-[#d92b2b]"></span> Occupato</span>
          <span class="inline-flex items-center gap-1.5 text-[#1452b8] font-bold pl-2.5 border-l border-slate-200">Sync 24/7</span>
        </div>

        <div class="flex flex-wrap items-center gap-4" data-reveal-text>
          <a href="#configuratore" class="px-7 py-3.5 rounded-2xl bg-gradient-to-r from-[#1452b8] to-[#0d3b8c] text-white text-sm font-semibold hover:opacity-95 shadow-[0_10px_24px_rgba(20,82,184,0.28)] transition-all">
            Richiedi Preventivo &rarr;
          </a>
          <a href="#showcase-pinned-section" class="px-7 py-3.5 rounded-2xl bg-white border border-[#dbe3ef] text-[#0f295c] text-sm font-semibold hover:bg-[#eef3fc] shadow-sm transition-all">
            Esplora le Schermate
          </a>
        </div>
      </div>

      <!-- Right Side: Stable, Usable 3D iPhone Mockup -->
      <div class="relative w-full h-[62vh] lg:h-[80vh] flex flex-col items-center justify-center [perspective:1200px] z-10 mt-4 lg:mt-0">

        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-72 h-72 bg-[#1452b8] rounded-full blur-[110px] opacity-15 pointer-events-none"></div>

        <!-- iPhone 3D Frame (Fermo e usabile, con leggera prospettiva 3D che si raddrizza su hover) -->
        <div id="hero-iphone-mockup" class="relative w-[275px] sm:w-[310px] h-[575px] sm:h-[645px] bg-[#0b1324] rounded-[3rem] sm:rounded-[3.4rem] border-[8px] sm:border-[11px] border-[#070d19] shadow-[0_32px_70px_rgba(15,41,92,0.28),0_10px_24px_rgba(0,0,0,0.18),inset_0_0_2px_rgba(255,255,255,0.4)] overflow-visible flex-shrink-0 group z-20 transition-transform duration-500 [transform:rotateY(-5deg)_rotateX(1.5deg)] hover:[transform:rotateY(0deg)_rotateX(0deg)]">

          <div class="absolute -inset-[8px] sm:-inset-[11px] rounded-[3rem] sm:rounded-[3.4rem] border border-white/20 pointer-events-none"></div>

          <!-- Hardware Buttons -->
          <div class="absolute top-28 -left-[11px] sm:-left-[14px] w-1 sm:w-1.5 h-8 bg-[#1a263f] rounded-l-md"></div>
          <div class="absolute top-44 -left-[11px] sm:-left-[14px] w-1 sm:w-1.5 h-14 bg-[#1a263f] rounded-l-md"></div>
          <div class="absolute top-64 -left-[11px] sm:-left-[14px] w-1 sm:w-1.5 h-14 bg-[#1a263f] rounded-l-md"></div>
          <div class="absolute top-48 -right-[11px] sm:-right-[14px] w-1 sm:w-1.5 h-20 bg-[#1a263f] rounded-r-md"></div>

          <!-- Screen Container -->
          <div id="hero-iphone-carousel" class="w-full h-full bg-[#f4f6fa] rounded-[2.3rem] sm:rounded-[2.7rem] overflow-x-auto overflow-y-hidden flex snap-x snap-mandatory relative z-10 pointer-events-auto cursor-grab active:cursor-grabbing" style="scrollbar-width: none; -ms-overflow-style: none;">
            <style>#hero-iphone-carousel::-webkit-scrollbar { display: none; }</style>

            <div class="w-full h-full flex-shrink-0 snap-center relative">
              <img src="/wp-content/uploads/billiardsystem/official/app-tavoli-live.png" alt="BilliardSystem App - Tavoli in Tempo Reale" class="w-full h-full object-cover object-top" loading="eager" fetchpriority="high">
            </div>
            <div class="w-full h-full flex-shrink-0 snap-center relative">
              <img src="/wp-content/uploads/billiardsystem/official/app-prenota-tavoli.png" alt="BilliardSystem Prenota Tavoli" class="w-full h-full object-cover object-top">
            </div>
            <div class="w-full h-full flex-shrink-0 snap-center relative">
              <img src="/wp-content/uploads/billiardsystem/official/app-conferma-prenotazione.png" alt="BilliardSystem Conferma Prenotazione" class="w-full h-full object-cover object-top">
            </div>
            <div class="w-full h-full flex-shrink-0 snap-center relative">
              <img src="/wp-content/uploads/billiardsystem/official/app-scegli-sala.png" alt="BilliardSystem Scegli la tua Sala" class="w-full h-full object-cover object-top">
            </div>
            <div class="w-full h-full flex-shrink-0 snap-center relative">
              <img src="/wp-content/uploads/billiardsystem/official/app-profilo.png" alt="BilliardSystem Profilo e Impostazioni" class="w-full h-full object-cover object-top">
            </div>
            <div class="w-full h-full flex-shrink-0 snap-center relative">
              <img src="/wp-content/uploads/billiardsystem/official/app-ricariche.png" alt="BilliardSystem Storico Ricariche" class="w-full h-full object-cover object-top">
            </div>
          </div>

          <!-- Sleek Dynamic Island Pill -->
          <div class="absolute top-2.5 inset-x-0 flex justify-center z-20 pointer-events-none">
            <div class="w-24 h-6 bg-[#070d19] rounded-full flex items-center justify-end gap-2 px-2.5 shadow-md border border-white/10">
              <div class="w-2 h-2 rounded-full bg-[#142a52]"></div>
            </div>
          </div>

          <!-- Interactive Swipe Controls Pill -->
          <div class="absolute -bottom-5 left-1/2 -translate-x-1/2 z-30 flex items-center gap-3 px-4 py-2 rounded-full bg-[#0f295c] border border-white/15 text-white shadow-[0_12px_28px_rgba(15,41,92,0.35)]">
            <button id="iphone-prev-btn" type="button" class="p-1 hover:text-[#f4b904] transition-colors cursor-pointer" aria-label="Schermata precedente">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
            </button>
            <div id="iphone-dots" class="flex items-center gap-1.5">
              <button type="button" data-slide-index="0" aria-label="Schermata 1" class="w-4 h-1.5 rounded-full bg-[#f4b904] transition-all cursor-pointer"></button>
              <button type="button" data-slide-index="1" aria-label="Schermata 2" class="w-1.5 h-1.5 rounded-full bg-white/35 hover:bg-white/70 transition-all cursor-pointer"></button>
              <button type="button" data-slide-index="2" aria-label="Schermata 3" class="w-1.5 h-1.5 rounded-full bg-white/35 hover:bg-white/70 transition-all cursor-pointer"></button>
              <button type="button" data-slide-index="3" aria-label="Schermata 4" class="w-1.5 h-1.5 rounded-full bg-white/35 hover:bg-white/70 transition-all cursor-pointer"></button>
              <button type="button" data-slide-index="4" aria-label="Schermata 5" class="w-1.5 h-1.5 rounded-full bg-white/35 hover:bg-white/70 transition-all cursor-pointer"></button>
              <button type="button" data-slide-index="5" aria-label="Schermata 6" class="w-1.5 h-1.5 rounded-full bg-white/35 hover:bg-white/70 transition-all cursor-pointer"></button>
            </div>
            <button id="iphone-next-btn" type="button" class="p-1 hover:text-[#f4b904] transition-colors cursor-pointer" aria-label="Schermata successiva">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
            </button>
          </div>

        </div>
      </div>

    </div>
  </section>

  <!-- ========================================== -->
  <!-- 2. CONTROLLO TOTALE + SMOOTH 3D STACK      -->
  <!-- ========================================== -->
  <section id="features-target" class="relative w-full min-h-[90vh] bg-white text-[#111827] py-24 px-6 md:px-16 flex items-center justify-center border-t border-[#e6ecf5]">
    <div class="max-w-7xl w-full grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
      <div class="order-2 lg:order-1 space-y-6">
        <div class="flex items-center gap-2.5" data-reveal-text>
          <span class="w-1 h-4 rounded-full bg-[#e02424]"></span>
          <span class="text-xs uppercase tracking-[0.14em] text-[#0f295c] font-bold">Sistema Completo</span>
        </div>

        <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight leading-[1.08] text-[#0f295c]" data-reveal-text>
          Controllo Totale.<br/><span class="text-[#1452b8]">Dall'App alla Sala.</span>
        </h2>

        <p class="text-slate-600 text-base md:text-lg font-normal leading-relaxed max-w-md" data-reveal-text>
          Dalla scelta della sala alla prenotazione per fascia oraria, fino all'accensione automatica di biliardi e luci tramite Badge RFID ricaricabile direttamente in App.
        </p>

        <!-- App-Style Feature Cards (Matches Dati Personali rows) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2" data-reveal-text>
          <div class="flex items-center gap-3.5 p-4 rounded-2xl bg-[#f4f6fa] border border-[#e6ecf5]">
            <div class="w-10 h-10 rounded-xl bg-[#e3ecfa] text-[#1452b8] flex items-center justify-center flex-shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <div>
              <div class="text-sm font-bold text-[#0f295c]">Turni Pomeriggio &amp; Sera</div>
              <div class="text-xs text-slate-500">Prenotazione istantanea</div>
            </div>
          </div>

          <div class="flex items-center gap-3.5 p-4 rounded-2xl bg-[#f4f6fa] border border-[#e6ecf5]">
            <div class="w-10 h-10 rounded-xl bg-[#e3ecfa] text-[#1452b8] flex items-center justify-center flex-shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div>
              <div class="text-sm font-bold text-[#0f295c]">Multi-Circolo</div>
              <div class="text-xs text-slate-500">Selezione sala rapida</div>
            </div>
          </div>
        </div>

        <div class="pt-4 flex flex-wrap gap-4">
          <a href="#configuratore" class="px-7 py-3.5 rounded-2xl bg-gradient-to-r from-[#1452b8] to-[#0d3b8c] text-white text-sm font-semibold hover:opacity-95 shadow-[0_10px_24px_rgba(20,82,184,0.28)] transition-all">
            Richiedi Kit
          </a>
          <a href="#specs-bento-section" class="px-7 py-3.5 rounded-2xl border border-[#dbe3ef] text-[#0f295c] text-sm font-semibold hover:bg-[#f4f6fa] transition-colors">
            Funzionalità
          </a>
        </div>
      </div>

      <!-- Smooth 3D Layered Official App Stack (No conflicting scroll scrub!) -->
      <div class="order-1 lg:order-2 flex items-center justify-center min-h-[420px] md:min-h-[520px] relative [perspective:1200px]">
        <div class="absolute w-72 h-72 bg-[#1452b8]/12 rounded-full blur-[90px] pointer-events-none"></div>

        <div data-stack-3d class="relative w-full max-w-[460px] h-[450px] sm:h-[510px] flex items-center justify-center [transform-style:preserve-3d]">
          <!-- Left Back Card: Scegli Sala -->
          <div class="stack-phone-left absolute left-0 sm:left-3 top-12 w-[175px] sm:w-[205px] rounded-[1.8rem] overflow-hidden border-[5px] border-[#0f295c] bg-white shadow-[0_20px_45px_rgba(15,41,92,0.18)] -rotate-6 transition-transform duration-500 hover:rotate-0 hover:scale-105 hover:z-30">
            <img src="/wp-content/uploads/billiardsystem/official/app-scegli-sala.png" alt="Scegli la tua Sala" class="w-full h-auto block">
          </div>

          <!-- Right Back Card: Profilo -->
          <div class="stack-phone-right absolute right-0 sm:right-3 top-12 w-[175px] sm:w-[205px] rounded-[1.8rem] overflow-hidden border-[5px] border-[#0f295c] bg-white shadow-[0_20px_45px_rgba(15,41,92,0.18)] rotate-6 transition-transform duration-500 hover:rotate-0 hover:scale-105 hover:z-30">
            <img src="/wp-content/uploads/billiardsystem/official/app-profilo.png" alt="Profilo Giocatore" class="w-full h-auto block">
          </div>

          <!-- Center Foreground Card: Conferma Prenotazione -->
          <div class="stack-phone-center relative z-20 w-[205px] sm:w-[240px] rounded-[2rem] overflow-hidden border-[6px] border-[#070d19] bg-white shadow-[0_28px_65px_rgba(20,82,184,0.3)] [transform:translateZ(40px)] transition-transform duration-500 hover:scale-[1.03]">
            <img src="/wp-content/uploads/billiardsystem/official/app-conferma-prenotazione.png" alt="Conferma Prenotazione" class="w-full h-auto block">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================== -->
  <!-- 3. HORIZONTAL PINNED SHOWCASE (5 MODULI)   -->
  <!-- ========================================== -->
  <section id="showcase-pinned-section" class="relative w-full bg-[#f4f6fa] text-[#111827] overflow-hidden py-24 select-none border-t border-[#e6ecf5]">
    <div class="max-w-7xl mx-auto px-6 md:px-16 mb-12 flex flex-col md:flex-row md:items-end justify-between gap-6">
      <div>
        <div class="flex items-center gap-2.5 mb-3">
          <span class="w-1 h-4 rounded-full bg-[#e02424]"></span>
          <span class="text-xs uppercase tracking-[0.14em] text-[#0f295c] font-bold">Ecosistema Ufficiale</span>
        </div>
        <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight text-[#0f295c]">
          La Suite Completa
        </h2>
      </div>
      <div class="text-xs md:text-sm text-slate-500 font-semibold flex items-center gap-3">
        <span class="text-[#1452b8] font-bold">01 / 05</span>
        <span class="w-10 h-[1px] bg-slate-300 inline-block"></span>
        <span>Scorri per Esplorare</span>
      </div>
    </div>

    <!-- Horizontal Viewport Strip -->
    <div class="showcase-strip-container w-full h-[74vh] min-h-[540px] flex items-center overflow-hidden">
      <div id="showcase-track" class="flex gap-8 md:gap-12 pl-6 md:pl-16 pr-[35vw] will-change-transform">

        <!-- Card 1: Tavoli in Tempo Reale -->
        <article data-showcase-card class="showcase-card group relative w-[82vw] sm:w-[55vw] md:w-[42vw] lg:w-[33vw] h-[68vh] min-h-[520px] flex-shrink-0 rounded-[2rem] bg-gradient-to-br from-[#1452b8] to-[#0d3b8c] text-white shadow-[0_20px_50px_rgba(20,82,184,0.25)] p-8 flex flex-col justify-between overflow-hidden transition-all duration-300">
          <div class="relative z-10">
            <div class="flex items-center justify-between text-xs text-blue-100 mb-4 font-semibold">
              <span>Modulo 01</span>
              <span class="px-3 py-1 rounded-full bg-[#f4b904] text-[#0f295c] font-bold">Live Score</span>
            </div>
            <h3 class="text-2xl md:text-3xl font-extrabold tracking-tight text-white">
              Tavoli in Tempo Reale
            </h3>
            <p class="text-blue-100 text-sm mt-3 leading-relaxed">
              Segui ogni partita in corso con punteggi live, set e nomi giocatori su smartphone, tablet e Android TV panoramica in sala.
            </p>
          </div>
          <div class="relative z-0 mt-5 w-full flex-1 flex justify-center items-end overflow-hidden [perspective:1000px]">
            <img src="/wp-content/uploads/billiardsystem/official/app-tavoli-live.png" class="w-48 sm:w-52 h-auto rounded-t-[1.8rem] border-t-[5px] border-x-[5px] border-[#070d19] shadow-[0_20px_50px_rgba(0,0,0,0.4)] translate-y-4 group-hover:translate-y-1 transition-transform duration-500" alt="Tavoli in Tempo Reale">
          </div>
        </article>

        <!-- Card 2: Prenota Tavoli Online -->
        <article data-showcase-card class="showcase-card group relative w-[82vw] sm:w-[55vw] md:w-[42vw] lg:w-[33vw] h-[68vh] min-h-[520px] flex-shrink-0 rounded-[2rem] bg-white border border-[#e6ecf5] shadow-[0_12px_36px_rgba(15,41,92,0.07)] p-8 flex flex-col justify-between overflow-hidden transition-all duration-300">
          <div class="relative z-10">
            <div class="flex items-center justify-between text-xs text-slate-400 mb-4 font-semibold">
              <span>Modulo 02</span>
              <span class="px-3 py-1 rounded-full bg-[#287d3c]/15 text-[#287d3c] font-bold">Prenotazioni</span>
            </div>
            <h3 class="text-2xl md:text-3xl font-extrabold tracking-tight text-[#0f295c] group-hover:text-[#1452b8] transition-colors">
              Prenota Tavoli
            </h3>
            <p class="text-slate-600 text-sm mt-3 leading-relaxed">
              Calendario per fascia Pomeriggio e Sera con stato immediato Libero, Prenotato o Occupato e conferma in un click.
            </p>
          </div>
          <div class="relative z-0 mt-5 w-full flex-1 flex justify-center items-end overflow-hidden [perspective:1000px]">
            <img src="/wp-content/uploads/billiardsystem/official/app-prenota-tavoli.png" class="w-48 sm:w-52 h-auto rounded-t-[1.8rem] border-t-[5px] border-x-[5px] border-[#0f295c] shadow-[0_20px_45px_rgba(20,82,184,0.18)] translate-y-4 group-hover:translate-y-1 transition-transform duration-500" alt="Prenota Tavoli App">
          </div>
        </article>

        <!-- Card 3: Multi-Sala & Profilo -->
        <article data-showcase-card class="showcase-card group relative w-[82vw] sm:w-[55vw] md:w-[42vw] lg:w-[33vw] h-[68vh] min-h-[520px] flex-shrink-0 rounded-[2rem] bg-white border border-[#e6ecf5] shadow-[0_12px_36px_rgba(15,41,92,0.07)] p-8 flex flex-col justify-between overflow-hidden transition-all duration-300">
          <div class="relative z-10">
            <div class="flex items-center justify-between text-xs text-slate-400 mb-4 font-semibold">
              <span>Modulo 03</span>
              <span class="px-3 py-1 rounded-full bg-[#eef3fc] text-[#1452b8] font-bold">Multi-Sala</span>
            </div>
            <h3 class="text-2xl md:text-3xl font-extrabold tracking-tight text-[#0f295c] group-hover:text-[#1452b8] transition-colors">
              Scegli Sala &amp; Profilo
            </h3>
            <p class="text-slate-600 text-sm mt-3 leading-relaxed">
              Cambia circolo in un istante, gestisci i tuoi dati personali e mostra la tua Categoria Biliardo ufficiale direttamente dal profilo.
            </p>
          </div>
          <div class="relative z-0 mt-5 w-full flex-1 flex justify-center items-end gap-3 overflow-hidden [perspective:1000px]">
            <img src="/wp-content/uploads/billiardsystem/official/app-scegli-sala.png" class="w-40 sm:w-44 h-auto rounded-t-[1.5rem] border-t-[4px] border-x-[4px] border-[#0f295c] shadow-xl translate-y-6 group-hover:translate-y-2 transition-transform duration-500" alt="Scegli Sala">
            <img src="/wp-content/uploads/billiardsystem/official/app-profilo.png" class="w-40 sm:w-44 h-auto rounded-t-[1.5rem] border-t-[4px] border-x-[4px] border-[#0f295c] shadow-xl translate-y-10 group-hover:translate-y-5 transition-transform duration-500" alt="Profilo Giocatore">
          </div>
        </article>

        <!-- Card 4: Ricariche & Automazione RFID (Cohesive Royal Blue Gradient) -->
        <article data-showcase-card class="showcase-card group relative w-[82vw] sm:w-[55vw] md:w-[42vw] lg:w-[33vw] h-[68vh] min-h-[520px] flex-shrink-0 rounded-[2rem] bg-gradient-to-br from-[#0f295c] to-[#1452b8] text-white shadow-[0_20px_50px_rgba(15,41,92,0.25)] p-8 flex flex-col justify-between overflow-hidden transition-all duration-300">
          <div class="relative z-10">
            <div class="flex items-center justify-between text-xs text-blue-100 mb-4 font-semibold">
              <span>Modulo 04</span>
              <span class="px-3 py-1 rounded-full bg-[#e02424] text-white font-bold">RFID &amp; Credito</span>
            </div>
            <h3 class="text-2xl md:text-3xl font-extrabold tracking-tight text-white">
              Ricariche &amp; Automazione
            </h3>
            <p class="text-blue-100 text-sm mt-3 leading-relaxed">
              Storico ricariche trasparente, apertura tavoli e accensione automatica luci tramite Badge RFID per sale presidiate e H24.
            </p>
          </div>
          <div class="relative z-0 mt-5 w-full flex-1 flex justify-center items-end gap-3 overflow-hidden [perspective:1000px]">
            <img src="/wp-content/uploads/billiardsystem/official/app-ricariche.png" class="w-40 sm:w-44 h-auto rounded-t-[1.5rem] border-t-[4px] border-x-[4px] border-white/20 shadow-2xl translate-y-6 group-hover:translate-y-2 transition-transform duration-500" alt="Storico Ricariche">
            <img src="/wp-content/uploads/billiardsystem/official/app-registrazione.png" class="w-40 sm:w-44 h-auto rounded-t-[1.5rem] border-t-[4px] border-x-[4px] border-white/20 shadow-2xl translate-y-10 group-hover:translate-y-5 transition-transform duration-500" alt="Registrazione App">
          </div>
        </article>

        <!-- Card 5: Pannello Admin della Sala -->
        <article data-showcase-card class="showcase-card group relative w-[85vw] sm:w-[65vw] md:w-[50vw] lg:w-[40vw] h-[68vh] min-h-[520px] flex-shrink-0 rounded-[2rem] bg-white border border-[#e6ecf5] shadow-[0_14px_40px_rgba(15,41,92,0.09)] p-8 flex flex-col justify-between overflow-hidden transition-all duration-300">
          <div class="relative z-10">
            <div class="flex items-center justify-between text-xs text-slate-400 mb-4 font-semibold">
              <span>Modulo 05</span>
              <span class="px-3 py-1 rounded-full bg-[#eef3fc] text-[#1452b8] font-bold">Admin Sala Web</span>
            </div>
            <h3 class="text-2xl md:text-3xl font-extrabold tracking-tight text-[#0f295c] group-hover:text-[#1452b8] transition-colors">
              Regia &amp; Controllo Sala
            </h3>
            <p class="text-slate-600 text-sm mt-3 leading-relaxed">
              Gestisci biliardi, prenotazioni da sala o da app, storico, ricariche e gare da un unico pannello web sincronizzato in tempo reale.
            </p>
          </div>
          <div class="relative z-0 mt-5 w-full flex-1 flex items-center justify-center overflow-hidden rounded-2xl bg-[#f4f6fa] border border-[#e6ecf5] p-2">
            <img src="/wp-content/uploads/billiardsystem/official/admin-sala-prenotazioni.jpg" class="w-full h-full object-cover object-left-top rounded-xl shadow-[0_12px_30px_rgba(15,41,92,0.14)]" alt="Pannello Admin della Sala BilliardSystem">
          </div>
        </article>

      </div>
    </div>
  </section>

  <!-- ========================================== -->
  <!-- 4. BENTO GRID (3D TILT CARDS)              -->
  <!-- ========================================== -->
  <section id="specs-bento-section" class="relative w-full bg-white text-[#111827] py-24 px-6 md:px-16 overflow-hidden border-t border-[#e6ecf5]">

    <div class="max-w-7xl mx-auto relative z-10">
      <div class="max-w-3xl mb-14 space-y-3">
        <div class="flex items-center gap-2.5">
          <span class="w-1 h-4 rounded-full bg-[#e02424]"></span>
          <span class="text-xs uppercase tracking-[0.14em] text-[#0f295c] font-bold">Piattaforma Unica</span>
        </div>
        <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight text-[#0f295c]">
          Più di un Segnapunti.
        </h2>
        <p class="text-slate-600 text-base md:text-lg max-w-xl">
          Ogni schermata è progettata per la massima rapidità: dal tesseramento del giocatore alle prenotazioni, fino al controllo completo di bar, luci e incassi.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <!-- Bento 1 (2 cols): Prenotazioni & Conferma -->
        <article data-tilt-card class="bento-spec-card group relative lg:col-span-2 rounded-[2rem] bg-[#f4f6fa] border border-[#e6ecf5] shadow-[0_10px_30px_rgba(15,41,92,0.05)] p-8 md:p-10 flex flex-col md:flex-row justify-between overflow-hidden [transform-style:preserve-3d] will-change-transform min-h-[420px]">
          <div class="relative z-10 [transform:translateZ(25px)] md:max-w-[48%] flex flex-col justify-between">
            <div>
              <div class="flex items-center gap-2.5 text-xs text-[#1452b8] uppercase tracking-wider mb-4 font-bold">
                <span class="w-1 h-3.5 rounded-full bg-[#e02424]"></span>
                <span>01 // Prenotazioni</span>
              </div>
              <h3 class="text-2xl md:text-3xl font-extrabold tracking-tight text-[#0f295c]">
                Prenotazioni &amp; Turni
              </h3>
              <p class="text-slate-600 text-base mt-3 leading-relaxed">
                I tesserati scelgono giorno, tavolo e turno (Pomeriggio o Sera), visualizzano la disponibilità a colori in tempo reale e confermano con un tap.
              </p>
            </div>
            <div class="flex flex-wrap gap-2 mt-6">
              <span class="px-3.5 py-1.5 rounded-xl bg-[#287d3c] text-white text-xs font-bold">Prenota</span>
              <span class="px-3.5 py-1.5 rounded-xl bg-[#ef8a00] text-white text-xs font-bold">Prenotato</span>
              <span class="px-3.5 py-1.5 rounded-xl bg-[#d92b2b] text-white text-xs font-bold">Occupato</span>
            </div>
          </div>
          <div class="relative z-0 mt-8 md:mt-0 md:w-1/2 flex justify-center md:justify-end items-end gap-3">
            <img src="/wp-content/uploads/billiardsystem/official/app-prenota-tavoli.png" class="w-40 sm:w-44 h-auto rounded-[1.5rem] border-4 border-[#0f295c] shadow-[0_18px_36px_rgba(15,41,92,0.18)] translate-y-6" alt="Prenota Tavoli">
            <img src="/wp-content/uploads/billiardsystem/official/app-conferma-prenotazione.png" class="hidden sm:block w-40 sm:w-44 h-auto rounded-[1.5rem] border-4 border-[#0f295c] shadow-[0_18px_36px_rgba(15,41,92,0.22)] -translate-y-2" alt="Conferma Prenotazione">
          </div>
        </article>

        <!-- Bento 2 (1 col): Profilo & Categoria -->
        <article data-tilt-card class="bento-spec-card group relative rounded-[2rem] bg-gradient-to-br from-[#1452b8] to-[#0d3b8c] text-white shadow-[0_18px_40px_rgba(20,82,184,0.25)] flex flex-col justify-between overflow-hidden [transform-style:preserve-3d] will-change-transform min-h-[420px]">
          <div class="relative z-10 p-8 md:p-10 pb-0 [transform:translateZ(25px)]">
            <span class="inline-block px-3 py-1 rounded-full bg-[#f4b904]/20 border border-[#f4b904]/60 text-[#f4b904] text-[11px] font-bold uppercase tracking-wider mb-4">
              Categoria Biliardo
            </span>
            <h3 class="text-2xl md:text-3xl font-extrabold tracking-tight text-white">
              Profilo &amp; Tessera
            </h3>
            <p class="text-blue-100 text-sm mt-2 leading-relaxed">
              Dati personali, categoria giocatore e cambio sala rapido sempre a portata di mano.
            </p>
          </div>
          <div class="relative z-0 mt-auto pt-6 px-8 flex justify-center">
            <img src="/wp-content/uploads/billiardsystem/official/app-profilo.png" class="w-48 h-auto rounded-t-[1.6rem] border-t-4 border-x-4 border-[#070d19] shadow-[0_0_35px_rgba(0,0,0,0.35)] translate-y-4" alt="Profilo e Categoria">
          </div>
        </article>

        <!-- Bento 3 (1 col): Accesso & Registrazione Rapida -->
        <article data-tilt-card class="bento-spec-card group relative rounded-[2rem] bg-gradient-to-br from-[#0f295c] to-[#1452b8] text-white shadow-[0_18px_40px_rgba(15,41,92,0.24)] p-8 md:p-10 pb-0 flex flex-col justify-between overflow-hidden [transform-style:preserve-3d] will-change-transform min-h-[410px]">
          <div class="relative z-10 [transform:translateZ(25px)]">
            <div class="flex items-center justify-between text-xs text-blue-100 uppercase tracking-wider mb-4 font-bold">
              <span>Onboarding</span>
              <span class="text-[#f4b904]">03 // Accesso</span>
            </div>
            <h3 class="text-2xl md:text-3xl font-extrabold tracking-tight text-white">
              Login &amp; Registrazione
            </h3>
            <p class="text-blue-100/90 text-sm mt-3 leading-relaxed">
              Accesso con Email, Telefono, Google o Apple e registrazione guidata con categoria biliardo.
            </p>
          </div>
          <div class="relative z-0 mt-6 flex justify-center gap-3">
            <img src="/wp-content/uploads/billiardsystem/official/app-accedi.png" class="w-36 sm:w-40 h-auto rounded-t-[1.4rem] border-t-4 border-x-4 border-white/15 shadow-2xl translate-y-4" alt="Accedi BilliardSystem">
            <img src="/wp-content/uploads/billiardsystem/official/app-registrazione.png" class="w-36 sm:w-40 h-auto rounded-t-[1.4rem] border-t-4 border-x-4 border-white/15 shadow-2xl translate-y-8" alt="Registrazione BilliardSystem">
          </div>
        </article>

        <!-- Bento 4 (2 cols): Admin Sala, Ricariche & Incassi -->
        <article data-tilt-card class="bento-spec-card group relative lg:col-span-2 rounded-[2rem] bg-[#f4f6fa] border border-[#e6ecf5] shadow-[0_10px_30px_rgba(15,41,92,0.05)] flex flex-col md:flex-row overflow-hidden [transform-style:preserve-3d] will-change-transform min-h-[410px]">
          <div class="relative z-10 p-8 md:p-10 md:w-[44%] flex flex-col justify-center [transform:translateZ(25px)]">
            <div class="flex items-center gap-2.5 text-xs text-[#1452b8] uppercase tracking-wider mb-4 font-bold">
              <span class="w-1 h-3.5 rounded-full bg-[#e02424]"></span>
              <span>04 // Admin Sala &amp; Incassi</span>
            </div>
            <h3 class="text-2xl md:text-3xl font-extrabold tracking-tight text-[#0f295c]">
              Gestionale Sala &amp; Ricariche
            </h3>
            <p class="text-slate-600 text-base mt-3 leading-relaxed">
              Sblocca o blocca i tavoli per turno, visualizza in tempo reale chi ha prenotato da App o da Sala, gestisci gare, storico ricariche e comande bar da un'unica regia.
            </p>
          </div>
          <div class="relative z-0 md:w-[56%] flex items-center justify-center p-6 md:pr-8">
            <img src="/wp-content/uploads/billiardsystem/official/admin-sala-prenotazioni.jpg" class="w-full h-auto rounded-2xl border border-[#dbe3ef] shadow-[0_18px_40px_rgba(15,41,92,0.16)]" alt="Admin della Sala BilliardSystem">
          </div>
        </article>

      </div>
    </div>
  </section>

  <!-- ========================================== -->
  <!-- 4B. NEWS & AGGIORNAMENTI (WORDPRESS POSTS) -->
  <!-- ========================================== -->
  <?php
  $latest_posts = new WP_Query([
      'post_type'      => 'post',
      'post_status'    => 'publish',
      'posts_per_page' => 3,
      'date_query'     => [
          ['after' => '2025-01-01'],
      ],
  ]);
  if ($latest_posts->have_posts()) :
  ?>
  <section id="wp-latest-posts" class="relative w-full bg-[#f4f6fa] text-[#111827] py-20 px-6 md:px-16 border-t border-[#e6ecf5]">
    <div class="max-w-7xl mx-auto">
      <div class="mb-10 space-y-2">
        <div class="flex items-center gap-2.5">
          <span class="w-1 h-4 rounded-full bg-[#e02424]"></span>
          <span class="text-xs uppercase tracking-[0.14em] text-[#0f295c] font-bold">Dal Blog</span>
        </div>
        <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight text-[#0f295c]">News &amp; Aggiornamenti</h2>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php while ($latest_posts->have_posts()) : $latest_posts->the_post(); ?>
          <article class="rounded-[1.75rem] bg-white border border-[#e6ecf5] shadow-[0_10px_28px_rgba(15,41,92,0.05)] overflow-hidden flex flex-col justify-between transition-transform duration-300 hover:-translate-y-1">
            <?php if (has_post_thumbnail()) : ?>
              <a href="<?php the_permalink(); ?>" class="block h-48 overflow-hidden bg-[#eef3fc]">
                <?php the_post_thumbnail('medium_large', ['class' => 'w-full h-full object-cover']); ?>
              </a>
            <?php endif; ?>
            <div class="p-6 flex-1 flex flex-col justify-between">
              <div>
                <span class="text-xs font-semibold text-[#1452b8]"><?php echo esc_html(get_the_date()); ?></span>
                <h3 class="text-xl font-bold text-[#0f295c] mt-2 mb-2">
                  <a href="<?php the_permalink(); ?>" class="hover:text-[#1452b8] transition-colors"><?php the_title(); ?></a>
                </h3>
                <p class="text-sm text-slate-600 leading-relaxed"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?></p>
              </div>
              <a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-1 text-xs font-bold text-[#1452b8] mt-4 hover:underline">
                Leggi articolo &rarr;
              </a>
            </div>
          </article>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- ========================================== -->
  <!-- 4C. FAQ SEO & GEO (DOMANDE FREQUENTI)      -->
  <!-- ========================================== -->
  <section id="faq-billiardsystem" class="relative w-full bg-white text-[#111827] py-24 px-6 md:px-16 border-t border-[#e6ecf5]">
    <div class="max-w-4xl mx-auto">
      <div class="mb-12 space-y-3">
        <div class="flex items-center gap-2.5">
          <span class="w-1 h-4 rounded-full bg-[#e02424]"></span>
          <span class="text-xs uppercase tracking-[0.14em] text-[#0f295c] font-bold">Domande Frequenti</span>
        </div>
        <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight text-[#0f295c]">
          Tutto su BilliardSystem
        </h2>
      </div>

      <div class="space-y-4">
        <details class="group rounded-2xl bg-[#f4f6fa] border border-[#e6ecf5] p-6" open>
          <summary class="flex items-center justify-between cursor-pointer font-bold text-[#0f295c] text-base md:text-lg list-none">
            <span>Cos'è BilliardSystem e a chi è rivolto?</span>
            <span class="text-[#1452b8] font-bold text-xl group-open:rotate-45 transition-transform">+</span>
          </summary>
          <p class="mt-3 text-slate-600 text-sm md:text-base leading-relaxed">
            BilliardSystem è un ecosistema hardware e software progettato per sale biliardi, circoli sportivi e ASD. Unisce segnapunti su tablet e Android TV, app mobile per i giocatori, pannello web Admin per i gestori, ordinazioni bar e automazione luci tramite badge RFID.
          </p>
        </details>

        <details class="group rounded-2xl bg-[#f4f6fa] border border-[#e6ecf5] p-6">
          <summary class="flex items-center justify-between cursor-pointer font-bold text-[#0f295c] text-base md:text-lg list-none">
            <span>Come funziona la prenotazione dei tavoli dall'App BilliardSystem?</span>
            <span class="text-[#1452b8] font-bold text-xl group-open:rotate-45 transition-transform">+</span>
          </summary>
          <p class="mt-3 text-slate-600 text-sm md:text-base leading-relaxed">
            I tesserati selezionano il proprio circolo, scelgono il giorno dal calendario e visualizzano in tempo reale lo stato di ogni tavolo (Libero, Prenotato, Occupato o Non prenotabile) per le fasce Pomeriggio e Sera, confermando la prenotazione in un clic.
          </p>
        </details>

        <details class="group rounded-2xl bg-[#f4f6fa] border border-[#e6ecf5] p-6">
          <summary class="flex items-center justify-between cursor-pointer font-bold text-[#0f295c] text-base md:text-lg list-none">
            <span>Cosa permette di gestire il pannello Admin della Sala?</span>
            <span class="text-[#1452b8] font-bold text-xl group-open:rotate-45 transition-transform">+</span>
          </summary>
          <p class="mt-3 text-slate-600 text-sm md:text-base leading-relaxed">
            Dal pannello web Admin il gestore può sbloccare o bloccare i singoli tavoli, vedere chi ha prenotato da App o da Sala, consultare lo storico partite e ricariche, gestire gare e monitorare incassi e utilizzo.
          </p>
        </details>

        <details class="group rounded-2xl bg-[#f4f6fa] border border-[#e6ecf5] p-6">
          <summary class="flex items-center justify-between cursor-pointer font-bold text-[#0f295c] text-base md:text-lg list-none">
            <span>Il sistema supporta sale non presidiate H24 con Badge RFID?</span>
            <span class="text-[#1452b8] font-bold text-xl group-open:rotate-45 transition-transform">+</span>
          </summary>
          <p class="mt-3 text-slate-600 text-sm md:text-base leading-relaxed">
            Sì. Grazie al modulo di automazione RFID, il giocatore avvicina il proprio badge o carta prepagata ricaricabile via App per sbloccare il tavolo e accendere automaticamente le luci del biliardo.
          </p>
        </details>

        <details class="group rounded-2xl bg-[#f4f6fa] border border-[#e6ecf5] p-6">
          <summary class="flex items-center justify-between cursor-pointer font-bold text-[#0f295c] text-base md:text-lg list-none">
            <span>È possibile vedere i punteggi in tempo reale su TV e smartphone?</span>
            <span class="text-[#1452b8] font-bold text-xl group-open:rotate-45 transition-transform">+</span>
          </summary>
          <p class="mt-3 text-slate-600 text-sm md:text-base leading-relaxed">
            Sì. La funzione Tavoli in Tempo Reale mostra i punteggi live di ogni biliardo sia nell'app mobile dei tesserati sia su una Android TV panoramica installata in sala.
          </p>
        </details>
      </div>
    </div>
  </section>

  <!-- ========================================== -->
  <!-- 5. MODULO PREVENTIVI (APP REGISTRAZIONE UI)-->
  <!-- ========================================== -->
  <section id="configuratore" class="relative w-full bg-[#f4f6fa] py-24 px-6 md:px-16 border-t border-[#e6ecf5]">
    <div class="max-w-4xl mx-auto text-center">
      <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-[#e6ecf5] text-xs uppercase tracking-[0.14em] text-[#1452b8] font-bold mb-4 shadow-sm">
        Contatti &amp; Preventivi
      </div>
      <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight text-[#0f295c] mb-4">
        Richiedi un Preventivo
      </h2>
      <p class="text-slate-600 font-normal mb-10 max-w-2xl mx-auto">
        Compila il modulo per scoprire come automatizzare la tua sala biliardi con il sistema ufficiale BilliardSystem.
      </p>

      <form id="homepage-contact-form" class="text-left space-y-6 max-w-2xl mx-auto bg-white p-8 md:p-12 rounded-[2rem] shadow-[0_16px_45px_rgba(15,41,92,0.08)] border border-[#e6ecf5]">
        <div class="flex items-center gap-2.5">
          <span class="w-1 h-4 rounded-full bg-[#e02424]"></span>
          <span class="text-xs font-extrabold uppercase tracking-wider text-[#0f295c]">Dati del Circolo</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
          <div>
            <label for="contact-name" class="block text-[11px] uppercase tracking-wider text-slate-500 font-bold mb-2">Nome / Locale *</label>
            <div class="relative flex items-center">
              <span class="pointer-events-none absolute left-4 w-5 h-5 flex items-center justify-center text-[#e02424]">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
              </span>
              <input id="contact-name" name="name" type="text" required class="biliard-input w-full bg-[#f4f6fa] border border-[#e6ecf5] text-[#0f295c] !pl-11 pr-4 py-3.5 rounded-2xl focus:outline-none focus:bg-white focus:border-[#1452b8] transition-all font-medium" placeholder="Es. ASD Biliardo Club">
            </div>
          </div>
          <div>
            <label for="contact-tables" class="block text-[11px] uppercase tracking-wider text-slate-500 font-bold mb-2">Numero di Biliardi</label>
            <div class="relative flex items-center">
              <span class="pointer-events-none absolute left-4 w-5 h-5 flex items-center justify-center text-[#e02424]">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
              </span>
              <input id="contact-tables" name="tables" type="number" min="1" class="biliard-input w-full bg-[#f4f6fa] border border-[#e6ecf5] text-[#0f295c] !pl-11 pr-4 py-3.5 rounded-2xl focus:outline-none focus:bg-white focus:border-[#1452b8] transition-all font-medium" placeholder="Es. 8">
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
          <div>
            <label for="contact-email" class="block text-[11px] uppercase tracking-wider text-slate-500 font-bold mb-2">Email *</label>
            <div class="relative flex items-center">
              <span class="pointer-events-none absolute left-4 w-5 h-5 flex items-center justify-center text-[#e02424]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
              </span>
              <input id="contact-email" name="email" type="email" required class="biliard-input w-full bg-[#f4f6fa] border border-[#e6ecf5] text-[#0f295c] !pl-11 pr-4 py-3.5 rounded-2xl focus:outline-none focus:bg-white focus:border-[#1452b8] transition-all font-medium" placeholder="nome@email.it">
            </div>
          </div>
          <div>
            <label for="contact-phone" class="block text-[11px] uppercase tracking-wider text-slate-500 font-bold mb-2">Telefono / WhatsApp</label>
            <div class="relative flex items-center">
              <span class="pointer-events-none absolute left-4 w-5 h-5 flex items-center justify-center text-[#e02424]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
              </span>
              <input id="contact-phone" name="phone" type="tel" class="biliard-input w-full bg-[#f4f6fa] border border-[#e6ecf5] text-[#0f295c] !pl-11 pr-4 py-3.5 rounded-2xl focus:outline-none focus:bg-white focus:border-[#1452b8] transition-all font-medium" placeholder="333...">
            </div>
          </div>
        </div>

        <div class="flex items-center gap-2.5 pt-2">
          <span class="w-1 h-4 rounded-full bg-[#e02424]"></span>
          <span class="text-xs font-extrabold uppercase tracking-wider text-[#0f295c]">Moduli di Interesse</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-slate-700 font-semibold">
          <label class="flex items-center gap-3 p-3.5 rounded-2xl bg-[#f4f6fa] cursor-pointer hover:bg-[#eef3fc] transition-colors">
            <input type="checkbox" name="modules[]" value="Segnapunti & Android TV" class="accent-[#1452b8] w-4 h-4" checked> Segnapunti &amp; Android TV
          </label>
          <label class="flex items-center gap-3 p-3.5 rounded-2xl bg-[#f4f6fa] cursor-pointer hover:bg-[#eef3fc] transition-colors">
            <input type="checkbox" name="modules[]" value="App Prenotazioni & Bar" class="accent-[#1452b8] w-4 h-4" checked> App Prenotazioni &amp; Bar
          </label>
          <label class="flex items-center gap-3 p-3.5 rounded-2xl bg-[#f4f6fa] cursor-pointer hover:bg-[#eef3fc] transition-colors">
            <input type="checkbox" name="modules[]" value="Automazione Luci & RFID" class="accent-[#e02424] w-4 h-4"> Automazione Luci &amp; RFID
          </label>
          <label class="flex items-center gap-3 p-3.5 rounded-2xl bg-[#f4f6fa] cursor-pointer hover:bg-[#eef3fc] transition-colors">
            <input type="checkbox" name="modules[]" value="Dirette Live & Gare" class="accent-[#f4b904] w-4 h-4"> Dirette Live &amp; Gare
          </label>
        </div>

        <div id="homepage-form-status" class="hidden text-sm font-semibold px-4 py-3 rounded-xl"></div>

        <div class="pt-3">
          <button type="submit" class="w-full py-4 rounded-2xl bg-gradient-to-r from-[#1452b8] to-[#0d3b8c] text-white text-sm font-semibold hover:opacity-95 shadow-[0_10px_24px_rgba(20,82,184,0.28)] transition-all cursor-pointer">
            Invia Richiesta &rarr;
          </button>
        </div>
      </form>
    </div>
  </section>

</main>

<?php get_template_part('template-parts/footer-curtain'); ?>

<?php
// Reopen Astra's #content > .ast-container that we closed in the break-out,
// so footer.php closes them cleanly without broken HTML.
echo '<div id="content-reopen" style="display:none"><div>';
get_footer();
