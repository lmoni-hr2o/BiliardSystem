<?php
/**
 * BilliardSystem SEO & GEO (Generative Engine Optimization) Module
 *
 * Outputs meta tags, Open Graph, Twitter Cards, Schema.org JSON-LD (@graph),
 * llms.txt endpoint, and robots.txt sitemap directives.
 *
 * @package LuxuryDTCChild
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 1. Head Meta Tags, Open Graph, Twitter Cards & Preconnect
 */
add_action('wp_head', function () {
    $site_name   = get_bloginfo('name') ?: 'BilliardSystem';
    $home_url    = home_url('/');
    $current_url = is_front_page() ? $home_url : get_permalink();
    $logo_url    = home_url('/wp-content/uploads/billiardsystem/logo%20billiardsystem.png');
    $og_image    = home_url('/wp-content/uploads/billiardsystem/official/app-tavoli-live.png');

    if (is_front_page()) {
        $title       = 'BilliardSystem | Gestionale Sala Biliardi, Segnapunti, App Prenotazioni & RFID';
        $description = 'BilliardSystem è la piattaforma completa per sale biliardi e circoli: segnapunti tablet e Android TV, app prenotazione tavoli live, pannello Admin sala, gestione bar, ricariche e automazione luci con badge RFID.';
    } elseif (is_singular()) {
        $title       = get_the_title() . ' | ' . $site_name;
        $excerpt     = wp_strip_all_tags(get_the_excerpt());
        $description = !empty($excerpt) ? wp_trim_words($excerpt, 28) : 'Scopri BilliardSystem: software gestionale, app prenotazioni e automazione per sale biliardo.';
    } else {
        $title       = wp_get_document_title();
        $description = get_bloginfo('description') ?: 'Ecosistema gestionale per sale biliardi, segnapunti, app prenotazioni e automazione RFID.';
    }
    ?>
    <!-- SEO & GEO Meta Tags -->
    <meta name="description" content="<?php echo esc_attr($description); ?>">
    <meta name="keywords" content="gestionale sala biliardi, segnapunti biliardo, app prenotazione biliardo, software circoli biliardo, automazione sala biliardi RFID, tabellone segnapunti android tv, BilliardSystem">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="BilliardSystem">
    <link rel="canonical" href="<?php echo esc_url($current_url); ?>">
    <link rel="alternate" hreflang="it-IT" href="<?php echo esc_url($current_url); ?>">
    <link rel="alternate" type="text/plain" title="LLMs Info" href="<?php echo esc_url(home_url('/llms.txt')); ?>">

    <!-- Performance Preconnect -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Open Graph -->
    <meta property="og:locale" content="it_IT">
    <meta property="og:type" content="<?php echo is_front_page() ? 'website' : 'article'; ?>">
    <meta property="og:title" content="<?php echo esc_attr($title); ?>">
    <meta property="og:description" content="<?php echo esc_attr($description); ?>">
    <meta property="og:url" content="<?php echo esc_url($current_url); ?>">
    <meta property="og:site_name" content="<?php echo esc_attr($site_name); ?>">
    <meta property="og:image" content="<?php echo esc_url($og_image); ?>">
    <meta property="og:image:alt" content="BilliardSystem App - Tavoli in Tempo Reale">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo esc_attr($title); ?>">
    <meta name="twitter:description" content="<?php echo esc_attr($description); ?>">
    <meta name="twitter:image" content="<?php echo esc_url($og_image); ?>">
    <?php
}, 2);

/**
 * 2. Override Document Title on Front Page for Optimal SEO
 */
add_filter('pre_get_document_title', function ($title) {
    if (is_front_page()) {
        return 'BilliardSystem | Gestionale Sala Biliardi, Segnapunti, App Prenotazioni & RFID';
    }
    return $title;
}, 20);

/**
 * 3. Schema.org JSON-LD (@graph) for SEO & GEO (AI Search Engines)
 */
