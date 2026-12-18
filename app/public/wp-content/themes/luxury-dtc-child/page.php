<?php
/**
 * Default Page Template for BilliardSystem (Chi Siamo, Contatti, Pagine Interne)
 *
 * Ensures consistent BilliardSystem App UI, no double header overlap,
 * and clean layouts for Chi Siamo & Contatti without wrong demo data.
 *
 * @package LuxuryDTCChild
 */

get_header();
?>

<main id="main-content-curtain-wrapper" class="relative z-10 w-full min-h-screen bg-[#f4f6fa] text-[#0f295c] font-sans pb-24">

  <!-- Page Hero Header (Official BilliardSystem Blue Gradient) -->
  <section class="relative w-full bg-gradient-to-br from-[#1452b8] to-[#0d3b8c] text-white pt-32 pb-16 px-6 md:px-16 overflow-hidden">
    <div class="max-w-6xl mx-auto relative z-10">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/20 text-xs font-semibold tracking-wide text-[#f4b904] mb-4">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:underline text-white/90">Home</a>
        <span>/</span>
        <span><?php the_title(); ?></span>
      </div>
      <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-white">
        <?php the_title(); ?>
      </h1>
    </div>
  </section>

  <?php while (have_posts()) : the_post(); ?>

    <?php if (is_page(['chi-siamo', 'about', 'about-us'])) : ?>
      <!-- ========================================== -->
      <!-- CHI SIAMO - BILLIARDSYSTEM                 -->
      <!-- ========================================== -->
      <section class="max-w-6xl mx-auto px-6 md:px-16 -mt-8 relative z-20 space-y-10">
        <div class="bg-white rounded-[2rem] border border-[#e6ecf5] shadow-[0_14px_40px_rgba(15,41,92,0.08)] p-8 md:p-12 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
          <div class="space-y-5">
            <div class="flex items-center gap-2.5">
              <span class="w-1 h-4 rounded-full bg-[#e02424]"></span>
              <span class="text-xs uppercase tracking-[0.14em] text-[#0f295c] font-bold">La Nostra Missione</span>
            </div>
            <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight text-[#0f295c]">
              Tecnologia Italiana per le Sale Biliardo.
            </h2>
            <p class="text-slate-600 text-base leading-relaxed">
              <strong>BilliardSystem</strong> nasce per modernizzare i circoli sportivi, le ASD e le sale biliardi con un ecosistema unico che collega il tavolo da gioco, lo smartphone del tesserato e la regia del gestore.
            </p>
            <p class="text-slate-600 text-base leading-relaxed">
              Dal segnapunti su tablet e Android TV alle prenotazioni online per fascia oraria, fino all'automazione di luci e accessi con Badge RFID per sale H24: tutto è progettato per semplificare il lavoro in sala e offrire ai giocatori un'esperienza moderna e immediata.
            </p>
            <div class="pt-2 flex flex-wrap gap-3">
              <a href="<?php echo esc_url(home_url('/#configuratore')); ?>" class="px-6 py-3.5 rounded-2xl bg-gradient-to-r from-[#1452b8] to-[#0d3b8c] text-white text-sm font-semibold shadow-[0_8px_20px_rgba(20,82,184,0.25)] hover:opacity-95 transition-all">
                Richiedi Preventivo &rarr;
              </a>
            </div>
          </div>

          <div class="flex items-center justify-center gap-4">
            <img src="/wp-content/uploads/billiardsystem/official/app-tavoli-live.png" alt="BilliardSystem App Live" class="w-40 sm:w-48 rounded-[1.6rem] border-4 border-[#0f295c] shadow-xl">
            <img src="/wp-content/uploads/billiardsystem/official/app-profilo.png" alt="BilliardSystem Profilo" class="w-40 sm:w-48 rounded-[1.6rem] border-4 border-[#0f295c] shadow-xl translate-y-6">
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div class="bg-white rounded-[1.75rem] border border-[#e6ecf5] p-7 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-[#eef3fc] text-[#1452b8] flex items-center justify-center font-extrabold mb-4">01</div>
            <h3 class="text-lg font-extrabold text-[#0f295c] mb-2">App per Tesserati</h3>
            <p class="text-sm text-slate-600 leading-relaxed">Prenotazione tavoli Pomeriggio/Sera, punteggi in tempo reale, cambio sala e storico ricariche.</p>
          </div>
          <div class="bg-white rounded-[1.75rem] border border-[#e6ecf5] p-7 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-[#eef3fc] text-[#1452b8] flex items-center justify-center font-extrabold mb-4">02</div>
            <h3 class="text-lg font-extrabold text-[#0f295c] mb-2">Admin della Sala</h3>
            <p class="text-sm text-slate-600 leading-relaxed">Controllo completo via web di tavoli, prenotazioni da sala o app, gare, bar e incassi.</p>
          </div>
          <div class="bg-white rounded-[1.75rem] border border-[#e6ecf5] p-7 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-[#eef3fc] text-[#1452b8] flex items-center justify-center font-extrabold mb-4">03</div>
            <h3 class="text-lg font-extrabold text-[#0f295c] mb-2">Automazione RFID</h3>
            <p class="text-sm text-slate-600 leading-relaxed">Apertura tavoli e accensione automatica luci con badge ricaricabile anche per sale non presidiate.</p>
          </div>
        </div>
      </section>

    <?php elseif (is_page(['contatti', 'contact', 'contatto'])) : ?>
      <!-- ========================================== -->
      <!-- CONTATTI - BILLIARDSYSTEM                -->
      <!-- ========================================== -->
      <section class="max-w-5xl mx-auto px-6 md:px-16 -mt-8 relative z-20">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

          <!-- Info Card -->
          <div class="bg-white rounded-[2rem] border border-[#e6ecf5] shadow-[0_14px_40px_rgba(15,41,92,0.08)] p-8 space-y-6 h-fit">
            <div class="flex items-center gap-2.5">
              <span class="w-1 h-4 rounded-full bg-[#e02424]"></span>
              <span class="text-xs uppercase tracking-[0.14em] text-[#0f295c] font-bold">Recapiti Diretti</span>
            </div>
            <h2 class="text-2xl font-extrabold text-[#0f295c]">Parla con noi</h2>
            <p class="text-sm text-slate-600 leading-relaxed">
              Vuoi una demo di BilliardSystem o un preventivo su misura per la tua sala biliardi? Compila il modulo o scrivici direttamente.
            </p>
            <div class="space-y-4 pt-2">
              <a href="mailto:info@billiardsystem.it" class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-[#f4f6fa] hover:bg-[#eef3fc] transition-colors">
                <div class="w-9 h-9 rounded-xl bg-[#e3ecfa] text-[#1452b8] flex items-center justify-center flex-shrink-0">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <div class="min-w-0">
                  <div class="text-[11px] uppercase tracking-wider text-slate-400 font-bold">Email</div>
                  <div class="text-sm font-semibold text-[#0f295c] truncate"><?php echo esc_html(BILIARD_CONTACT_EMAIL); ?></div>
                </div>
              </a>
              <a href="tel:+393793624186" class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-[#f4f6fa] hover:bg-[#eef3fc] transition-colors">
                <div class="w-9 h-9 rounded-xl bg-[#e3ecfa] text-[#1452b8] flex items-center justify-center flex-shrink-0">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                </div>
                <div>
                  <div class="text-[11px] uppercase tracking-wider text-slate-400 font-bold">Telefono</div>
                  <div class="text-sm font-semibold text-[#0f295c]"><?php echo esc_html(defined('BILIARD_CONTACT_PHONE') ? BILIARD_CONTACT_PHONE : '+39 379 362 4186'); ?></div>
                </div>
              </a>
              <div class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-[#f4f6fa]">
                <div class="w-9 h-9 rounded-xl bg-[#e3ecfa] text-[#1452b8] flex items-center justify-center flex-shrink-0">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                  <div class="text-[11px] uppercase tracking-wider text-slate-400 font-bold">Sede</div>
                  <div class="text-sm font-semibold text-[#0f295c]">Italia</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Contact Form Card -->
          <div class="lg:col-span-2 bg-white rounded-[2rem] border border-[#e6ecf5] shadow-[0_14px_40px_rgba(15,41,92,0.08)] p-8 md:p-10">
            <form id="homepage-contact-form" class="space-y-5">
              <div class="flex items-center gap-2.5">
                <span class="w-1 h-4 rounded-full bg-[#e02424]"></span>
                <span class="text-xs font-extrabold uppercase tracking-wider text-[#0f295c]">Invia un Messaggio</span>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label for="contact-name" class="block text-[11px] uppercase tracking-wider text-slate-500 font-bold mb-1.5">Nome / Locale *</label>
                  <div class="relative flex items-center">
                    <span class="pointer-events-none absolute left-4 w-5 h-5 flex items-center justify-center text-[#e02424]">
                      <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                    </span>
                    <input id="contact-name" name="name" type="text" required class="biliard-input w-full bg-[#f4f6fa] border border-[#e6ecf5] text-[#0f295c] !pl-11 pr-4 py-3.5 rounded-2xl focus:outline-none focus:bg-white focus:border-[#1452b8] transition-all font-medium" placeholder="Es. ASD Biliardo Club">
                  </div>
                </div>
                <div>
                  <label for="contact-tables" class="block text-[11px] uppercase tracking-wider text-slate-500 font-bold mb-1.5">Numero Biliardi</label>
                  <div class="relative flex items-center">
                    <span class="pointer-events-none absolute left-4 w-5 h-5 flex items-center justify-center text-[#e02424]">
                      <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    </span>
                    <input id="contact-tables" name="tables" type="number" min="1" class="biliard-input w-full bg-[#f4f6fa] border border-[#e6ecf5] text-[#0f295c] !pl-11 pr-4 py-3.5 rounded-2xl focus:outline-none focus:bg-white focus:border-[#1452b8] transition-all font-medium" placeholder="Es. 8">
                  </div>
                </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label for="contact-email" class="block text-[11px] uppercase tracking-wider text-slate-500 font-bold mb-1.5">Email *</label>
                  <div class="relative flex items-center">
                    <span class="pointer-events-none absolute left-4 w-5 h-5 flex items-center justify-center text-[#e02424]">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </span>
                    <input id="contact-email" name="email" type="email" required class="biliard-input w-full bg-[#f4f6fa] border border-[#e6ecf5] text-[#0f295c] !pl-11 pr-4 py-3.5 rounded-2xl focus:outline-none focus:bg-white focus:border-[#1452b8] transition-all font-medium" placeholder="nome@email.it">
                  </div>
                </div>
                <div>
                  <label for="contact-phone" class="block text-[11px] uppercase tracking-wider text-slate-500 font-bold mb-1.5">Telefono / WhatsApp</label>
                  <div class="relative flex items-center">
                    <span class="pointer-events-none absolute left-4 w-5 h-5 flex items-center justify-center text-[#e02424]">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </span>
                    <input id="contact-phone" name="phone" type="tel" class="biliard-input w-full bg-[#f4f6fa] border border-[#e6ecf5] text-[#0f295c] !pl-11 pr-4 py-3.5 rounded-2xl focus:outline-none focus:bg-white focus:border-[#1452b8] transition-all font-medium" placeholder="333...">
                  </div>
                </div>
              </div>

              <div>
                <label for="contact-message" class="block text-[11px] uppercase tracking-wider text-slate-500 font-bold mb-1.5">Messaggio</label>
                <textarea id="contact-message" name="message" rows="4" class="w-full bg-[#f4f6fa] border border-[#e6ecf5] text-[#0f295c] p-4 rounded-2xl focus:outline-none focus:bg-white focus:border-[#1452b8] transition-all font-medium" placeholder="Raccontaci le esigenze della tua sala..."></textarea>
              </div>

              <div id="homepage-form-status" class="hidden text-sm font-semibold px-4 py-3 rounded-xl"></div>

              <button type="submit" class="w-full py-4 rounded-2xl bg-gradient-to-r from-[#1452b8] to-[#0d3b8c] text-white text-sm font-semibold hover:opacity-95 shadow-[0_10px_24px_rgba(20,82,184,0.28)] transition-all cursor-pointer">
                Invia Messaggio &rarr;
              </button>
            </form>
          </div>

        </div>
      </section>

    <?php else : ?>
      <!-- ========================================== -->
      <!-- ALTRE PAGINE WORDPRESS                     -->
      <!-- ========================================== -->
      <section class="max-w-4xl mx-auto px-6 md:px-16 -mt-8 relative z-20">
        <div class="bg-white rounded-[2rem] border border-[#e6ecf5] shadow-[0_14px_40px_rgba(15,41,92,0.08)] p-8 md:p-12 text-slate-700 leading-relaxed space-y-6">
          <?php the_content(); ?>
        </div>
      </section>
    <?php endif; ?>

  <?php endwhile; ?>

</main>

<?php get_template_part('template-parts/footer-curtain'); ?>

<?php
get_footer();

