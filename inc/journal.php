<?php
/**
 * Optional editorial patterns and block styles.
 *
 * @package activello
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/journal-images.php';

/**
 * Accept absolute web links only, including local newsletter pages.
 *
 * @param mixed $value Customizer setting.
 * @return string
 */
function activello_journal_url( $value ) {
	if ( ! is_string( $value ) || ! preg_match( '#^https?://#i', $value ) || ! wp_parse_url( $value, PHP_URL_HOST ) ) {
		return '';
	}
	return esc_url_raw( $value, array( 'https', 'http' ) );
}

/**
 * Offer the same reading styles to authors working outside the essay pattern.
 */
function activello_story_styles() {
	$styles = array(
		'group'   => array(
			'name'  => 'activello-reading',
			'label' => __( 'Reading column', 'activello' ),
		),
		'quote'   => array(
			'name'  => 'activello-editorial',
			'label' => __( 'Editorial', 'activello' ),
		),
		'gallery' => array(
			'name'  => 'activello-spread',
			'label' => __( 'Photo spread', 'activello' ),
		),
	);

	foreach ( $styles as $block => $style ) {
		register_block_style( 'core/' . $block, $style );
	}
}
add_action( 'init', 'activello_story_styles' );

/**
 * Load only the layout in use. Catch synced patterns at render time too.
 *
 * @param string $classes Saved content or block classes.
 */
function activello_layout_styles( $classes ) {
	if ( false !== strpos( $classes, 'act-journal' ) ) {
		wp_enqueue_style( 'activello-journal', get_template_directory_uri() . '/assets/css/journal.css', array(), ACTIVELLO_VERSION );
	}
	if ( false !== strpos( $classes, 'is-style-activello-' ) ) {
		wp_enqueue_style( 'activello-story', get_template_directory_uri() . '/assets/css/story.css', array(), ACTIVELLO_VERSION );
	}
}

/**
 * Print styles in the head for the current page or post.
 */
function activello_enqueue_layout_styles() {
	if ( is_singular() ) {
		$content = (string) get_post_field( 'post_content', get_queried_object_id(), 'raw' );
		activello_layout_styles( $content );
		if ( is_page_template( 'page-journal.php' ) ) {
			activello_layout_styles( 'act-journal' );
			wp_enqueue_style( 'activello-journal-page', get_template_directory_uri() . '/assets/css/journal-page.css', array( 'activello-journal' ), ACTIVELLO_VERSION );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'activello_enqueue_layout_styles', 20 );

/**
 * Handle styles in other loops and synced patterns.
 *
 * @param string $html  Rendered block.
 * @param array  $block Parsed block.
 * @return string
 */
function activello_layout_block( $html, $block ) {
	$classes = $block['attrs']['className'] ?? '';
	if ( ! is_string( $classes ) || '' === $classes ) {
		return $html;
	}
	if ( ! is_admin() && ! is_feed() && ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		activello_layout_styles( $classes );
	}
	return $html;
}
foreach ( array( 'group', 'quote', 'gallery' ) as $activello_layout_block ) {
	add_filter( 'render_block_core/' . $activello_layout_block, 'activello_layout_block', 10, 2 );
}

/**
 * Both Query Loops use the same timeline, including on cores where sticky
 * posts otherwise jump to the beginning of every query. Break date ties.
 *
 * @param array    $args  Query arguments.
 * @param WP_Block $block Post Template block.
 * @return array
 */
function activello_journal_timeline( $args, $block ) {
	if ( 'activello-timeline' !== ( $block->attributes['className'] ?? '' ) ) {
		return $args;
	}
	$args['ignore_sticky_posts'] = true;
	if ( 'date' === ( $args['orderby'] ?? '' ) ) {
		$args['orderby'] = 'date ID';
	}
	return $args;
}
add_filter( 'query_loop_block_query_vars', 'activello_journal_timeline', 10, 2 );
