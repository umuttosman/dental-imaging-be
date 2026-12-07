<?php
/**
 * Randevu talep formu. Her talep yönetim panelinde "Talepler" altında saklanır ve e-posta ile bildirilir
 * (e-posta gitmese bile talep kaybolmaz). Spam koruması: gizli alan, minimum doldurma süresi, IP başına saatlik sınır.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'rx_request', array(
		'labels'          => array(
			'name'          => 'Randevu talepleri',
			'singular_name' => 'Talep',
			'all_items'     => 'Tüm talepler',
			'edit_item'     => 'Talebi görüntüle',
			'search_items'  => 'Talep ara',
			'not_found'     => 'Henüz talep yok.',
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_position'   => 25,
		'menu_icon'       => 'dashicons-email-alt',
		'supports'        => array( 'title', 'editor' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
} );

add_action( 'admin_post_nopriv_rx_contact', 'rx_handle_contact' );
add_action( 'admin_post_rx_contact', 'rx_handle_contact' );

function rx_handle_contact() {
	$lang = ( isset( $_POST['lang'] ) && 'fr' === $_POST['lang'] ) ? 'fr' : 'nl';
	$back = rx_url( $lang );

	$done = function ( $code ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'form', $code, $back ) . '#contact' );
		exit;
	};

	$p = wp_unslash( $_POST );

	// Gizli alan dolu veya form 3 saniyeden kısa sürede gönderildiyse bot kabul et; sessizce "başarılı" dön.
	$ts = isset( $p['ts'] ) ? (int) $p['ts'] : 0;
	if ( ! empty( $p['website'] ) || ( $ts && time() - $ts < 3 ) ) {
		$done( 'ok' );
	}

	$name      = sanitize_text_field( isset( $p['name'] ) ? $p['name'] : '' );
	$email     = sanitize_email( isset( $p['email'] ) ? $p['email'] : '' );
	$phone     = sanitize_text_field( isset( $p['phone'] ) ? $p['phone'] : '' );
	// Ülke kodu seçildiyse numara uluslararası biçime çevrilir (+32 470 …). Zaten + veya 00 ile yazılmışsa olduğu gibi kalır.
	$cc    = isset( $p['phone_cc'] ) ? strtolower( sanitize_key( $p['phone_cc'] ) ) : '';
	$codes = rx_dial_codes();
	if ( $phone && isset( $codes[ $cc ] ) && ! preg_match( '/^(\+|00)/', $phone ) ) {
		$national = 'it' === $cc ? $phone : preg_replace( '/^0/', '', $phone ); // İtalya'da baştaki 0 numaranın parçasıdır.
		$phone    = '+' . $codes[ $cc ] . ' ' . $national;
	}

	$exam      = sanitize_text_field( isset( $p['exam'] ) ? $p['exam'] : '' );
	$referral  = sanitize_text_field( isset( $p['referral'] ) ? $p['referral'] : '' );
	$dentist   = sanitize_text_field( isset( $p['dentist'] ) ? $p['dentist'] : '' );
	$when      = sanitize_text_field( isset( $p['when'] ) ? $p['when'] : '' );
	$message   = sanitize_textarea_field( isset( $p['message'] ) ? $p['message'] : '' );
	$consent   = ! empty( $p['consent'] );

	if ( ! $name || ( ! is_email( $email ) && strlen( preg_replace( '/\D+/', '', $phone ) ) < 7 ) || ! $consent ) {
		$done( 'missing' );
	}

	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'rx_rl_' . md5( $ip );
	$hit = (int) get_transient( $key );
	if ( $hit >= 5 ) {
		$done( 'limit' );
	}
	set_transient( $key, $hit + 1, HOUR_IN_SECONDS );

	// Kayıt ve e-posta Belçika'daki ekip için Felemenkçe/Fransızca etiketlidir.
	$rows = array(
		'Naam / Nom'                => $name,
		'E-mail'                    => $email,
		'Telefoon / Téléphone'      => $phone,
		'Onderzoek / Examen'        => $exam,
		'Voorschrift / Prescription' => $referral,
		'Verwijzer / Prescripteur'  => $dentist,
		'Voorkeur / Préférence'     => $when,
		'Taal / Langue'             => strtoupper( $lang ),
		'Toestemming / Consentement' => current_time( 'd.m.Y H:i' ),
		'Opmerking / Remarque'      => $message,
	);
	$body = '';
	foreach ( $rows as $label => $val ) {
		$body .= $label . ': ' . ( '' !== $val ? $val : '-' ) . "\n";
	}

	$post_id = wp_insert_post( array(
		'post_type'    => 'rx_request',
		'post_status'  => 'publish',
		'post_title'   => $name . ( $exam ? ' – ' . $exam : '' ),
		'post_content' => $body,
	) );

	$to      = rx_opt( 'notify_email' );
	$to      = is_email( $to ) ? $to : get_option( 'admin_email' );
	$headers = is_email( $email ) ? array( 'Reply-To: ' . $name . ' <' . $email . '>' ) : array();
	$mailed  = wp_mail( $to, 'Nieuwe afspraakaanvraag / Nouvelle demande de rendez-vous: ' . $name, $body, $headers );

	$done( ( $post_id && ! is_wp_error( $post_id ) ) || $mailed ? 'ok' : 'error' );
}

// Talep listesinde içerik sütunu.
add_filter( 'manage_rx_request_posts_columns', function ( $cols ) {
	return array(
		'cb'           => $cols['cb'],
		'title'        => 'Ad / Tetkik',
		'rx_detail' => 'Talep',
		'date'         => $cols['date'],
	);
} );

add_action( 'manage_rx_request_posts_custom_column', function ( $col, $post_id ) {
	if ( 'rx_detail' === $col ) {
		echo nl2br( esc_html( wp_trim_words( get_post_field( 'post_content', $post_id ), 40 ) ) );
	}
}, 10, 2 );

// Gizlilik beyanındaki saklama süresi: 12 aydan eski talepler günlük görevle kalıcı olarak silinir.
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'rx_purge_requests' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'rx_purge_requests' );
	}
} );

add_action( 'rx_purge_requests', function () {
	$old = get_posts( array(
		'post_type'      => 'rx_request',
		'post_status'    => 'any',
		'posts_per_page' => 200,
		'fields'         => 'ids',
		'date_query'     => array( array( 'before' => '12 months ago' ) ),
	) );
	foreach ( $old as $id ) {
		wp_delete_post( $id, true );
	}
} );

add_action( 'switch_theme', function () {
	wp_clear_scheduled_hook( 'rx_purge_requests' );
} );
