<?php
/**
 * Template Part: Curtain Reveal Footer with Marquee
 * Description: Fixed/sticky background curtain footer revealed on scroll with infinite GSAP ticker marquee.
 *
 * @package LuxuryDTCChild
 */
?>

<!-- CURTAIN-REVEAL FOOTER -->
<footer id="luxury-curtain-footer" class="sticky bottom-0 left-0 w-full min-h-[75vh] bg-[#f3f6fb] text-[#0b1f44] z-0 flex flex-col justify-between overflow-hidden select-none border-t border-[#0e4aa8]/10">

  <!-- Giant Infinite Marquee Ticker -->
  <div class="w-full py-16 overflow-hidden border-b border-[#0e4aa8]/10 relative z-10">
    <div id="footer-marquee-track" class="flex items-center gap-12 whitespace-nowrap will-change-transform">
      <span class="marquee-item text-[11vw] font-black uppercase tracking-tighter text-[#0e4aa8]/10 hover:text-[#0e4aa8]/20 transition-colors inline-block font-sans">
        BILLIARD SYSTEM &mdash; SMART AUTOMATION &mdash; APP &amp; ADMIN &mdash;
      </span>
      <span class="marquee-item text-[11vw] font-black uppercase tracking-tighter text-[#0e4aa8]/10 hover:text-[#0e4aa8]/20 transition-colors inline-block font-sans">
        BILLIARD SYSTEM &mdash; SMART AUTOMATION &mdash; APP &amp; ADMIN &mdash;
      </span>
      <span class="marquee-item text-[11vw] font-black uppercase tracking-tighter text-[#0e4aa8]/10 hover:text-[#0e4aa8]/20 transition-colors inline-block font-sans">
        BILLIARD SYSTEM &mdash; SMART AUTOMATION &mdash; APP &amp; ADMIN &mdash;
      </span>
    </div>
  </div>

  <!-- Footer Navigation & Contacts -->
  <div class="max-w-7xl mx-auto w-full px-6 md:px-16 py-16 grid grid-cols-1 md:grid-cols-4 gap-12 relative z-10">
    <!-- Brand Info -->
    <div class="md:col-span-2 space-y-6">
      <div class="flex items-center gap-3">
        <span class="w-3 h-3 rounded-full bg-[#1452b8]"></span>
        <span class="font-bold text-2xl tracking-tight text-[#0f295c]"><?php echo esc_html(get_bloginfo('name') ?: 'BilliardSystem'); ?></span>
      </div>
      <p class="text-slate-600 text-sm max-w-sm font-medium leading-relaxed">
        <?php echo esc_html(get_bloginfo('description') ?: 'Il sistema all-in-one per la gestione intelligente della tua sala biliardo. Hardware antimanomissione e software cloud per il massimo controllo e intrattenimento.'); ?>
      </p>
    </div>

    <!-- Quick Links -->
    <div class="space-y-4 text-xs text-slate-400 font-semibold">
      <h4 class="text-[#0f295c] uppercase tracking-wider font-bold">L'Ecosistema</h4>
      <?php if (has_nav_menu('footer')) : ?>
        <?php
        wp_nav_menu([
            'theme_location' => 'footer',
            'container'      => false,
            'menu_class'     => 'space-y-3 text-sm font-medium text-slate-600',
            'depth'          => 1,
            'fallback_cb'    => false,
        ]);
        ?>
      <?php else : ?>
        <ul class="space-y-3 text-sm font-medium text-slate-600">
          <li><a href="#showcase-pinned-section" class="hover:text-[#1452b8] transition-colors">Segnapunti &amp; Android TV</a></li>
          <li><a href="#showcase-pinned-section" class="hover:text-[#1452b8] transition-colors">Dirette Live &amp; Gare</a></li>
          <li><a href="#showcase-pinned-section" class="hover:text-[#1452b8] transition-colors">Automazione Sala (RFID)</a></li>
          <li><a href="#showcase-pinned-section" class="hover:text-[#1452b8] transition-colors">App Prenotazioni &amp; Bar</a></li>
          <li><a href="#configuratore" class="hover:text-[#e02424] transition-colors text-[#1452b8] font-bold">Richiedi Preventivo</a></li>
        </ul>
      <?php endif; ?>
    </div>

    <!-- Direct Contact -->
    <div class="space-y-4 text-xs text-slate-400 font-semibold">
      <h4 class="text-[#0f295c] uppercase tracking-wider font-bold">Contatti</h4>
      <p class="text-slate-600 leading-loose font-sans text-sm font-medium">
        Pistoia, Italia<br/>
        <?php
          $email = defined('BILIARD_CONTACT_EMAIL') ? BILIARD_CONTACT_EMAIL : 'info@billiardsystem.it';
          $phone = defined('BILIARD_CONTACT_PHONE') ? BILIARD_CONTACT_PHONE : '+39 379 362 4186';
          $tel   = 'tel:' . preg_replace('/[^+0-9]/', '', $phone);
        ?>
        <a href="mailto:<?php echo esc_attr($email); ?>" class="text-[#1452b8] hover:underline"><?php echo esc_html($email); ?></a><br/>
        <a href="<?php echo esc_attr($tel); ?>" class="text-[#1452b8] hover:underline"><?php echo esc_html($phone); ?></a><br/>
        <a href="<?php echo esc_url(home_url('/contatti/')); ?>" class="text-[#1452b8] hover:underline font-semibold">Scrivici ora &rarr;</a>
      </p>
    </div>
  </div>

  <!-- Copyright Bar -->
  <div class="border-t border-neutral-200 py-8 px-6 md:px-16 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs font-mono text-neutral-400 uppercase tracking-widest relative z-10 font-bold">
    <span>&copy; <?php echo date('Y'); ?> Biliard System. All rights reserved.</span>
    <span>Engineered in Italy</span>
  </div>
</footer>
