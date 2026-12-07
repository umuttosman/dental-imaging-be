<?php
/**
 * Ana sayfa dışındaki istekler (sayfalar, 404) için sade şablon.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="section">
	<div class="wrap prose">
		<?php if ( have_posts() && ! is_404() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class(); ?>>
					<h1><?php the_title(); ?></h1>
					<?php the_content(); ?>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<h1>404</h1>
			<p><a class="btn btn-primary" href="<?php echo esc_url( rx_url() ); ?>"><?php echo esc_html( rx_brand() ); ?></a></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
