/**
 * Luxury DTC Theme - Main Client Bundle
 * Integrates: Lenis, GSAP ScrollTrigger, Swup.js Page Transitions, Micro-interactions
 */

let lenisInstance = null;

// Initialize or Reset Lenis Smooth Scrolling
function initLenis() {
  if (typeof window.Lenis === 'undefined') return null;

  if (lenisInstance) {
    lenisInstance.destroy();
  }

  lenisInstance = new Lenis({
    duration: 1.2,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    orientation: 'vertical',
    gestureOrientation: 'vertical',
    smoothWheel: true,
    wheelMultiplier: 1,
    touchMultiplier: 2,
    infinite: false,
  });

  if (typeof window.ScrollTrigger !== 'undefined') {
    lenisInstance.on('scroll', ScrollTrigger.update);

    gsap.ticker.add((time) => {
      lenisInstance.raf(time * 1000);
    });

    gsap.ticker.lagSmoothing(0);
  }

  return lenisInstance;
}

// Initialize Dynamic Animations on Current Page / View
function initPageAnimations() {
  if (typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') {
    return;
  }

  gsap.registerPlugin(ScrollTrigger);

  // --- SIMPLE SPLIT HERO ENTRANCE ANIMATION ---
  const heroWrap = document.querySelector('#hero-pinned-wrap');
  const titleLines = document.querySelectorAll('.title-line');
  const heroAppPhone = document.querySelector('#hero-iphone-mockup');

  if (heroWrap) {
    const introTl = gsap.timeline({ defaults: { ease: 'power4.out' } });

    if (titleLines.length) {
      introTl.fromTo(
        titleLines,
        { yPercent: 120, opacity: 0 },
        { yPercent: 0, opacity: 1, duration: 1.4, stagger: 0.15 }
      );
    }

    if (heroAppPhone) {
      introTl.fromTo(
        heroAppPhone,
        { x: 40, opacity: 0, scale: 0.96 },
        { x: 0, opacity: 1, scale: 1, duration: 1.1, ease: 'expo.out' },
        '-=1.0'
      );
    }
  }

  // iPhone Scroll Buttons & Clickable Active Dots
  const iphoneContainer = document.querySelector('#hero-iphone-carousel');
  const iphonePrevBtn = document.querySelector('#iphone-prev-btn');
  const iphoneNextBtn = document.querySelector('#iphone-next-btn');
  const iphoneDots = document.querySelectorAll('#iphone-dots button');

  if (iphoneContainer && iphonePrevBtn && iphoneNextBtn) {
    const updateDots = () => {
      if (!iphoneDots.length || !iphoneContainer.clientWidth) return;
      const idx = Math.round(iphoneContainer.scrollLeft / iphoneContainer.clientWidth);
      iphoneDots.forEach((dot, i) => {
        if (i === idx) {
          dot.classList.add('w-4', 'bg-[#f4b904]');
          dot.classList.remove('w-1.5', 'bg-white/35');
        } else {
          dot.classList.remove('w-4', 'bg-[#f4b904]');
          dot.classList.add('w-1.5', 'bg-white/35');
        }
      });
    };

    iphoneContainer.addEventListener('scroll', updateDots, { passive: true });

    iphoneDots.forEach((dot) => {
      dot.addEventListener('click', (e) => {
        e.preventDefault();
        const index = Number(dot.getAttribute('data-slide-index') || 0);
        iphoneContainer.scrollTo({ left: index * iphoneContainer.clientWidth, behavior: 'smooth' });
      });
    });

    iphonePrevBtn.addEventListener('click', (e) => {
      e.preventDefault();
      iphoneContainer.scrollBy({ left: -iphoneContainer.clientWidth, behavior: 'smooth' });
    });
    iphoneNextBtn.addEventListener('click', (e) => {
      e.preventDefault();
      iphoneContainer.scrollBy({ left: iphoneContainer.clientWidth, behavior: 'smooth' });
    });
  }

  // ----------------------------------------------------
  // --- DRINKZOI-STYLE 3D & PARALLAX ANIMATIONS ---
  // ----------------------------------------------------

  // 1. Floating Orbs (Billiard Balls Abstract Background)
  const orbs = document.querySelectorAll('[data-orb]');
  orbs.forEach((orb, i) => {
    gsap.to(orb, {
      y: 'random(-100, 100)',
      x: 'random(-100, 100)',
      rotation: 'random(-180, 180)',
      scale: 'random(0.8, 1.2)',
      duration: 'random(10, 20)',
      repeat: -1,
      yoyo: true,
      ease: 'sine.inOut',
      delay: i * -2,
    });
  });

  // 2. Staggered Text Reveals (Hero & Headers)
  const revealTexts = document.querySelectorAll('[data-reveal-text]');
  revealTexts.forEach((textBlock) => {
    gsap.from(textBlock, {
      scrollTrigger: {
        trigger: textBlock,
        start: 'top 85%',
      },
      y: 40,
      opacity: 0,
      rotationX: -20,
      transformOrigin: '50% 50% -50',
      duration: 1.2,
      ease: 'power3.out',
    });
  });

  // 3. Smooth 3D Stacked Phones Entrance (No conflicting scrub/bounce)
  const stack3D = document.querySelector('[data-stack-3d]');
  if (stack3D) {
    gsap.from(stack3D, {
      scrollTrigger: {
        trigger: stack3D,
        start: 'top 82%',
        once: true,
      },
      y: 35,
      opacity: 0,
      scale: 0.96,
      duration: 0.9,
      ease: 'power3.out',
    });
  }

  // 4. Hero Logo Floating Parallax
  const heroLogo = document.querySelector('#hero-main-ball');
  const mainRender = document.querySelector('[data-main-3d-render]');
  
  if (heroLogo && mainRender) {
    // Continuous floating breathing effect
    gsap.to(mainRender, {
      y: -25,
      rotationZ: 2,
      rotationX: 5,
      duration: 4,
      repeat: -1,
      yoyo: true,
      ease: 'sine.inOut'
    });

    // Intense Scroll Parallax
    gsap.to(heroLogo, {
      scrollTrigger: {
        trigger: '#hero-pinned-wrap',
        start: 'top top',
        end: 'bottom top',
        scrub: 1.5,
      },
      yPercent: 60,
      rotationX: -45,
      rotationY: 15,
      scale: 0.6,
      opacity: 0,
      ease: 'power1.inOut'
    });
  }

  // --- HORIZONTAL PINNED SHOWCASE LOGIC ---
  const showcaseSection = document.querySelector('#showcase-pinned-section');
  const showcaseTrack = document.querySelector('#showcase-track');
  const showcaseCards = gsap.utils.toArray('[data-showcase-card]');

  if (showcaseSection && showcaseTrack && showcaseCards.length) {
    const mm = gsap.matchMedia();

    mm.add('(min-width: 768px)', () => {
      const getScrollAmount = () => -(showcaseTrack.scrollWidth - window.innerWidth + (window.innerWidth * 0.1));

      const horizontalTween = gsap.to(showcaseTrack, {
        x: getScrollAmount,
        ease: 'none',
        scrollTrigger: {
          trigger: showcaseSection,
          start: 'top top',
          end: () => `+=${showcaseTrack.scrollWidth - window.innerWidth}`,
          pin: true,
          scrub: 1,
          invalidateOnRefresh: true,
          anticipatePin: 1,
          onUpdate: () => {
            const viewportCenter = window.innerWidth / 2;
            showcaseCards.forEach((card) => {
              const rect = card.getBoundingClientRect();
              const cardCenter = rect.left + rect.width / 2;
              const distanceFromCenter = Math.abs(viewportCenter - cardCenter);
              const maxDistance = window.innerWidth * 0.45;
              const ratio = Math.max(0, 1 - (distanceFromCenter / maxDistance));

              gsap.to(card, {
                scale: 0.95 + (0.1 * ratio),
                opacity: 0.45 + (0.55 * ratio),
                duration: 0.25,
                ease: 'power1.out',
                overwrite: 'auto',
              });
            });
          },
        },
      });

      return () => {
        horizontalTween.scrollTrigger?.kill();
        horizontalTween.kill();
      };
    });

    mm.add('(max-width: 767px)', () => {
      gsap.set(showcaseCards, { clearProps: 'all' });
      gsap.set(showcaseTrack, { clearProps: 'all' });
    });
  }

  // --- BENTO SPECS 3D TILT & BATCH ENTRY LOGIC ---
  const tiltCards = gsap.utils.toArray('[data-tilt-card]');

  if (tiltCards.length) {
    ScrollTrigger.batch(tiltCards, {
      start: 'top 85%',
      once: true,
      onEnter: (batch) => {
        gsap.fromTo(
          batch,
          { opacity: 0, y: 60, scale: 0.94 },
          {
            opacity: 1,
            y: 0,
            scale: 1,
            duration: 1.1,
            stagger: 0.15,
            ease: 'power3.out',
            overwrite: 'auto',
          }
        );
      },
    });

    tiltCards.forEach((card) => {
      const handleMouseMove = (e) => {
        const rect = card.getBoundingClientRect();
        const cardX = e.clientX - rect.left;
        const cardY = e.clientY - rect.top;
        const centerX = rect.width / 2;
        const centerY = rect.height / 2;

        const rotateX = ((cardY - centerY) / centerY) * -9;
        const rotateY = ((cardX - centerX) / centerX) * 9;

        gsap.to(card, {
          rotationX: rotateX,
          rotationY: rotateY,
          transformPerspective: 1000,
          scale: 1.02,
          duration: 0.4,
          ease: 'power2.out',
          overwrite: 'auto',
        });
      };

      const handleMouseLeave = () => {
        gsap.to(card, {
          rotationX: 0,
          rotationY: 0,
          scale: 1,
          duration: 0.7,
          ease: 'power3.out',
          overwrite: 'auto',
        });
      };

      card.addEventListener('mousemove', handleMouseMove);
      card.addEventListener('mouseleave', handleMouseLeave);
    });
  }

  // --- FLOATING NAVBAR & BOTTOM CTA SCROLL LOGIC ---
  const navWrap = document.querySelector('#luxury-top-nav-wrap');
  const navPill = document.querySelector('#luxury-nav-pill');
  const mobileBar = document.querySelector('#luxury-mobile-bottom-bar');

  if (navPill) {
    let lastScrollY = window.scrollY;
    let ticking = false;

    const onScroll = () => {
      lastScrollY = window.scrollY;
      if (!ticking) {
        window.requestAnimationFrame(() => {
          if (lastScrollY > 100) {
            navPill.classList.add('scale-[0.93]', 'py-2.5', 'bg-[#0d2454]/95', 'shadow-[0_20px_40px_rgba(11,31,68,0.5)]');
            navPill.classList.remove('py-3.5', 'bg-[#0d2454]/90');
            if (navWrap) navWrap.classList.add('pt-2');
          } else {
            navPill.classList.remove('scale-[0.93]', 'py-2.5', 'bg-[#0d2454]/95', 'shadow-[0_20px_40px_rgba(11,31,68,0.5)]');
            navPill.classList.add('py-3.5', 'bg-[#0d2454]/90');
            if (navWrap) navWrap.classList.remove('pt-2');
          }

          if (mobileBar) {
            if (lastScrollY > 150) {
              mobileBar.classList.remove('translate-y-24', 'opacity-0');
              mobileBar.classList.add('translate-y-0', 'opacity-100');
            } else {
              mobileBar.classList.add('translate-y-24', 'opacity-0');
              mobileBar.classList.remove('translate-y-0', 'opacity-100');
            }
          }

          ticking = false;
        });
        ticking = true;
      }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }



  // --- CUSTOM MAGNETIC CURSOR LOGIC (gsap.quickTo zero-lag) ---
  const cursor = document.querySelector('#luxury-custom-cursor');
  const cursorLabel = document.querySelector('#cursor-label');

  if (cursor && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    const xTo = gsap.quickTo(cursor, 'x', { duration: 0.15, ease: 'power2.out' });
    const yTo = gsap.quickTo(cursor, 'y', { duration: 0.15, ease: 'power2.out' });

    let isVisible = false;

    window.addEventListener('mousemove', (e) => {
      if (!isVisible) {
        gsap.to(cursor, { opacity: 1, duration: 0.2 });
        isVisible = true;
      }
      xTo(e.clientX);
      yTo(e.clientY);
    });

    window.addEventListener('mouseleave', () => {
      gsap.to(cursor, { opacity: 0, duration: 0.2 });
      isVisible = false;
    });

    // Expand cursor over interactive sliders and showcase cards
    const dragTargets = document.querySelectorAll('#showcase-pinned-section, [data-showcase-card]');
    dragTargets.forEach((target) => {
      target.addEventListener('mouseenter', () => {
        gsap.to(cursor, {
          width: 80,
          height: 80,
          backgroundColor: '#ffffff',
          mixBlendMode: 'normal',
          duration: 0.3,
          ease: 'power2.out',
        });
        if (cursorLabel) {
          cursorLabel.textContent = 'Trascina';
          gsap.to(cursorLabel, { opacity: 1, duration: 0.2 });
        }
      });

      target.addEventListener('mouseleave', () => {
        gsap.to(cursor, {
          width: 16,
          height: 16,
          backgroundColor: '#ffffff',
          mixBlendMode: 'difference',
          duration: 0.3,
          ease: 'power2.out',
        });
        if (cursorLabel) {
          gsap.to(cursorLabel, { opacity: 0, duration: 0.15 });
        }
      });
    });

    // Expand cursor over bento cards / specs
    const exploreTargets = document.querySelectorAll('[data-tilt-card]');
    exploreTargets.forEach((target) => {
      target.addEventListener('mouseenter', () => {
        gsap.to(cursor, {
          width: 70,
          height: 70,
          backgroundColor: '#ffffff',
          mixBlendMode: 'normal',
          duration: 0.3,
          ease: 'power2.out',
        });
        if (cursorLabel) {
          cursorLabel.textContent = 'Esplora';
          gsap.to(cursorLabel, { opacity: 1, duration: 0.2 });
        }
      });

      target.addEventListener('mouseleave', () => {
        gsap.to(cursor, {
          width: 16,
          height: 16,
          backgroundColor: '#ffffff',
          mixBlendMode: 'difference',
          duration: 0.3,
          ease: 'power2.out',
        });
        if (cursorLabel) {
          gsap.to(cursorLabel, { opacity: 0, duration: 0.15 });
        }
      });
    });
  }

  // --- FOOTER MARQUEE INFINITE TICKER LOGIC ---
  const marqueeTrack = document.querySelector('#footer-marquee-track');
  if (marqueeTrack) {
    const marqueeItems = marqueeTrack.querySelectorAll('.marquee-item');
    if (marqueeItems.length) {
      // Loop smoothly from 0% to -33.333% (1/3 of the track)
      const marqueeTween = gsap.to(marqueeTrack, {
        xPercent: -33.333,
        duration: 25,
        ease: 'none',
        repeat: -1,
      });

      // Subtle velocity skew/acceleration on scroll
      if (typeof window.ScrollTrigger !== 'undefined') {
        ScrollTrigger.create({
          trigger: '#luxury-curtain-footer',
          start: 'top bottom',
          end: 'bottom bottom',
          onUpdate: (self) => {
            const timeScale = 1 + Math.min(Math.abs(self.getVelocity() / 300), 4);
            gsap.to(marqueeTween, { timeScale: timeScale, duration: 0.3, overwrite: 'auto' });
            gsap.to(marqueeTween, { timeScale: 1, duration: 1, delay: 0.2 });
          },
        });
      }
    }
  }

  // --- OFF-CANVAS QUOTE DRAWER LOGIC (GSAP TIMELINE) ---
  const drawerWrap = document.querySelector('#quote-drawer-wrap');
  const drawerOverlay = document.querySelector('#quote-drawer-overlay');
  const drawerPanel = document.querySelector('#quote-drawer-panel');
  const drawerCloseBtn = document.querySelector('#quote-drawer-close-btn');
  const drawerTriggers = document.querySelectorAll('[href="#configuratore"], [data-open-quote-drawer]');

  if (drawerWrap && drawerPanel && drawerOverlay) {
    let isDrawerOpen = false;

    // Build timeline paused
    const drawerTl = gsap.timeline({
      paused: true,
      onReverseComplete: () => {
        gsap.set(drawerWrap, { autoAlpha: 0 });
        if (lenisInstance) lenisInstance.start();
      },
    });

    drawerTl
      .set(drawerWrap, { autoAlpha: 1 })
      .to(drawerOverlay, { opacity: 1, duration: 0.35, ease: 'power2.out' }, 0)
      .to(drawerPanel, {
        x: '0%',
        duration: 0.55,
        ease: 'power3.out',
      }, 0);

    const openDrawer = (e) => {
      if (e) e.preventDefault();
      if (isDrawerOpen) return;
      isDrawerOpen = true;
      if (lenisInstance) lenisInstance.stop();
      drawerTl.play();
    };

    const closeDrawer = () => {
      if (!isDrawerOpen) return;
      isDrawerOpen = false;
      drawerTl.reverse();
    };

    // Trigger binding
    drawerTriggers.forEach((btn) => {
      btn.addEventListener('click', openDrawer);
    });

    if (drawerCloseBtn) drawerCloseBtn.addEventListener('click', closeDrawer);
    drawerOverlay.addEventListener('click', closeDrawer);

    // Escape Key Listener
    window.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && isDrawerOpen) {
        closeDrawer();
      }
    });

    // Real AJAX submission for Quote Drawer Form
    const drawerForm = document.querySelector('#quote-drawer-form');
    if (drawerForm) {
      drawerForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const submitBtn = drawerForm.querySelector('button[type="submit"]');
        const originalText = submitBtn ? submitBtn.textContent : '';
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.textContent = 'Invio in corso...';
        }

        const formData = new FormData(drawerForm);
        formData.append('action', 'biliard_send_quote');
        if (window.biliardAjax?.nonce) {
          formData.append('nonce', window.biliardAjax.nonce);
        }
        // Map drawer select fields
        if (formData.has('model')) formData.append('package', formData.get('model'));
        if (formData.has('budget')) formData.append('tables', formData.get('budget'));

        try {
          const res = await fetch(window.biliardAjax?.ajaxUrl || '/wp-admin/admin-ajax.php', {
            method: 'POST',
            body: formData,
          });
          const data = await res.json();
          if (submitBtn) {
            submitBtn.textContent = data.success ? 'Richiesta Inviata ✓' : (data.data?.message || 'Errore invio');
          }
          if (data.success) {
            setTimeout(() => {
              closeDrawer();
              if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
              }
              drawerForm.reset();
            }, 1600);
          } else if (submitBtn) {
            submitBtn.disabled = false;
          }
        } catch {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Errore di rete, riprova';
          }
        }
      });
    }
  }

  // --- REAL AJAX SUBMISSION FOR HOMEPAGE CONTACT FORM ---
  const homepageForm = document.querySelector('#homepage-contact-form');
  const homepageStatus = document.querySelector('#homepage-form-status');
  if (homepageForm) {
    homepageForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const submitBtn = homepageForm.querySelector('button[type="submit"]');
      const originalText = submitBtn ? submitBtn.textContent : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Invio in corso...';
      }
      if (homepageStatus) {
        homepageStatus.classList.add('hidden');
      }

      const formData = new FormData(homepageForm);
      formData.append('action', 'biliard_send_quote');
      if (window.biliardAjax?.nonce) {
        formData.append('nonce', window.biliardAjax.nonce);
      }

      try {
        const res = await fetch(window.biliardAjax?.ajaxUrl || '/wp-admin/admin-ajax.php', {
          method: 'POST',
          body: formData,
        });
        const data = await res.json();
        if (homepageStatus) {
          homepageStatus.textContent = data.data?.message || (data.success ? 'Richiesta inviata con successo!' : 'Errore durante l\'invio.');
          homepageStatus.classList.remove('hidden', 'bg-red-50', 'text-red-700', 'bg-emerald-50', 'text-emerald-700');
          if (data.success) {
            homepageStatus.classList.add('bg-emerald-50', 'text-emerald-700');
            homepageForm.reset();
          } else {
            homepageStatus.classList.add('bg-red-50', 'text-red-700');
          }
        }
      } catch {
        if (homepageStatus) {
          homepageStatus.textContent = 'Errore di connessione. Riprova tra poco.';
          homepageStatus.classList.remove('hidden', 'bg-emerald-50', 'text-emerald-700');
          homepageStatus.classList.add('bg-red-50', 'text-red-700');
        }
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = originalText;
        }
      }
    });
  }

  // Generic Luxury Reveal Elements
  const reveals = document.querySelectorAll('[data-luxury-reveal]');
  reveals.forEach((element) => {
    gsap.fromTo(
      element,
      { y: 40, opacity: 0 },
      {
        y: 0,
        opacity: 1,
        duration: 1.2,
        ease: 'power3.out',
        scrollTrigger: {
          trigger: element,
          start: 'top 85%',
          toggleActions: 'play none none reverse',
        },
      }
    );
  });
}

