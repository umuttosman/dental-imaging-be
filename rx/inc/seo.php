<?php
/**
 * Başlık, açıklama, hreflang, Open Graph ve yapılandırılmış veri (schema.org).
 * Yoast/Rank Math gibi bir SEO eklentisi kurulursa bu çıktı ile çakışmaması için o eklentinin ana sayfa ayarlarını boş bırakın.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Metindeki {brand} ve {city} yer tutucularını doldurur. Şehir boşsa ilgili ek tamamen düşer.
 */
function rx_fill( $text ) {
	$city = rx_opt( 'city' );
	return strtr( $text, array(
		'{brand}'    => rx_brand(),
		'{city_sep}' => $city ? ' | ' . $city : '',
		'{city_in}'  => $city ? str_replace( '{city}', $city, rx_t( 'city_in' ) ) : '',
		'{city}'     => $city,
	) );
}

add_filter( 'pre_get_document_title', function ( $title ) {
	return rx_is_landing() ? rx_fill( rx_t( 'meta_title' ) ) : $title;
} );

add_action( 'wp_head', function () {
	if ( ! rx_is_landing() ) {
		return;
	}
	$url   = rx_url();
	$title = rx_fill( rx_t( 'meta_title' ) );
	$desc  = rx_fill( rx_t( 'meta_description' ) );
	$brand = rx_brand();

	echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	echo '<link rel="alternate" hreflang="nl-BE" href="' . esc_url( rx_url( 'nl' ) ) . '">' . "\n";
	echo '<link rel="alternate" hreflang="fr-BE" href="' . esc_url( rx_url( 'fr' ) ) . '">' . "\n";
	echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( rx_url( 'nl' ) ) . '">' . "\n";
	echo '<meta property="og:type" content="website">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( $brand ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:locale" content="' . esc_attr( rx_t( 'og_locale' ) ) . '">' . "\n";
	echo '<meta property="og:locale:alternate" content="' . esc_attr( 'fr' === rx_lang() ? 'nl_BE' : 'fr_BE' ) . '">' . "\n";
	echo '<meta name="theme-color" content="#0f2329">' . "\n";
	$og = get_template_directory_uri() . '/assets/img/og-' . rx_lang() . '.jpg';
	echo '<meta property="og:image" content="' . esc_url( $og ) . '">' . "\n";
	echo '<meta property="og:image:width" content="1200">' . "\n";
	echo '<meta property="og:image:height" content="630">' . "\n";
	echo '<meta property="og:image:alt" content="' . esc_attr( $brand ) . '">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";

	$schema = array(
		'@context'          => 'https://schema.org',
		'@type'             => 'MedicalClinic',
		'name'              => $brand,
		'url'               => rx_url( 'nl' ),
		'description'       => $desc,
		'inLanguage'        => array( 'nl-BE', 'fr-BE' ),
		'availableService'  => array(),
	);
	foreach ( rx_t( 'exams' ) as $exam ) {
		$schema['availableService'][] = array(
			'@type' => 'MedicalProcedure',
			'name'  => $exam[2],
		);
	}
	if ( rx_opt( 'phone' ) ) {
		$schema['telephone'] = rx_opt( 'phone' );
	}
	if ( rx_opt( 'email' ) ) {
		$schema['email'] = rx_opt( 'email' );
	}
	if ( rx_opt_l( 'address' ) ) {
		$schema['address'] = str_replace( "\n", ', ', rx_opt_l( 'address' ) );
	}
	$logo_id         = get_theme_mod( 'custom_logo' );
	$schema['logo']  = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : get_template_directory_uri() . '/assets/img/logo-512.png';
	$schema['image'] = get_template_directory_uri() . '/assets/img/og-nl.jpg';
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 2 );
