<?php
/**
 * Il file base di configurazione di WordPress.
 *
 * Questo file viene utilizzato, durante l’installazione, dallo script
 * di creazione di wp-config.php. Non è necessario utilizzarlo solo via web
 * puoi copiare questo file in «wp-config.php» e riempire i valori corretti.
 *
 * Questo file definisce le seguenti configurazioni:
 *
 * * Impostazioni MySQL
 * * Chiavi Segrete
 * * Prefisso Tabella
 * * ABSPATH
 *
 * * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Impostazioni MySQL - È possibile ottenere queste informazioni dal proprio fornitore di hosting ** //
/** Il nome del database di WordPress */
define( 'DB_NAME', 'hroqzxoxmod1' );

/** Nome utente del database MySQL */
define( 'DB_USER', 'hroqzxoxmod1' );

/** Password del database MySQL */
define( 'DB_PASSWORD', 'UvNFY8Ubuyzy' );

/** Hostname MySQL  */
define( 'DB_HOST', 'hroqzxoxmod1.mysql.db' );

/** Charset del Database da utilizzare nella creazione delle tabelle. */
define( 'DB_CHARSET', 'utf8mb4' );

/** Il tipo di Collazione del Database. Da non modificare se non si ha idea di cosa sia. */
define('DB_COLLATE', '');

/**#@+
 * Chiavi Univoche di Autenticazione e di Salatura.
 *
 * Modificarle con frasi univoche differenti!
 * È possibile generare tali chiavi utilizzando {@link https://api.wordpress.org/secret-key/1.1/salt/ servizio di chiavi-segrete di WordPress.org}
 * È possibile cambiare queste chiavi in qualsiasi momento, per invalidare tuttii cookie esistenti. Ciò forzerà tutti gli utenti ad effettuare nuovamente il login.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'PD}SNAwExHw)$XjM~</3~&XN&k3IkW6[.$(Wp9uqL4,OmG^4^afdDAlr9Z#u~f5F' );
define( 'SECURE_AUTH_KEY',  '6@(FGqc^2&GFQB%sAA=)))Ju];27^,^B~k?D-nBqFWDn;BC>h{e2td|!MJT+HRN5' );
define( 'LOGGED_IN_KEY',    'F*s^CxLBG :&7EE_DaYh;}ZbfJ3hG)A@@|X!DN7#cRCJ$U;pmHiimx}q$Hq`GGUU' );
define( 'NONCE_KEY',        '67Ye,I, dxk#0pTJnbvE*);h F3XxTPxpI]] i4tJD/~DHg2Uyl>fnV*1g-?R(H6' );
define( 'AUTH_SALT',        'Y;Ii*FjcHt(W!54;ikoargs^&RA)CIj44zD`ZTtet8gcC5qq|P<){w)<yw5Bb@&q' );
define( 'SECURE_AUTH_SALT', 'I(6RG uUMT=?yjqS:[?^|CawR]=So5mG~ZJ]%^an@:SH: %XSa3<4cE@-w{ISz9%' );
define( 'LOGGED_IN_SALT',   'YrL:&_ur4ToT_e8gb]!n*`@=sVB5Ki%K)ntxYVo5,_zs@NoR[Q2A/4J.ZxDdKLM<' );
define( 'NONCE_SALT',       'l56}p5r2ywD[ud_W`:Az2<YtN`t+]9]B;ukTV]fYXzl%[F2r={a]<xF|IkC4 fb(' );

/**#@-*/

/**
 * Prefisso Tabella del Database WordPress.
 *
 * È possibile avere installazioni multiple su di un unico database
 * fornendo a ciascuna installazione un prefisso univoco.
 * Solo numeri, lettere e sottolineatura!
 */
$table_prefix = 'wp_biliardsys';

/**
 * Per gli sviluppatori: modalità di debug di WordPress.
 *
 * Modificare questa voce a TRUE per abilitare la visualizzazione degli avvisi durante lo sviluppo
 * È fortemente raccomandato agli svilupaptori di temi e plugin di utilizare
 * WP_DEBUG all’interno dei loro ambienti di sviluppo.
 *
 * Per informazioni sulle altre costanti che possono essere utilizzate per il debug,
 * leggi la documentazione
 *
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
define('WP_DEBUG', false);

/* Finito, interrompere le modifiche! Buon blogging. */

/** Path assoluto alla directory di WordPress. */
define( 'DUPLICATOR_AUTH_KEY', 'T~=ToXY46$RbExhb4%mEuc;d^`P;,/F1bKYVNjia`S~1r4^Q9vo%Z-^,x:PgaO}5' );
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Imposta le variabili di WordPress ed include i file. */
require_once(ABSPATH . 'wp-settings.php');
