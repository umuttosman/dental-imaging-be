<?php
/**
 * Görünüm > Özelleştir > "Merkez: İletişim ve Yasal Bilgiler".
 * Marka adı, iletişim ve yasal bilgiler buradan girilir; boş bırakılan alan sitede gösterilmez.
 */

defined( 'ABSPATH' ) || exit;

function rx_fields() {
	return array(
		'brand_name'   => array( 'Marka adı (logo ve başlıklarda)', 'Radix', 'text' ),
		'brand_sub'    => array( 'Logo alt satırı', 'Dental Imaging', 'text' ),
		'city'         => array( 'Şehir (başlıkta ve meta açıklamada kullanılır, ör. Brussel / Bruxelles)', '', 'text' ),
		'phone'        => array( 'Telefon (görünen, ör. +32 2 123 45 67)', '', 'text' ),
		'whatsapp'     => array( 'WhatsApp numarası (yalnız rakam, ülke koduyla: 32xxxxxxxxx). Boşsa WhatsApp düğmesi gösterilmez.', '', 'text' ),
		'email'        => array( 'E-posta (sitede görünen)', '', 'email' ),
		'notify_email' => array( 'Form bildirimlerinin gideceği e-posta (boşsa yönetici e-postası)', '', 'email' ),
		'address_nl'   => array( 'Adres (Felemenkçe)', '', 'textarea' ),
		'address_fr'   => array( 'Adres (Fransızca)', '', 'textarea' ),
		'hours_nl'     => array( 'Çalışma saatleri (Felemenkçe, ör. ma–vr 9:00–18:00)', '', 'text' ),
		'hours_fr'     => array( 'Çalışma saatleri (Fransızca, ör. lun–ven 9h00–18h00)', '', 'text' ),
		'map_url'      => array( 'Google Haritalar yerleştirme (embed) adresi', '', 'url' ),
		'company'      => array( 'Şirket unvanı (GDPR veri sorumlusu)', '', 'text' ),
		'kbo'          => array( 'Şirket numarası (KBO/BCE ondernemingsnummer, ör. BE 0123.456.789)', '', 'text' ),
		'manager'      => array( 'Sorumlu diş hekimi / hekim (ad soyad, RIZIV/INAMI no)', '', 'text' ),
		'fanc'         => array( 'FANC/AFCN izin numarası (röntgen cihazı)', '', 'text' ),
	);
}

/**
 * Ayar değeri.
 */
function rx_opt( $key ) {
	$fields  = rx_fields();
	$default = isset( $fields[ $key ] ) ? $fields[ $key ][1] : '';
	return trim( (string) get_theme_mod( 'rx_' . $key, $default ) );
}

/**
 * Dile göre ayar değeri (address, hours).
 */
function rx_opt_l( $key ) {
	$val = rx_opt( $key . '_' . rx_lang() );
	return '' !== $val ? $val : rx_opt( $key . '_nl' );
}

/**
 * Marka adı ("Radix Dental Imaging").
 */
function rx_brand() {
	return trim( rx_opt( 'brand_name' ) . ' ' . rx_opt( 'brand_sub' ) );
}

function rx_whatsapp_url() {
	$num = preg_replace( '/\D+/', '', rx_opt( 'whatsapp' ) );
	if ( ! $num ) {
		return '';
	}
	return 'https://wa.me/' . $num . '?text=' . rawurlencode( rx_t( 'wa_text' ) );
}

function rx_tel_url() {
	$num = preg_replace( '/[^\d+]+/', '', rx_opt( 'phone' ) );
	return $num ? 'tel:' . $num : '';
}

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'rx', array(
		'title'       => 'Merkez: İletişim ve Yasal Bilgiler',
		'priority'    => 30,
		'description' => 'Boş bırakılan alanlar sitede gösterilmez. Şirket unvanı, KBO/BCE numarası, adres ve e-posta Belçika e-ticaret kuralları gereği sitede bulunmalıdır.',
	) );

	$sanitize = array(
		'text'     => 'sanitize_text_field',
		'textarea' => 'sanitize_textarea_field',
		'email'    => 'sanitize_email',
		'url'      => 'esc_url_raw',
	);

	foreach ( rx_fields() as $key => $f ) {
		list( $label, $default, $type ) = $f;
		$wp_customize->add_setting( 'rx_' . $key, array(
			'default'           => $default,
			'sanitize_callback' => $sanitize[ $type ],
		) );
		$wp_customize->add_control( 'rx_' . $key, array(
			'label'   => $label,
			'section' => 'rx',
			'type'    => $type,
		) );
	}
} );