// --- SWUP.JS INTEGRATION & LIFECYCLE HOOKS ---
document.addEventListener('DOMContentLoaded', () => {
  initLenis();
  initPageAnimations();

  if (typeof window.Swup !== 'undefined') {
    const plugins = [];

    // Optional top progress bar plugin
    if (typeof window.SwupProgressPlugin !== 'undefined') {
      plugins.push(new window.SwupProgressPlugin({
        className: 'swup-progress-bar',
        transition: 300,
        delay: 0,
        finishAnimation: true,
      }));
    }

    const swup = new window.Swup({
      containers: ['#swup', '#content', '#primary'],
      animationSelector: '[class*="transition-"]',
      plugins,
    });

    // Before transition out: Pause scroll & kill stale triggers
    swup.hooks.on('visit:start', () => {
      if (lenisInstance) lenisInstance.stop();
    });

    // Content replaced: Reset scroll to top, restart Lenis, rebuild GSAP triggers
    swup.hooks.on('content:replace', () => {
      window.scrollTo(0, 0);

      // Kill previous ScrollTrigger instances to prevent duplicates/memory leaks
      if (typeof window.ScrollTrigger !== 'undefined') {
        ScrollTrigger.getAll().forEach((trigger) => trigger.kill());
      }

      // Re-initialize Lenis and page animations
      initLenis();
      if (lenisInstance) {
        lenisInstance.scrollTo(0, { immediate: true });
        lenisInstance.start();
      }

      initPageAnimations();

      // Refresh ScrollTrigger calculations after dynamic asset decode or fallback
      syncAssetsAndRefreshScrollTrigger();
    });

    // Ensure ScrollTrigger refreshes after entrance transition finishes
    swup.hooks.on('visit:end', () => {
      syncAssetsAndRefreshScrollTrigger();
    });
  }

  // Initial page load asset synchronization
  syncAssetsAndRefreshScrollTrigger();
});

// --- ASSET DECODE PROMISE & SCROLLTRIGGER REFRESH SYNC ---
function syncAssetsAndRefreshScrollTrigger() {
  if (typeof window.ScrollTrigger === 'undefined') return;

  const images = Array.from(document.querySelectorAll('img'));
  let refreshed = false;

  const doRefresh = () => {
    if (refreshed) return;
    refreshed = true;
    ScrollTrigger.refresh();
  };

  // 1. Fallback timer: guarantees recalculation within 800ms even on network stall
  const fallbackTimer = setTimeout(doRefresh, 800);

  // 2. Window fully loaded event
  if (document.readyState === 'complete') {
    doRefresh();
  } else {
    window.addEventListener('load', doRefresh, { once: true });
  }

  // 3. Native Image Decode Promises for all DOM <img> assets
  if (images.length > 0 && 'decode' in HTMLImageElement.prototype) {
    const decodePromises = images.map((img) => {
      if (img.complete && img.naturalHeight !== 0) {
        return Promise.resolve();
      }
      return img.decode().catch(() => Promise.resolve());
    });

    Promise.all(decodePromises).then(() => {
      clearTimeout(fallbackTimer);
      doRefresh();
    });
  }
}

