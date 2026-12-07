<?php
defined( 'ABSPATH' ) || exit;
$lang    = rx_lang();
$home    = rx_url();
$landing = rx_is_landing();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main"><?php rx_e( 'skip' ); ?></a>

<header class="site-header" data-header>
	<div class="wrap header-inner">
		<a class="brand" href="<?php echo esc_url( $home ); ?>" aria-label="<?php echo esc_attr( rx_brand() ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, array( 'class' => 'brand-logo', 'alt' => rx_brand() ) ); ?>
			<?php else : ?>
				<?php echo rx_logo(); // phpcs:ignore ?>
			<?php endif; ?>
		</a>

		<nav class="nav" id="site-nav" aria-label="<?php rx_e( 'menu' ); ?>" data-nav>
			<ul>
				<?php foreach ( rx_t( 'nav' ) as $id => $label ) : ?>
					<li><a href="<?php echo esc_url( ( $landing ? '' : $home ) . '#' . $id ); ?>"><?php echo esc_html( $label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
			<a class="nav-cta" href="<?php echo esc_url( ( $landing ? '' : $home ) . '#contact' ); ?>"><?php rx_e( 'cta_header' ); ?></a>
		</nav>

		<div class="header-tools">
			<div class="lang" role="group" aria-label="<?php rx_e( 'lang_label' ); ?>">
				<a href="<?php echo esc_url( rx_url( 'nl' ) ); ?>" hreflang="nl-BE" lang="nl" <?php echo 'nl' === $lang ? 'aria-current="true"' : ''; ?>>NL</a>
				<a href="<?php echo esc_url( rx_url( 'fr' ) ); ?>" hreflang="fr-BE" lang="fr" <?php echo 'fr' === $lang ? 'aria-current="true"' : ''; ?>>FR</a>
			</div>
			<button class="nav-toggle" type="button" aria-controls="site-nav" aria-expanded="false" data-nav-toggle>
				<span class="nav-toggle-open"><?php echo rx_icon( 'menu' ); // phpcs:ignore ?></span>
				<span class="nav-toggle-close"><?php echo rx_icon( 'close' ); // phpcs:ignore ?></span>
				<span class="sr-only"><?php rx_e( 'menu' ); ?></span>
			</button>
		</div>
	</div>
</header>