add_action('wp_head', function () {
    $home_url = home_url('/');
    $logo_url = home_url('/wp-content/uploads/billiardsystem/logo%20billiardsystem.png');
    $app_img  = home_url('/wp-content/uploads/billiardsystem/official/app-tavoli-live.png');

    $graph = [
        [
            '@type'       => 'Organization',
            '@id'         => $home_url . '#organization',
            'name'        => 'BilliardSystem',
            'url'         => $home_url,
            'logo'        => [
                '@type' => 'ImageObject',
                'url'   => $logo_url,
            ],
            'description' => 'Piattaforma italiana completa per la gestione di sale biliardo e circoli sportivi: segnapunti tablet/TV, app prenotazioni, pannello Admin sala, gestione bar e automazione luci RFID.',
            'address'     => [
                '@type'           => 'PostalAddress',
                'addressLocality' => 'Pistoia',
                'addressRegion'   => 'PT',
                'addressCountry'  => 'IT',
            ],
            'areaServed'  => [
                '@type' => 'Country',
                'name'  => 'Italy',
            ],
            'contactPoint' => [
                '@type'             => 'ContactPoint',
                'contactType'       => 'sales',
                'email'             => BILIARD_CONTACT_EMAIL,
                'telephone'         => defined('BILIARD_CONTACT_PHONE') ? BILIARD_CONTACT_PHONE : '+39 379 362 4186',
                'availableLanguage' => ['Italian'],
            ],
        ],
        [
            '@type'      => 'WebSite',
            '@id'        => $home_url . '#website',
            'url'        => $home_url,
            'name'       => 'BilliardSystem',
            'inLanguage' => 'it-IT',
            'publisher'  => ['@id' => $home_url . '#organization'],
        ],
        [
            '@type'               => 'SoftwareApplication',
            '@id'                 => $home_url . '#software',
            'name'                => 'BilliardSystem',
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem'     => 'iOS, Android, Android TV, Web',
            'inLanguage'          => 'it-IT',
            'image'               => $app_img,
            'publisher'           => ['@id' => $home_url . '#organization'],
            'description'         => 'Software gestionale e app mobile per sale biliardi: tavoli in tempo reale, prenotazioni per fascia oraria, pannello web Admin Sala, ricariche badge RFID, ordinazioni bar e tabelloni gare.',
            'featureList'         => [
                'Tavoli in Tempo Reale su App e Android TV',
                'Prenotazione tavoli online per fascia Pomeriggio e Sera',
                'Pannello Web Admin della Sala per sblocco/blocco tavoli',
                'Automazione luci e apertura tavoli con Badge RFID H24',
                'Gestione Bar, comande dal segnapunti e storico ricariche',
                'Gestione tornei, tabelloni gare e dirette streaming',
            ],
        ],
    ];

    if (is_front_page()) {
        $graph[] = [
            '@type'      => 'FAQPage',
            '@id'        => $home_url . '#faq',
            'mainEntity' => [
                [
                    '@type'          => 'Question',
                    'name'           => 'Cos\'è BilliardSystem e a chi è rivolto?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => 'BilliardSystem è un ecosistema hardware e software progettato per sale biliardi, circoli sportivi e ASD. Unisce segnapunti su tablet e Android TV, app mobile per i giocatori, pannello web Admin per i gestori, ordinazioni bar e automazione luci tramite badge RFID.',
                    ],
                ],
                [
                    '@type'          => 'Question',
                    'name'           => 'Come funziona la prenotazione dei tavoli dall\'App BilliardSystem?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => 'I tesserati selezionano il proprio circolo, scelgono il giorno dal calendario e visualizzano in tempo reale lo stato di ogni tavolo (Libero, Prenotato, Occupato o Non prenotabile) per le fasce Pomeriggio e Sera, confermando la prenotazione in un clic.',
                    ],
                ],
                [
                    '@type'          => 'Question',
                    'name'           => 'Cosa permette di gestire il pannello Admin della Sala?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => 'Dal pannello web Admin il gestore può sbloccare o bloccare i singoli tavoli, vedere chi ha prenotato da App o da Sala, consultare lo storico partite e ricariche, gestire gare e monitorare incassi e utilizzo.',
                    ],
                ],
                [
                    '@type'          => 'Question',
                    'name'           => 'Il sistema supporta sale non presidiate H24 con Badge RFID?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => 'Sì. Grazie al modulo di automazione RFID, il giocatore avvicina il proprio badge o carta prepagata ricaricabile via App per sbloccare il tavolo e accendere automaticamente le luci del biliardo.',
                    ],
                ],
                [
                    '@type'          => 'Question',
                    'name'           => 'È possibile vedere i punteggi in tempo reale su TV e smartphone?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => 'Sì. La funzione Tavoli in Tempo Reale mostra i punteggi live di ogni biliardo sia nell\'app mobile dei tesserati sia su una Android TV panoramica installata in sala.',
                    ],
                ],
            ],
        ];
    }

    $schema = [
        '@context' => 'https://schema.org',
        '@graph'   => $graph,
    ];
    ?>
    <script type="application/ld+json"><?php echo wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
    <?php
}, 5);

/**
 * 4. Virtual /llms.txt Endpoint for Generative Engine Optimization (GEO)
 */
add_action('template_redirect', function () {
    $request_path = isset($_SERVER['REQUEST_URI']) ? wp_parse_url(sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'])), PHP_URL_PATH) : '';
    if (rtrim((string) $request_path, '/') !== '/llms.txt') {
        return;
    }

    status_header(200);
    header('Content-Type: text/plain; charset=UTF-8');

    $home_url = home_url('/');
    echo "# BilliardSystem\n\n";
    echo "> Piattaforma completa (App Mobile, Segnapunti Tablet/TV, Pannello Web Admin e Automazione RFID) per la gestione intelligente di sale biliardo e circoli sportivi in Italia.\n\n";
    echo "## Moduli Principali\n";
    echo "- **App Mobile Giocatori (iOS & Android)**: Tavoli in tempo reale, prenotazioni per fascia oraria (Pomeriggio / Sera), selezione multi-sala, profilo con categoria biliardo e storico ricariche.\n";
    echo "- **Admin della Sala (Web Dashboard)**: Sblocco/blocco tavoli per turno, vista unificata prenotazioni da App e da Sala, storico partite, ricariche, gare e tabelle.\n";
    echo "- **Segnapunti & Android TV**: Interfaccia tablet per i tavoli, modalità allenamento e visualizzazione panoramica dei punteggi live in sala.\n";
    echo "- **Automazione Sala & RFID**: Accensione automatica luci e sblocco tavoli tramite Badge RFID ricaricabile, ideale anche per sale H24 non presidiate.\n";
    echo "- **Gestione Bar & Gare**: Ordinazioni bar direttamente dal segnapunti e tabelloni gare con dirette streaming integrate.\n\n";
    echo "## Link Utili\n";
    echo "- Sito Ufficiale: {$home_url}\n";
    echo "- Richiedi Preventivo: {$home_url}#configuratore\n";
    exit;
});

/**
 * 5. Enhance robots.txt with Sitemap & clean directives
 */
add_filter('robots_txt', function ($output) {
    $sitemap_url = home_url('/wp-sitemap.xml');
    if (strpos($output, 'Sitemap:') === false) {
        $output .= "\nSitemap: " . esc_url($sitemap_url) . "\n";
    }
    return $output;
}, 20);

