<?php
/**
 * Tek sayfa (NL: /, FR: /fr/).
 */

defined( 'ABSPATH' ) || exit;

get_header();

$lang    = rx_lang();
$wa      = rx_whatsapp_url();
$phone   = rx_opt( 'phone' );
$tel     = rx_tel_url();
$email   = rx_opt( 'email' );
$address = rx_opt_l( 'address' );
$hours   = rx_opt_l( 'hours' );
$map     = rx_opt( 'map_url' );
$status  = isset( $_GET['form'] ) ? sanitize_key( wp_unslash( $_GET['form'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$messages = array(
	'ok'      => rx_t( 'form_ok' ),
	'missing' => rx_t( 'form_missing' ),
	'limit'   => rx_t( 'form_limit' ),
	'error'   => rx_t( 'form_error' ),
);
?>
<main id="main">

	<section class="hero">
		<div class="wrap hero-grid">
			<div class="hero-copy">
				<h1><?php rx_e( 'hero_title' ); ?></h1>
				<p class="lead"><?php rx_e( 'hero_text' ); ?></p>
				<div class="actions">
					<a class="btn btn-primary" href="#contact"><?php rx_e( 'hero_cta' ); ?><?php echo rx_icon( 'arrow' ); // phpcs:ignore ?></a>
					<?php if ( $tel ) : ?>
						<a class="btn btn-line" href="<?php echo esc_url( $tel ); ?>"><?php echo rx_icon( 'phone' ); // phpcs:ignore ?><?php echo esc_html( $phone ); ?></a>
					<?php endif; ?>
				</div>
				<p class="hero-note"><?php echo rx_icon( 'id' ); // phpcs:ignore ?><?php rx_e( 'hero_note' ); ?></p>
			</div>
			<figure class="frame hero-photo"><?php echo rx_img( 'room', '', true ); // phpcs:ignore ?></figure>
		</div>
		<div class="wrap">
			<dl class="facts">
				<?php foreach ( rx_t( 'facts' ) as $f ) : ?>
					<div><dt><?php echo esc_html( $f[0] ); ?></dt><dd><?php echo esc_html( $f[1] ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
		</div>
	</section>

	<section class="section" id="exams">
		<div class="wrap">
			<header class="section-head">
				<h2><?php rx_e( 'exams_title' ); ?></h2>
				<p><?php rx_e( 'exams_intro' ); ?></p>
			</header>
			<div class="exams">
				<?php foreach ( rx_t( 'exams' ) as $x ) : ?>
					<article class="exam">
						<span class="exam-dim" aria-hidden="true"><?php echo esc_html( $x[1] ); ?></span>
						<h3><span class="exam-icon"><?php echo rx_icon( $x[0] ); // phpcs:ignore ?></span><?php echo esc_html( $x[2] ); ?></h3>
						<p><?php echo esc_html( $x[3] ); ?></p>
						<p class="exam-uses-label"><?php rx_e( 'exam_uses' ); ?></p>
						<ul class="checks">
							<?php foreach ( $x[4] as $u ) : ?>
								<li><?php echo rx_icon( 'check' ); // phpcs:ignore ?><?php echo esc_html( $u ); ?></li>
							<?php endforeach; ?>
						</ul>
						<p class="exam-meta"><?php echo rx_icon( 'clock' ); // phpcs:ignore ?><span><?php echo esc_html( $x[5][0] . ( 'fr' === $lang ? "\u{202F}:" : ':' ) ); ?> <strong><?php echo esc_html( $x[5][1] ); ?></strong></span></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section section-ink" id="dentists">
		<div class="wrap">
			<div class="split">
				<div class="split-copy">
					<h2><?php rx_e( 'dentists_title' ); ?></h2>
					<p class="lead"><?php rx_e( 'dentists_text' ); ?></p>
					<a class="btn btn-mint" href="#contact"><?php rx_e( 'dentists_cta' ); ?><?php echo rx_icon( 'arrow' ); // phpcs:ignore ?></a>
				</div>
				<figure class="frame frame-dark"><?php echo rx_img( 'screen' ); // phpcs:ignore ?></figure>
			</div>
			<ul class="points">
				<?php foreach ( rx_t( 'dentists' ) as $d ) : ?>
					<li>
						<h3><?php echo rx_icon( $d[0] ); // phpcs:ignore ?><?php echo esc_html( $d[1] ); ?></h3>
						<p><?php echo esc_html( $d[2] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="section section-paper" id="process">
		<div class="wrap">
			<div class="process">
				<figure class="frame process-photo"><?php echo rx_img( 'position' ); // phpcs:ignore ?></figure>
				<div>
					<h2><?php rx_e( 'process_title' ); ?></h2>
					<ol class="steps">
						<?php foreach ( rx_t( 'steps' ) as $i => $s ) : ?>
							<li>
								<span class="step-num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
								<div>
									<h3><?php echo esc_html( $s[0] ); ?></h3>
									<p><?php echo esc_html( $s[1] ); ?></p>
								</div>
							</li>
						<?php endforeach; ?>
					</ol>
				</div>
			</div>

			<div class="safety">
				<div class="safety-head">
					<h2><span class="safety-icon"><?php echo rx_icon( 'shield' ); // phpcs:ignore ?></span><?php rx_e( 'safety_title' ); ?></h2>
					<p><?php rx_e( 'safety_text' ); ?></p>
				</div>
				<dl class="safety-list">
					<?php foreach ( rx_t( 'safety' ) as $s ) : ?>
						<div><dt><?php echo esc_html( $s[0] ); ?></dt><dd><?php echo esc_html( $s[1] ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
				<p class="callout"><?php echo rx_icon( 'chat' ); // phpcs:ignore ?><span><?php rx_e( 'safety_note' ); ?></span></p>
			</div>
		</div>
	</section>

	<section class="section" id="faq">
		<div class="wrap faq-grid">
			<header class="faq-head">
				<h2><?php rx_e( 'faq_title' ); ?></h2>
				<?php if ( $tel ) : ?>
					<a class="btn btn-line" href="<?php echo esc_url( $tel ); ?>"><?php echo rx_icon( 'phone' ); // phpcs:ignore ?><?php echo esc_html( $phone ); ?></a>
				<?php endif; ?>
			</header>
			<div class="faq">
				<?php foreach ( rx_t( 'faq' ) as $q ) : ?>
					<details>
						<summary><?php echo esc_html( $q[0] ); ?><span class="faq-icon"><?php echo rx_icon( 'plus' ); // phpcs:ignore ?></span></summary>
						<p><?php echo esc_html( $q[1] ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section section-paper" id="contact">
		<div class="wrap">
			<div class="contact">
				<div class="contact-info">
					<h2><?php rx_e( 'contact_title' ); ?></h2>
					<p><?php rx_e( 'contact_text' ); ?></p>
					<dl class="contact-list">
						<?php if ( $phone ) : ?>
							<div><dt><?php echo rx_icon( 'phone' ); // phpcs:ignore ?><?php rx_e( 'c_phone' ); ?></dt><dd><a href="<?php echo esc_url( $tel ); ?>"><?php echo esc_html( $phone ); ?></a></dd></div>
						<?php endif; ?>
						<?php if ( $wa ) : ?>
							<div><dt><?php echo rx_icon( 'chat' ); // phpcs:ignore ?><?php rx_e( 'c_whatsapp' ); ?></dt><dd><a href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener">+<?php echo esc_html( preg_replace( '/\D+/', '', rx_opt( 'whatsapp' ) ) ); ?></a></dd></div>
						<?php endif; ?>
						<?php if ( $email ) : ?>
							<div><dt><?php echo rx_icon( 'mail' ); // phpcs:ignore ?><?php rx_e( 'c_email' ); ?></dt><dd><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></dd></div>
						<?php endif; ?>
						<?php if ( $address ) : ?>
							<div><dt><?php echo rx_icon( 'pin' ); // phpcs:ignore ?><?php rx_e( 'c_address' ); ?></dt><dd><?php echo nl2br( esc_html( $address ) ); ?></dd></div>
						<?php endif; ?>
						<?php if ( $hours ) : ?>
							<div><dt><?php echo rx_icon( 'clock' ); // phpcs:ignore ?><?php rx_e( 'c_hours' ); ?></dt><dd><?php echo esc_html( $hours ); ?></dd></div>
						<?php endif; ?>
						<div><dt><?php echo rx_icon( 'id' ); // phpcs:ignore ?><?php rx_e( 'c_bring' ); ?></dt><dd><?php rx_e( 'c_bring_v' ); ?></dd></div>
					</dl>
					<figure class="frame contact-photo"><?php echo rx_img( 'reception' ); // phpcs:ignore ?></figure>
				</div>

				<form class="form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php if ( isset( $messages[ $status ] ) ) : ?>
						<p class="form-msg <?php echo 'ok' === $status ? 'is-ok' : 'is-err'; ?>" role="status"><?php echo esc_html( $messages[ $status ] ); ?></p>
					<?php endif; ?>
					<input type="hidden" name="action" value="rx_contact">
					<input type="hidden" name="lang" value="<?php echo esc_attr( $lang ); ?>">
					<input type="hidden" name="ts" value="<?php echo esc_attr( time() ); ?>">
					<div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

					<div class="field">
						<label for="f-name"><?php rx_e( 'f_name' ); ?> <span class="req">*</span></label>
						<input id="f-name" name="name" type="text" autocomplete="name" required>
					</div>
					<div class="field-row">
						<div class="field">
							<label for="f-phone"><?php rx_e( 'f_phone' ); ?></label>
							<div class="tel" data-tel>
								<button type="button" class="tel-cc" aria-haspopup="listbox" aria-expanded="false" aria-controls="f-cc-panel" data-tel-btn>
									<span class="flag be" data-tel-flag></span><span data-tel-dial>+32</span><?php echo rx_icon( 'chevron' ); // phpcs:ignore ?>
									<span class="sr-only"><?php rx_e( 'f_cc' ); ?></span>
								</button>
								<input type="hidden" name="phone_cc" value="be" data-tel-cc>
								<input id="f-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel-national" placeholder="470 12 34 56">
								<div class="tel-panel" id="f-cc-panel" hidden data-tel-panel>
									<input type="search" placeholder="<?php echo esc_attr( rx_t( 'f_cc_search' ) ); ?>" aria-label="<?php echo esc_attr( rx_t( 'f_cc_search' ) ); ?>" role="combobox" aria-expanded="true" aria-controls="f-cc-list" aria-autocomplete="list" autocomplete="off" data-tel-search>
									<ul class="tel-list" id="f-cc-list" role="listbox" aria-label="<?php echo esc_attr( rx_t( 'f_cc' ) ); ?>" data-tel-list></ul>
								</div>
							</div>
						</div>
						<div class="field">
							<label for="f-email"><?php rx_e( 'f_email' ); ?></label>
							<input id="f-email" name="email" type="email" autocomplete="email">
						</div>
					</div>
					<div class="field-row">
						<div class="field">
							<label for="f-exam"><?php rx_e( 'f_exam' ); ?></label>
							<select id="f-exam" name="exam">
								<option value=""><?php rx_e( 'f_exam_0' ); ?></option>
								<?php foreach ( rx_t( 'exams' ) as $x ) : ?>
									<option><?php echo esc_html( $x[2] ); ?></option>
								<?php endforeach; ?>
								<option><?php rx_e( 'f_exam_x' ); ?></option>
							</select>
						</div>
						<fieldset class="field">
							<legend><?php rx_e( 'f_referral' ); ?></legend>
							<div class="radios">
								<label><input type="radio" name="referral" value="<?php echo esc_attr( rx_t( 'f_referral_y' ) ); ?>"><?php rx_e( 'f_referral_y' ); ?></label>
								<label><input type="radio" name="referral" value="<?php echo esc_attr( rx_t( 'f_referral_n' ) ); ?>"><?php rx_e( 'f_referral_n' ); ?></label>
							</div>
						</fieldset>
					</div>
					<div class="field-row">
						<div class="field">
							<label for="f-dentist"><?php rx_e( 'f_dentist' ); ?> <span class="opt">(<?php rx_e( 'f_optional' ); ?>)</span></label>
							<input id="f-dentist" name="dentist" type="text">
						</div>
						<div class="field">
							<label for="f-when"><?php rx_e( 'f_when' ); ?></label>
							<input id="f-when" name="when" type="text" placeholder="<?php echo esc_attr( rx_t( 'f_when_ph' ) ); ?>">
						</div>
					</div>
					<div class="field">
						<label for="f-message"><?php rx_e( 'f_message' ); ?> <span class="opt">(<?php rx_e( 'f_optional' ); ?>)</span></label>
						<textarea id="f-message" name="message" rows="3" placeholder="<?php echo esc_attr( rx_t( 'f_message_ph' ) ); ?>"></textarea>
					</div>
					<label class="check">
						<input type="checkbox" name="consent" value="1" required>
						<span><?php rx_e( 'f_consent' ); ?> <span class="req">*</span></span>
					</label>
					<p class="form-legal">
						<?php rx_e( 'f_privacy_pre' ); ?>
						<button type="button" class="link" data-open="privacy"><?php rx_e( 'f_privacy' ); ?></button><?php rx_e( 'f_privacy_post' ); ?>
					</p>
					<button class="btn btn-primary" type="submit"><?php rx_e( 'f_submit' ); ?><?php echo rx_icon( 'arrow' ); // phpcs:ignore ?></button>
				</form>
			</div>

			<?php if ( $map ) : ?>
				<iframe class="map" src="<?php echo esc_url( $map ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="<?php rx_e( 'c_address' ); ?>"></iframe>
			<?php endif; ?>
		</div>
	</section>

</main>

<?php
get_footer();
