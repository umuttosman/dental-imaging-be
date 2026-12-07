<?php
/**
 * Belçika diş görüntüleme merkezi (panoramik röntgen ve CBCT) tema fonksiyonları.
 */

defined( 'ABSPATH' ) || exit;

define( 'RX_VER', '1.1.0' );

require_once __DIR__ . '/inc/i18n.php';
require_once __DIR__ . '/inc/customizer.php';
require_once __DIR__ . '/inc/form.php';
require_once __DIR__ . '/inc/seo.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'rx', $uri . '/assets/css/main.css', array(), RX_VER );
	wp_enqueue_script( 'rx', $uri . '/assets/js/main.js', array(), RX_VER, array( 'strategy' => 'defer', 'in_footer' => true ) );

	// Telefon alanının ülke kodu seçicisi için veri (ülke adları tarayıcıda Intl.DisplayNames ile yerelleştirilir).
	if ( rx_is_landing() ) {
		wp_add_inline_script( 'rx', 'var rxTel=' . wp_json_encode( array(
			'lang'      => rx_lang(),
			'codes'     => rx_dial_codes(),
			'preferred' => array( 'be', 'nl', 'fr', 'lu', 'de', 'gb' ),
			'empty'     => rx_t( 'f_cc_empty' ),
		) ) . ';', 'before' );
	}

	// Tek sayfa: blok kütüphanesi stilleri gereksiz.
	if ( rx_is_landing() ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	}
}, 20 );

// Emoji betiklerini kaldır (gereksiz istek).
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

add_action( 'wp_head', function () {
	$base = get_template_directory_uri() . '/assets/fonts/';
	foreach ( array( 'atkinson-next-latin' ) as $f ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( $base . $f . '.woff2' ) );
	}
}, 1 );

/**
 * Ülke telefon kodları: ISO kodu => alan kodu.
 */
function rx_dial_codes() {
	static $codes = null;
	if ( null === $codes ) {
		$codes = require __DIR__ . '/inc/dial-codes.php';
	}
	return $codes;
}

/**
 * Ana sayfa (NL veya FR) görüntüleniyor mu?
 */
function rx_is_landing() {
	return is_front_page() || '' !== (string) get_query_var( 'rx_lang' );
}

/**
 * /fr/ isteğinde, okuma ayarlarından bağımsız olarak tek sayfa şablonunu kullan.
 */
add_filter( 'template_include', function ( $template ) {
	if ( '' !== (string) get_query_var( 'rx_lang' ) ) {
		return get_template_directory() . '/front-page.php';
	}
	return $template;
} );

/**
 * Tema fotoğrafı (assets/img/<ad>.jpg). Dosya yoksa boş döner; ilgili alan fotoğrafsız görünür.
 */
function rx_img( $name, $class = '', $eager = false ) {
	$rel  = 'assets/img/' . $name . '.jpg';
	$size = file_exists( get_template_directory() . '/' . $rel ) ? getimagesize( get_template_directory() . '/' . $rel ) : false;
	if ( ! $size ) {
		return '';
	}
	$alts = rx_t( 'img' );
	return sprintf(
		'<img class="%s" src="%s" alt="%s" width="%d" height="%d" %s decoding="async">',
		esc_attr( $class ),
		esc_url( get_template_directory_uri() . '/' . $rel . '?v=' . RX_VER ),
		esc_attr( isset( $alts[ $name ] ) ? $alts[ $name ] : '' ),
		$size[0],
		$size[1],
		$eager ? 'fetchpriority="high"' : 'loading="lazy"'
	);
}

/**
 * Logo: üstten görünen diş arkı (kesikli = dişler) ve panoramik çekimin odak katmanı (iç yay). Renk currentColor.
 * Yazı kısmı Özelleştir'deki marka adı ve alt satırdan gelir.
 */
function rx_logo_mark() {
	return '<svg class="logo-mark" viewBox="0 0 48 48" aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round"><path d="M6.5 41C6.5 11 41.5 11 41.5 41" stroke-width="7" stroke-dasharray="3.3 1.85" stroke-linecap="butt"/><path d="M16 42c0-13 16-13 16 0" stroke-width="2.8"/></svg>';
}

function rx_logo( $class = '' ) {
	return '<span class="logo ' . esc_attr( $class ) . '">' . rx_logo_mark() . '<span class="logo-text"><b>' . esc_html( rx_opt( 'brand_name' ) ) . '</b><small>' . esc_html( rx_opt( 'brand_sub' ) ) . '</small></span></span>';
}

// Site simgesi: yönetim panelinde "Site simgesi" seçilmediyse temanın simgeleri kullanılır.
add_action( 'wp_head', function () {
	if ( has_site_icon() ) {
		return;
	}
	$base = get_template_directory_uri() . '/assets/img/';
	echo '<link rel="icon" href="' . esc_url( $base . 'favicon.svg' ) . '" type="image/svg+xml">' . "\n";
	echo '<link rel="icon" href="' . esc_url( $base . 'favicon-48.png' ) . '" sizes="48x48" type="image/png">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $base . 'apple-touch-icon.png' ) . '">' . "\n";
}, 3 );

/**
 * Satır içi SVG ikon.
 */
function rx_icon( $name ) {
	$paths = array(
		'pano'     => '<path d="M3 15c0-5 4-8 9-8s9 3 9 8"/><path d="M6 15.5v2M9 14.5v2.5M12 14v3M15 14.5v2.5M18 15.5v2"/>',
		'cube'     => '<path d="M12 3 4 7.5v9L12 21l8-4.5v-9z"/><path d="M4 7.5 12 12l8-4.5M12 12v9"/>',
		'send'     => '<path d="M21 3 10 14"/><path d="m21 3-7 18-4-7-7-4z"/>',
		'id'       => '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M6 16c.6-1.4 1.7-2 3-2s2.4.6 3 2M14.5 10h3.5M14.5 13.5h3.5"/>',
		'doc'      => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h4"/>',
		'chat'     => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>',
		'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
		'phone'    => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
		'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'pin'      => '<path d="M12 21s-7-6.1-7-11a7 7 0 0 1 14 0c0 4.9-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'globe'    => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
		'shield'   => '<path d="M12 3 4 6v6c0 4.4 3.4 8.3 8 9 4.6-.7 8-4.6 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
		'check'    => '<path d="m5 12 4 4L19 6"/>',
		'chevron'  => '<path d="m6 9 6 6 6-6"/>',
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'plus'     => '<path d="M12 5v14M5 12h14"/>',
		'menu'     => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'    => '<path d="M6 6l12 12M18 6 6 18"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}
