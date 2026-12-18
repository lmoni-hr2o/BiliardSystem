<?php
/**
 * Single Post Template for BilliardSystem News & Aggiornamenti
 *
 * @package LuxuryDTCChild
 */

get_header();
?>

<main id="main-content-curtain-wrapper" class="relative z-10 w-full min-h-screen bg-[#f4f6fa] text-[#0f295c] font-sans pb-24">

  <?php while (have_posts()) : the_post(); ?>
    <section class="relative w-full bg-gradient-to-br from-[#1452b8] to-[#0d3b8c] text-white pt-32 pb-16 px-6 md:px-16">
      <div class="max-w-4xl mx-auto">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/20 text-xs font-semibold tracking-wide text-[#f4b904] mb-4">
          <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:underline text-white/90">Home</a>
          <span>/</span>
          <span>News</span>
          <span>/</span>
          <span><?php echo esc_html(get_the_date()); ?></span>
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight text-white leading-tight">
          <?php the_title(); ?>
        </h1>
      </div>
    </section>

    <article class="max-w-4xl mx-auto px-6 md:px-16 -mt-8 relative z-20">
      <div class="bg-white rounded-[2rem] border border-[#e6ecf5] shadow-[0_14px_40px_rgba(15,41,92,0.08)] p-8 md:p-12 space-y-6 text-slate-700 text-base md:text-lg leading-relaxed">
        <?php if (has_post_thumbnail()) : ?>
          <div class="rounded-2xl overflow-hidden mb-6">
            <?php the_post_thumbnail('large', ['class' => 'w-full h-auto']); ?>
          </div>
        <?php endif; ?>

        <?php the_content(); ?>

        <div class="pt-8 mt-8 border-t border-[#e6ecf5] flex flex-wrap items-center justify-between gap-4">
          <a href="<?php echo esc_url(home_url('/#wp-latest-posts')); ?>" class="text-sm font-bold text-[#1452b8] hover:underline">
            &larr; Torna alle News
          </a>
          <a href="<?php echo esc_url(home_url('/#configuratore')); ?>" class="px-6 py-3 rounded-2xl bg-gradient-to-r from-[#1452b8] to-[#0d3b8c] text-white text-sm font-semibold shadow-sm hover:opacity-95 transition-all">
            Richiedi Preventivo &rarr;
          </a>
        </div>
      </div>
    </article>
  <?php endwhile; ?>

</main>

<?php get_template_part('template-parts/footer-curtain'); ?>

<?php
get_footer();

