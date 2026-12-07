<?php
defined( 'ABSPATH' ) || exit;

$wa      = rx_whatsapp_url();
$company = rx_opt( 'company' );
$legal   = array(
	'footer_company' => $company,
	'footer_kbo'     => rx_opt( 'kbo' ),
	'footer_manager' => rx_opt( 'manager' ),
	'footer_fanc'    => rx_opt( 'fanc' ),
);
$replace = array(
	'{company}' => $company ? $company : rx_brand(),
	'{kbo}'     => rx_opt( 'kbo' ) ? rx_opt( 'kbo' ) : '-',
	'{email}'   => rx_opt( 'email' ) ? rx_opt( 'email' ) : get_option( 'admin_email' ),
	'{address}' => rx_opt_l( 'address' ) ? str_replace( "\n", ', ', rx_opt_l( 'address' ) ) : '-',
);
?>
<footer class="site-footer">
	<div class="wrap footer-grid">
		<div>
			<p><?php echo rx_logo( 'logo-footer' ); // phpcs:ignore ?></p>
			<p class="footer-disclaimer"><?php rx_e( 'footer_disclaimer' ); ?></p>
		</div>
		<dl class="footer-legal">
			<?php foreach ( $legal as $label => $val ) : ?>
				<?php if ( $val ) : ?>
					<div><dt><?php rx_e( $label ); ?></dt><dd><?php echo esc_html( $val ); ?></dd></div>
				<?php endif; ?>
			<?php endforeach; ?>
		</dl>
	</div>
	<div class="wrap footer-bottom">
		<span>&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . ( $company ? $company : rx_brand() ) ); ?>. <?php rx_e( 'footer_rights' ); ?></span>
		<span class="footer-links">
			<button type="button" class="link" data-open="privacy"><?php rx_e( 'footer_privacy' ); ?></button>
		</span>
	</div>
</footer>

<dialog class="modal" id="privacy" aria-labelledby="privacy-title">
	<div class="modal-inner">
		<button type="button" class="modal-close" data-close aria-label="<?php rx_e( 'close' ); ?>"><?php echo rx_icon( 'close' ); // phpcs:ignore ?></button>
		<h2 id="privacy-title"><?php rx_e( 'privacy_title' ); ?></h2>
		<?php foreach ( rx_t( 'privacy_body' ) as $p ) : ?>
			<p><?php echo esc_html( strtr( $p, $replace ) ); ?></p>
		<?php endforeach; ?>
	</div>
</dialog>

<?php if ( $wa ) : ?>
	<a class="wa-float" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
		<svg viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16 3a13 13 0 0 0-11.2 19.6L3 29l6.6-1.7A13 13 0 1 0 16 3zm0 23.8c-2 0-4-.5-5.7-1.6l-.4-.2-3.9 1 1-3.8-.3-.4A10.8 10.8 0 1 1 16 26.8zm5.9-8.1c-.3-.2-1.9-1-2.2-1-.3-.2-.5-.2-.7.1l-1 1.3c-.2.2-.4.2-.7.1-.3-.2-1.4-.5-2.6-1.6-1-.9-1.6-1.9-1.8-2.2-.2-.3 0-.5.1-.7l.5-.6.3-.5c.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.1 1.1-1.1 2.7s1.2 3.1 1.3 3.3c.2.2 2.3 3.5 5.5 4.9 2.7 1.1 3.3.9 3.9.8.6 0 1.9-.8 2.2-1.5.3-.7.3-1.4.2-1.5-.1-.2-.3-.3-.6-.4z"/></svg>
	</a>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
