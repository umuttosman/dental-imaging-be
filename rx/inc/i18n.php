<?php
/**
 * Dil desteği: Felemenkçe ana adreste (/), Fransızca /fr/ adresinde.
 * Eklenti gerektirmez. Metinler inc/strings-nl.php ve inc/strings-fr.php içindedir.
 */

defined( 'ABSPATH' ) || exit;

function rx_register_rewrites() {
	add_rewrite_rule( '^fr/?$', 'index.php?rx_lang=fr', 'top' );
}
add_action( 'init', 'rx_register_rewrites' );

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'rx_lang';
	return $vars;
} );

// Tema etkinleştirildiğinde /fr/ kuralını kaydet.
add_action( 'after_switch_theme', function () {
	rx_register_rewrites();
	flush_rewrite_rules();
} );

// WordPress'in /fr/ isteğini ana sayfaya yönlendirmesini engelle.
add_filter( 'redirect_canonical', function ( $redirect ) {
	return '' !== (string) get_query_var( 'rx_lang' ) ? false : $redirect;
} );

/**
 * Geçerli dil: 'nl' veya 'fr'.
 */
function rx_lang() {
	return 'fr' === get_query_var( 'rx_lang' ) ? 'fr' : 'nl';
}

/**
 * Belirtilen dilin ana sayfa adresi (kalıcı bağlantılar kapalıysa ?rx_lang=fr).
 */
function rx_url( $lang = null ) {
	$lang = $lang ? $lang : rx_lang();
	if ( 'fr' !== $lang ) {
		return home_url( '/' );
	}
	return get_option( 'permalink_structure' ) ? home_url( '/fr/' ) : add_query_arg( 'rx_lang', 'fr', home_url( '/' ) );
}

/**
 * Dil dizisini yükler.
 */
function rx_strings( $lang = null ) {
	static $cache = array();
	$lang = $lang ? $lang : rx_lang();
	if ( ! isset( $cache[ $lang ] ) ) {
		$cache[ $lang ] = require __DIR__ . '/strings-' . $lang . '.php';
	}
	return $cache[ $lang ];
}

/**
 * Metin döndürür (dizi değerler için de kullanılır).
 */
function rx_t( $key ) {
	$s = rx_strings();
	return isset( $s[ $key ] ) ? $s[ $key ] : '';
}

/**
 * Kaçışlı metin yazdırır.
 */
function rx_e( $key ) {
	echo esc_html( rx_t( $key ) );
}

add_filter( 'language_attributes', function ( $output ) {
	if ( is_admin() ) {
		return $output;
	}
	return 'lang="' . ( 'fr' === rx_lang() ? 'fr-BE' : 'nl-BE' ) . '"';
} );
