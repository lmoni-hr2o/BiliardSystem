<?php
/**
 * Template Part: Off-canvas Quick Quote Drawer
 * Description: Slide-over drawer for BilliardSystem quote requests styled after the official app modals.
 *
 * @package LuxuryDTCChild
 */
?>

<!-- OFF-CANVAS DRAWER WRAPPER -->
<div id="quote-drawer-wrap" class="fixed inset-0 z-[100] pointer-events-none select-none invisible" aria-hidden="true" role="dialog" aria-modal="true">
  <!-- Backdrop Blur Overlay -->
  <div id="quote-drawer-overlay" class="absolute inset-0 bg-[#0f295c]/60 backdrop-blur-md opacity-0 pointer-events-none transition-opacity duration-300"></div>

  <!-- Slide-Over Drawer Panel (Official App White Modal Style) -->
  <aside id="quote-drawer-panel" class="absolute top-0 right-0 h-full w-full sm:w-[480px] lg:w-[520px] bg-white border-l border-[#e6ecf5] text-[#0f295c] shadow-[0_0_80px_rgba(15,41,92,0.28)] flex flex-col justify-between overflow-y-auto translate-x-full pointer-events-auto">
    <!-- Drawer Header (Royal Blue App Header) -->
    <div class="bg-gradient-to-r from-[#1452b8] to-[#0d3b8c] text-white px-8 py-7 flex items-center justify-between">
      <div>
        <span class="text-[11px] uppercase tracking-[0.16em] text-[#f4b904] font-bold">BilliardSystem Official</span>
        <h3 class="text-2xl font-extrabold tracking-tight text-white mt-1">Richiedi Preventivo</h3>
      </div>
      <button type="button" id="quote-drawer-close-btn" class="w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center text-white transition-colors cursor-pointer" aria-label="Chiudi">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>

    <!-- High-Converting Form -->
    <form id="quote-drawer-form" class="space-y-5 p-8 my-auto">

      <!-- ── SEZIONE: DATI DI CONTATTO ───────────────────────── -->
      <div class="flex items-center gap-2.5">
        <span class="w-1 h-4 rounded-full bg-[#e02424]"></span>
        <span class="text-xs font-extrabold uppercase tracking-wider text-[#0f295c]">Dati di Contatto</span>
      </div>

      <!-- Nome / Circolo -->
      <div class="space-y-1.5">
        <label for="quote-name" class="block text-[11px] uppercase tracking-wider text-slate-500 font-bold">Nome / Circolo *</label>
        <div class="relative flex items-center">
          <span class="pointer-events-none absolute left-4 w-5 h-5 flex items-center justify-center text-[#e02424]">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
          </span>
          <input type="text" id="quote-name" name="name" required placeholder="Es. ASD Biliardo Club" class="biliard-input w-full !pl-11 pr-4 py-3.5 rounded-2xl bg-[#f4f6fa] border border-[#e6ecf5] focus:bg-white focus:border-[#1452b8] text-sm text-[#0f295c] placeholder-slate-400 outline-none transition-all font-medium">
        </div>
      </div>

      <!-- Email -->
      <div class="space-y-1.5">
        <label for="quote-email" class="block text-[11px] uppercase tracking-wider text-slate-500 font-bold">Email</label>
        <div class="relative flex items-center">
          <span class="pointer-events-none absolute left-4 w-5 h-5 flex items-center justify-center text-[#e02424]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
          </span>
          <input type="email" id="quote-email" name="email" placeholder="nome@email.it" class="biliard-input w-full !pl-11 pr-4 py-3.5 rounded-2xl bg-[#f4f6fa] border border-[#e6ecf5] focus:bg-white focus:border-[#1452b8] text-sm text-[#0f295c] placeholder-slate-400 outline-none transition-all font-medium">
        </div>
      </div>

      <!-- Telefono / WhatsApp -->
      <div class="space-y-1.5">
        <label for="quote-phone" class="block text-[11px] uppercase tracking-wider text-slate-500 font-bold">Telefono / WhatsApp *</label>
        <div class="relative flex items-center">
          <span class="pointer-events-none absolute left-4 w-5 h-5 flex items-center justify-center text-[#e02424]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
          </span>
          <input type="tel" id="quote-phone" name="phone" required placeholder="+39 333 000 0000" class="biliard-input w-full !pl-11 pr-4 py-3.5 rounded-2xl bg-[#f4f6fa] border border-[#e6ecf5] focus:bg-white focus:border-[#1452b8] text-sm text-[#0f295c] placeholder-slate-400 outline-none transition-all font-medium">
        </div>
      </div>

      <!-- Città / Regione -->
      <div class="space-y-1.5">
        <label for="quote-city" class="block text-[11px] uppercase tracking-wider text-slate-500 font-bold">Città / Regione</label>
        <div class="relative flex items-center">
          <span class="pointer-events-none absolute left-4 w-5 h-5 flex items-center justify-center text-[#e02424]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
          </span>
          <input type="text" id="quote-city" name="city" placeholder="Es. Milano, Lombardia" class="biliard-input w-full !pl-11 pr-4 py-3.5 rounded-2xl bg-[#f4f6fa] border border-[#e6ecf5] focus:bg-white focus:border-[#1452b8] text-sm text-[#0f295c] placeholder-slate-400 outline-none transition-all font-medium">
        </div>
      </div>

      <!-- ── SEZIONE: CONFIGURAZIONE SALA ────────────────────── -->
      <div class="flex items-center gap-2.5 pt-2">
        <span class="w-1 h-4 rounded-full bg-[#1452b8]"></span>
        <span class="text-xs font-extrabold uppercase tracking-wider text-[#0f295c]">Configurazione Sala</span>
      </div>

      <!-- Pacchetto di Interesse -->
      <div class="space-y-1.5">
        <label for="quote-model" class="block text-[11px] uppercase tracking-wider text-slate-500 font-bold">Pacchetto di Interesse</label>
        <div class="relative flex items-center">
          <select id="quote-model" name="model" class="biliard-select w-full px-4 py-3.5 pr-10 rounded-2xl bg-[#f4f6fa] border border-[#e6ecf5] focus:bg-white focus:border-[#1452b8] text-sm text-[#0f295c] outline-none transition-all cursor-pointer font-medium">
            <option value="">— Seleziona un pacchetto —</option>
            <option value="Kit Base (Tablet Segnapunti + Staffa)">Kit Base — Tablet Segnapunti + Staffa</option>
            <option value="Kit Completo (Hardware + App + Admin Sala)">Kit Completo — Hardware + App + Admin Sala</option>
            <option value="Sistema All-in-One (Streaming + RFID + Gestionale)">All-in-One — Streaming + RFID + Gestionale</option>
            <option value="Progetto Enterprise (Multi-Sala / Custom)">Enterprise — Multi-Sala / Su Misura</option>
          </select>
        </div>
      </div>

      <!-- Numero Biliardi -->
      <div class="space-y-1.5">
        <label for="quote-budget" class="block text-[11px] uppercase tracking-wider text-slate-500 font-bold">Numero di Biliardi</label>
        <div class="relative flex items-center">
          <select id="quote-budget" name="budget" class="biliard-select w-full px-4 py-3.5 pr-10 rounded-2xl bg-[#f4f6fa] border border-[#e6ecf5] focus:bg-white focus:border-[#1452b8] text-sm text-[#0f295c] outline-none transition-all cursor-pointer font-medium">
            <option value="">— Quanti tavoli hai? —</option>
            <option value="1-4 Biliardi (Piccolo Club)">1 – 4 tavoli (Piccolo Club)</option>
            <option value="5-12 Biliardi (Sala Media)">5 – 12 tavoli (Sala Media)</option>
            <option value="Oltre 12 Biliardi (Grande Struttura)">Oltre 12 tavoli (Grande Struttura)</option>
          </select>
        </div>
      </div>

      <!-- ── SEZIONE: MESSAGGIO LIBERO ───────────────────────── -->
      <div class="flex items-center gap-2.5 pt-2">
        <span class="w-1 h-4 rounded-full bg-[#287d3c]"></span>
        <span class="text-xs font-extrabold uppercase tracking-wider text-[#0f295c]">Note Aggiuntive</span>
      </div>

      <!-- Messaggio -->
      <div class="space-y-1.5">
        <label for="quote-message" class="block text-[11px] uppercase tracking-wider text-slate-500 font-bold">Messaggio / Richiesta Specifica</label>
        <textarea id="quote-message" name="message" rows="3" placeholder="Es. Ho già un software attivo, vorrei capire se è compatibile..." class="biliard-input w-full px-4 py-3.5 rounded-2xl bg-[#f4f6fa] border border-[#e6ecf5] focus:bg-white focus:border-[#1452b8] text-sm text-[#0f295c] placeholder-slate-400 outline-none transition-all font-medium resize-none"></textarea>
      </div>

      <!-- Submit CTA Button -->
      <button type="submit" class="w-full py-4 rounded-2xl bg-gradient-to-r from-[#1452b8] to-[#0d3b8c] text-white font-sans text-sm font-semibold hover:opacity-95 transition-all shadow-[0_10px_24px_rgba(20,82,184,0.28)] mt-2 cursor-pointer">
        Invia Richiesta &rarr;
      </button>
    </form>

    <!-- Drawer Footer Specs -->
    <div class="px-8 py-5 bg-[#f4f6fa] border-t border-[#e6ecf5] flex items-center justify-between text-slate-500 text-xs font-semibold">
      <span>Consulenza Diretta · Pistoia, Italia</span>
      <span class="text-[#0f295c] font-bold">BilliardSystem</span>
    </div>
  </aside>
</div>
