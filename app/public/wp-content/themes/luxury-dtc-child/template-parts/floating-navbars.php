<?php
/**
 * Template Part: Luxury Floating Navigation & Mobile Bottom CTA
 * Description: Deep Navy BilliardSystem pill navbar & mobile floating bottom action bar.
 *
 * @package LuxuryDTCChild
 */
?>

<!-- TOP FLOATING NAVBAR (BILLIARDSYSTEM NAVY PILL) -->
<header id="luxury-top-nav-wrap" class="fixed top-0 inset-x-0 z-50 flex justify-center pointer-events-none p-4 md:p-6 transition-all duration-300">
  <nav id="luxury-nav-pill" class="pointer-events-auto flex items-center justify-between gap-6 md:gap-12 px-5 md:px-8 py-3.5 rounded-full bg-[#0d2454]/90 border border-white/15 backdrop-blur-xl shadow-[0_15px_35px_rgba(11,31,68,0.35)] transition-all duration-300 ease-out will-change-transform">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-2.5 group text-white">
      <img src="/wp-content/uploads/billiardsystem/logo%20billiardsystem.png" alt="Biliard System" class="h-6 md:h-8 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
    </a>

    <!-- Desktop Navigation Links (WordPress Menu + Ancore) -->
    <?php if (has_nav_menu('primary')) : ?>
      <?php
      wp_nav_menu([
          'theme_location' => 'primary',
          'container'      => false,
          'menu_class'     => 'hidden md:flex items-center gap-7 text-xs tracking-wide font-sans text-blue-100 font-semibold',
          'depth'          => 1,
          'fallback_cb'    => false,
      ]);
      ?>
    <?php else : ?>
      <ul class="hidden md:flex items-center gap-8 text-xs tracking-wide font-sans text-blue-100 font-semibold">
        <li><a href="#hero-pinned-wrap" class="hover:text-[#f4b904] transition-colors">App Live</a></li>
        <li><a href="#showcase-pinned-section" class="hover:text-[#f4b904] transition-colors">Suite</a></li>
        <li><a href="#specs-bento-section" class="hover:text-[#f4b904] transition-colors">Admin &amp; Kit</a></li>
        <li><a href="#configuratore" class="hover:text-[#f4b904] transition-colors">Contatti</a></li>
      </ul>
    <?php endif; ?>

    <!-- Top Action CTA -->
    <div class="flex items-center gap-3">
      <a href="#configuratore" class="px-5 md:px-6 py-2 rounded-full bg-gradient-to-r from-[#1452b8] to-[#0d3b8c] border border-white/20 text-white font-sans text-xs font-semibold tracking-wide hover:opacity-95 transition-all shadow-[0_4px_15px_rgba(20,82,184,0.35)]">
        Richiedi Kit
      </a>
    </div>
  </nav>
</header>

<!-- MOBILE FLOATING BOTTOM ACTION BAR (APP TAB BAR STYLE) -->
<aside id="luxury-mobile-bottom-bar" class="md:hidden fixed bottom-5 inset-x-4 z-50 pointer-events-none flex justify-center transition-all duration-300">
  <div class="pointer-events-auto w-full max-w-sm flex items-center justify-between p-2 rounded-full bg-[#0d2454]/95 border border-white/15 backdrop-blur-2xl shadow-[0_20px_45px_rgba(11,31,68,0.65)]">
    <a href="<?php echo esc_url(home_url('/contatti/')); ?>" class="flex-1 py-3 text-center font-sans text-xs tracking-wide text-blue-100 hover:text-[#f4b904] transition-colors font-semibold border-r border-white/10">
      Contatti
    </a>
    <a href="#configuratore" class="flex-1 py-3 text-center rounded-full bg-gradient-to-r from-[#1452b8] to-[#0d3b8c] text-white font-sans text-xs tracking-wide font-semibold hover:opacity-95 transition-all shadow-[0_4px_15px_rgba(20,82,184,0.4)]">
      Richiedi Kit
    </a>
  </div>
</aside>

<!-- CUSTOM MAGNETIC CURSOR -->
<div id="luxury-custom-cursor" class="pointer-events-none fixed top-0 left-0 z-[9999] -translate-x-1/2 -translate-y-1/2 w-4 h-4 rounded-full bg-white mix-blend-difference flex items-center justify-center will-change-transform opacity-0 transition-opacity duration-300">
  <span id="cursor-label" class="opacity-0 font-mono text-[9px] uppercase font-bold tracking-widest text-black select-none pointer-events-none transition-opacity duration-200"></span>
</div>
