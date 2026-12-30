<?php
/**
 * Template Name: Journal homepage
 * Template Post Type: page
 *
 * @package activello
 */

get_header(); ?>

	<div id="primary" class="content-area">
		<main id="main" class="site-main">
			<?php
			while ( have_posts() ) :
				the_post();
				// Inspect the rendered page, including synced patterns, without running filters twice.
				ob_start();
				the_content();
				$activello_content = ob_get_clean();
				$activello_tags    = new WP_HTML_Tag_Processor( $activello_content );
				if ( ! $activello_tags->next_tag( 'h1' ) ) :
					?>
					<h1 class="screen-reader-text"><?php the_title(); ?></h1>
					<?php
				endif;
				?>
				<div class="entry-content">
					<?php
					echo $activello_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the_content() output.
					wp_link_pages();
					?>
				</div>
				<?php
				$activello_newsletter = get_theme_mod( 'activello_journal_newsletter', '' );
				if ( ! post_password_required() && activello_journal_url( $activello_newsletter ) ) :
					?>
					<div class="act-newsletter">
						<h2><?php esc_html_e( 'Letters from the journal', 'activello' ); ?></h2>
						<a href="<?php echo esc_url( $activello_newsletter ); ?>"><?php esc_html_e( 'Join the newsletter', 'activello' ); ?></a>
					</div>
					<?php
				endif;
			endwhile;
			?>
		</main>
	</div>

<?php get_footer(); ?>
