<?php
/**
 * Luxury DTC Child Theme functions and definitions

 *
 * @package LuxuryDTCChild
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Email di destinazione per il modulo contatti / preventivi.
 * Sostituisci il valore qui sotto con la tua email personale (es. 'info@tuodominio.it'),
 * oppure lascia get_option('admin_email') per usare l'email amministratore di WordPress.
 */
if (!defined('BILIARD_CONTACT_EMAIL')) {
    define('BILIARD_CONTACT_EMAIL', 'info@billiardsystem.it');
}
if (!defined('BILIARD_CONTACT_PHONE')) {
    define('BILIARD_CONTACT_PHONE', '+39 379 362 4186');
}

// Modulo SEO & GEO (Meta, Open Graph, Schema.org JSON-LD, llms.txt)
require_once get_stylesheet_directory() . '/inc/seo-geo.php';

// Supporto WordPress (Menu, Immagini in evidenza, Logo)
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('menus');

    register_nav_menus([
        'primary' => __('Menu Principale BilliardSystem', 'luxury-dtc-child'),
        'footer'  => __('Menu Footer BilliardSystem', 'luxury-dtc-child'),
    ]);
});

add_action('wp_enqueue_scripts', function () {
    // Google Fonts: Inter (stile iOS/Flutter App BilliardSystem)
    wp_enqueue_style(
        'biliard-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap',
        [],
        null
    );

    // Parent theme styles
    wp_enqueue_style(
        'astra-parent-theme-css',
        get_template_directory_uri() . '/style.css',
        [],
        ASTRA_THEME_VERSION
    );

    // Child theme styles
    wp_enqueue_style(
        'luxury-dtc-style',
        get_stylesheet_uri(),
        ['astra-parent-theme-css', 'biliard-google-fonts'],
        wp_get_theme()->get('Version') . '-' . time()
    );

    // Tailwind Play CDN + Font Config
    wp_enqueue_script('tailwind-cdn', 'https://cdn.tailwindcss.com', [], null, false);
    wp_add_inline_script('tailwind-cdn', "
      tailwind.config = {
        theme: {
          extend: {
            fontFamily: {
              sans: ['Inter', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
              mono: ['Inter', '-apple-system', 'BlinkMacSystemFont', 'sans-serif']
            }
          }
        }
      };
    ");

    // Lenis CSS (prevents scroll jitter and anchors html/body layout correctly)
    wp_enqueue_style('lenis-style', 'https://unpkg.com/lenis@1.1.20/dist/lenis.css', [], '1.1.20');

    // GSAP Core & ScrollTrigger
    wp_enqueue_script('gsap', 'https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js', [], '3.12.7', true);
    wp_enqueue_script('gsap-scroll-trigger', 'https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/ScrollTrigger.min.js', ['gsap'], '3.12.7', true);

    // Lenis Core
    wp_enqueue_script('lenis', 'https://unpkg.com/lenis@1.1.20/dist/lenis.min.js', [], '1.1.20', true);

    // Swup Core & Progress Plugin
    wp_enqueue_script('swup', 'https://unpkg.com/swup@4/dist/Swup.umd.js', [], '4.0.0', true);
    wp_enqueue_script('swup-progress-plugin', 'https://unpkg.com/@swup/progress-plugin@3/dist/index.umd.js', ['swup'], '3.0.0', true);

    // Main script bundle
    $main_js_path = get_stylesheet_directory() . '/assets/js/main.js';
    $main_js_uri = get_stylesheet_directory_uri() . '/assets/js/main.js';
    $version = file_exists($main_js_path) ? filemtime($main_js_path) : wp_get_theme()->get('Version');

    wp_enqueue_script(
        'luxury-dtc-main',
        $main_js_uri,
        ['gsap', 'gsap-scroll-trigger', 'lenis', 'swup', 'swup-progress-plugin'],
        $version . '-' . time(),
        true
    );

    wp_localize_script('luxury-dtc-main', 'biliardAjax', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('biliard_quote_nonce'),
    ]);
}, 20);

// Automatically use the DTC Luxury Homepage Template on front page or when requested
add_filter('template_include', function ($template) {
    if (is_front_page()) {
        $custom_template = get_stylesheet_directory() . '/template-homepage.php';
        if (file_exists($custom_template)) {
            return $custom_template;
        }
    }
    return $template;
}, 99);


// Shortcode to render the Luxury Billiard Hero section anywhere (Elementor, Gutenberg, or PHP templates)
add_shortcode('luxury_billiard_hero', function () {
    ob_start();
    get_template_part('template-parts/hero-billiard');
    return ob_get_clean();
});

// Shortcode to render the Horizontal Pinned Showcase section
add_shortcode('luxury_horizontal_showcase', function () {
    ob_start();
    get_template_part('template-parts/showcase-horizontal');
    return ob_get_clean();
});

// Shortcode to render the Technical Specifications Bento Grid section
add_shortcode('luxury_specs_bento', function () {
    ob_start();
    get_template_part('template-parts/specs-bento');
    return ob_get_clean();
});

// Render floating navbars & quote drawer globally or via shortcode
add_action('wp_body_open', function () {
    get_template_part('template-parts/floating-navbars');
    get_template_part('template-parts/quote-drawer');
});

add_shortcode('luxury_quote_drawer', function () {
    ob_start();
    get_template_part('template-parts/quote-drawer');
    return ob_get_clean();
});


add_shortcode('luxury_floating_nav', function () {
    ob_start();
    get_template_part('template-parts/floating-navbars');
    return ob_get_clean();
});



// Shortcode to render the Curtain Reveal Footer with Marquee
add_shortcode('luxury_curtain_footer', function () {
    ob_start();
    get_template_part('template-parts/footer-curtain');
    return ob_get_clean();
});

/**
 * 1. Evita che gli stili globali di Gutenberg sovrascrivano il layout della Homepage
 */
add_action('wp_enqueue_scripts', function () {
    if (is_front_page()) {
        wp_dequeue_style('wp-block-library');
        wp_dequeue_style('wp-block-library-theme');
        wp_dequeue_style('global-styles');
        wp_dequeue_style('classic-theme-styles');
    }
}, 100);

/**
 * 3. Nascondi il contenuto della pagina WP editor sulla homepage (evita bleed del testo)
 *    Il template-homepage.php gestisce tutto il layout — il contenuto del post non serve.
 */
add_filter('the_content', function ($content) {
    if (is_front_page()) {
        return '';
    }
    return $content;
}, 1);

// Nascondi anche il titolo della pagina e l'area entry sull'homepage tramite hook Astra
add_filter('astra_the_title_enabled', function ($val) {
    if (is_front_page()) return false;
    return $val;
});

/**
 * 2. Add 'defer' attribute to non-critical external scripts (GSAP, ScrollTrigger, Lenis, Swup)
 */
add_filter('script_loader_tag', function ($tag, $handle, $src) {
    if (is_admin())
        return $tag;

    $defer_handles = [
        'gsap',
        'gsap-scroll-trigger',
        'lenis',
        'swup',
        'swup-progress-plugin',
        'luxury-dtc-main',
    ];

    if (in_array($handle, $defer_handles, true)) {
        if (strpos($tag, ' defer') === false) {
            $tag = str_replace(' src=', ' defer src=', $tag);
        }
    }

    return $tag;
}, 10, 3);

/**
 * 3. AJAX Handler per invio email dal modulo contatti / preventivi
 */
function biliard_handle_quote_submission() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'biliard_quote_nonce')) {
        wp_send_json_error(['message' => 'Verifica di sicurezza non riuscita. Ricarica la pagina e riprova.'], 403);
    }

    $name    = isset($_POST['name'])    ? sanitize_text_field(wp_unslash($_POST['name']))       : '';
    $email   = isset($_POST['email'])   ? sanitize_email(wp_unslash($_POST['email']))           : '';
    $phone   = isset($_POST['phone'])   ? sanitize_text_field(wp_unslash($_POST['phone']))      : '';
    $city    = isset($_POST['city'])    ? sanitize_text_field(wp_unslash($_POST['city']))       : '';
    $tables  = isset($_POST['tables'])  ? sanitize_text_field(wp_unslash($_POST['tables']))     : '';
    $package = isset($_POST['package']) ? sanitize_text_field(wp_unslash($_POST['package']))   : '';
    $model   = isset($_POST['model'])   ? sanitize_text_field(wp_unslash($_POST['model']))     : '';
    $budget  = isset($_POST['budget'])  ? sanitize_text_field(wp_unslash($_POST['budget']))    : '';
    $modules = isset($_POST['modules']) && is_array($_POST['modules'])
        ? array_map('sanitize_text_field', wp_unslash($_POST['modules']))
        : [];
    $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';

    // Normalizza: il drawer usa model/budget, la homepage usa package/tables
    if (empty($package) && !empty($model))  $package = $model;
    if (empty($tables)  && !empty($budget)) $tables  = $budget;

    if (empty($name) || (empty($email) && empty($phone))) {
        wp_send_json_error(['message' => 'Inserisci il nome e almeno un recapito (Email o Telefono).'], 400);
    }

    if (!empty($email) && !is_email($email)) {
        wp_send_json_error(['message' => 'Indirizzo email non valido.'], 400);
    }

    $to      = apply_filters('biliard_contact_email', BILIARD_CONTACT_EMAIL);
    $subject = sprintf('[BilliardSystem] Nuova richiesta da %s', $name);

    // ── EMAIL HTML BRANDED ─────────────────────────────────────────────
    $row = function(string $label, string $value, string $color = '#1452b8') {
        if (empty($value)) return '';
        return "
        <tr>
          <td style='padding:10px 16px;background:#f4f6fa;font-size:11px;text-transform:uppercase;letter-spacing:.08em;color:#64748b;font-weight:700;width:160px;vertical-align:top;'>{$label}</td>
          <td style='padding:10px 16px;font-size:14px;color:#0f295c;font-weight:600;vertical-align:top;'>" . nl2br(esc_html($value)) . "</td>
        </tr>";
    };

    $rows  = $row('Nome / Circolo',     $name);
    $rows .= $row('Email',              $email ?: '—');
    $rows .= $row('Telefono / WA',      $phone ?: '—');
    $rows .= $row('Città / Regione',    $city);
    $rows .= $row('N° Biliardi',        $tables);
    $rows .= $row('Pacchetto',          $package);
    if (!empty($modules)) {
        $rows .= $row('Moduli extra',   implode(', ', $modules));
    }
    $rows .= $row('Note / Messaggio',   $message);

    $timestamp = wp_date('d/m/Y H:i', time());

    $html_body = "
<!DOCTYPE html>
<html>
<head><meta charset='UTF-8'></head>
<body style='margin:0;padding:0;background:#f4f6fa;font-family:Inter,Arial,sans-serif;'>
  <table width='100%' cellpadding='0' cellspacing='0' style='background:#f4f6fa;padding:40px 0;'>
    <tr><td align='center'>
      <table width='560' cellpadding='0' cellspacing='0' style='background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 4px 32px rgba(15,41,92,.10);'>

        <!-- HEADER -->
        <tr>
          <td style='background:linear-gradient(90deg,#1452b8,#0d3b8c);padding:32px 32px 24px;'>
            <p style='margin:0 0 4px;font-size:11px;color:#f4b904;text-transform:uppercase;letter-spacing:.14em;font-weight:700;'>BilliardSystem Official</p>
            <h1 style='margin:0;font-size:22px;color:#ffffff;font-weight:800;letter-spacing:-.02em;'>Nuova Richiesta di Preventivo</h1>
            <p style='margin:8px 0 0;font-size:13px;color:#a9c4f0;'>{$timestamp} · Pistoia, Italia</p>
          </td>
        </tr>

        <!-- ALERT BADGE -->
        <tr>
          <td style='padding:20px 32px 0;'>
            <div style='background:#eef3fc;border-left:4px solid #1452b8;border-radius:8px;padding:12px 16px;'>
              <p style='margin:0;font-size:13px;color:#0f295c;font-weight:600;'>
                📋 Hai ricevuto una nuova richiesta dal sito <strong>billiardsystem.it</strong>
              </p>
            </div>
          </td>
        </tr>

        <!-- DATA TABLE -->
        <tr>
          <td style='padding:24px 32px;'>
            <table width='100%' cellpadding='0' cellspacing='0' style='border-radius:12px;overflow:hidden;border:1px solid #e6ecf5;'>
              {$rows}
            </table>
          </td>
        </tr>

        <!-- CTA -->
        <tr>
          <td style='padding:0 32px 32px;'>
            <table cellpadding='0' cellspacing='0'>
              <tr>
                <td style='border-radius:12px;background:linear-gradient(90deg,#1452b8,#0d3b8c);'>
                  <a href='mailto:{$email}' style='display:inline-block;padding:14px 28px;font-size:14px;font-weight:700;color:#ffffff;text-decoration:none;letter-spacing:-.01em;'>
                    Rispondi via Email &rarr;
                  </a>
                </td>
              </tr>
            </table>
          </td>
        </tr>

        <!-- FOOTER -->
        <tr>
          <td style='background:#f4f6fa;padding:16px 32px;border-top:1px solid #e6ecf5;'>
            <p style='margin:0;font-size:11px;color:#94a3b8;'>BilliardSystem · Pistoia, Italia · <a href='mailto:" . BILIARD_CONTACT_EMAIL . "' style='color:#1452b8;text-decoration:none;'>" . BILIARD_CONTACT_EMAIL . "</a></p>
          </td>
        </tr>

      </table>
    </td></tr>
  </table>
</body>
</html>";

    $headers = ['Content-Type: text/html; charset=UTF-8'];
    if (!empty($email)) {
        $headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
    }

    $sent = wp_mail($to, $subject, $html_body, $headers);

    if ($sent) {
        wp_send_json_success(['message' => 'Richiesta inviata con successo! Ti risponderemo al più presto.']);
    } else {
        wp_send_json_error(['message' => 'Invio non riuscito dal server. Verifica la configurazione email (SMTP) di WordPress.'], 500);
    }
}
add_action('wp_ajax_biliard_send_quote', 'biliard_handle_quote_submission');
add_action('wp_ajax_nopriv_biliard_send_quote', 'biliard_handle_quote_submission');

/**
 * 4. Crea 3 nuovi articoli News & Aggiornamenti BilliardSystem (una tantum)
 */
add_action('init', function () {
    if (get_option('biliard_seeded_news_v1')) {
        return;
    }

    $articles = [
        [
            'post_title'   => 'Nuova App Ufficiale BilliardSystem: Prenotazioni e Tavoli Live',
            'post_excerpt' => 'Disponibile la nuova interfaccia per iOS e Android con stato dei tavoli in tempo reale, prenotazioni per fascia Pomeriggio/Sera e profilo giocatore.',
            'post_content' => "<p>È ufficialmente disponibile la nuova versione dell'App <strong>BilliardSystem</strong> per tutti i tesserati dei circoli e delle sale biliardo partner.</p><p>Tra le principali novità: la vista <strong>Tavoli in Tempo Reale</strong> per seguire punteggi e set live, il nuovo calendario di <strong>Prenotazione Tavoli</strong> diviso per turni Pomeriggio (14:00 - 19:30) e Sera (20:00 - 01:00) con stato immediato Libero, Prenotato o Occupato, e il cambio rapido tra più sale.</p>",
        ],
        [
            'post_title'   => 'Pannello Admin della Sala: Regia Web Sincronizzata in Tempo Reale',
            'post_excerpt' => 'Il nuovo gestionale web consente ai gestori di sbloccare o bloccare i tavoli, controllare le prenotazioni da App o da Sala e monitorare storico e ricariche.',
            'post_content' => "<p>Con il nuovo pannello <strong>Admin della Sala</strong>, gestire il proprio circolo diventa immediato da qualsiasi computer o tablet.</p><p>In un'unica schermata puoi visualizzare i tavoli sbloccati o parziali, vedere chi ha prenotato tramite App o direttamente in Sala, gestire gare, storico partite e ricariche dei tesserati in totale sincronia.</p>",
        ],
        [
            'post_title'   => 'Automazione Sale H24 con Badge RFID e Accensione Luci',
            'post_excerpt' => 'Trasforma il tuo circolo in una sala automatizzata: apertura tavoli, gestione luci e credito prepagato ricaricabile direttamente dall\'App.',
            'post_content' => "<p>Il modulo <strong>Automazione Sala RFID</strong> permette ai giocatori di accedere e avviare il proprio turno avvicinando semplicemente il Badge o la Carta Prepagata al lettore del tavolo.</p><p>Il sistema attiva automaticamente le luci del biliardo, registra i tempi di gioco, gestisce eventuali ordinazioni bar dal segnapunti e aggiorna lo storico ricariche in tempo reale.</p>",
        ],
    ];

    foreach ($articles as $idx => $art) {
        wp_insert_post([
            'post_title'   => $art['post_title'],
            'post_excerpt' => $art['post_excerpt'],
            'post_content' => $art['post_content'],
            'post_status'  => 'publish',
            'post_type'    => 'post',
            'post_date'    => gmdate('Y-m-d H:i:s', time() - ($idx * 86400)),
        ]);
    }

    update_option('biliard_seeded_news_v1', true);
});







