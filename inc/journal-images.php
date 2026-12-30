<?php
/**
 * Responsive images for the bundled homepage patterns.
 *
 * @package Activello
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Supply image metadata that WordPress normally gets from the Media Library.
 *
 * @param string $content Rendered image block.
 * @param array  $block   Parsed block.
 * @return string
 */
function activello_journal_image_attributes( $content, $block ) {
	if ( ! empty( $block['attrs']['id'] ) || false === strpos( $content, '/assets/images/journal/' ) ) {
		return $content;
	}

	// Run after core's lightbox filter and only modify the inline image.
	$image = new WP_HTML_Tag_Processor( $content );
	if ( ! $image->next_tag( 'img' ) ) {
		return $content;
	}

	$src = $image->get_attribute( 'src' );
	if ( ! is_string( $src ) ) {
		return $content;
	}

	// Full width, full height, smaller width and desktop slot in viewport units.
	static $photos = array(
		'pancakes'   => array( 1600, 1200, 800, 55 ),
		'croissants' => array( 900, 600, 450, 30 ),
		'berries'    => array( 780, 1040, 390, 30 ),
		'citrus'     => array( 760, 1140, 380, 30 ),
		'bread'      => array( 940, 705, 470, 40 ),
		'mountains'  => array( 2240, 1680, 1120, 100 ),
		'dolomites'  => array( 840, 1193, 420, 38 ),
		'reservoir'  => array( 1024, 768, 512, 38 ),
		'capri'      => array( 880, 660, 440, 30 ),
		'boathouse'  => array( 1000, 562, 500, 40 ),
		'stems'      => array( 1020, 1360, 510, 37 ),
		'pottery'    => array( 660, 440, 330, 21 ),
		'bicycle'    => array( 900, 600, 450, 30 ),
		'bouquet'    => array( 840, 630, 420, 30 ),
		'coffee'     => array( 816, 1088, 408, 30 ),
		'veranda'    => array( 1024, 681, 512, 40 ),
	);

	$slug = basename( $src, '.webp' );
	$base = get_template_directory_uri() . '/assets/images/journal/';
	if ( ! isset( $photos[ $slug ] ) || $base . $slug . '.webp' !== $src ) {
		return $content;
	}

	list( $width, $height, $small, $slot ) = $photos[ $slug ];

	// Leave custom sizing alone. Core chooses loading priority in wp_filter_content_tags().
	if ( null === $image->get_attribute( 'width' ) && null === $image->get_attribute( 'height' ) ) {
		$image->set_attribute( 'width', (string) $width );
		$image->set_attribute( 'height', (string) $height );
	}

	if ( null === $image->get_attribute( 'srcset' ) ) {
		$image->set_attribute( 'srcset', "{$base}{$slug}-{$small}.webp {$small}w, {$src} {$width}w" );
		if ( null === $image->get_attribute( 'sizes' ) ) {
			$class = $block['attrs']['className'] ?? '';
			$sizes = 100 === $slot ? '100vw' : "(min-width: 740px) {$slot}vw, 100vw";

			// The same landscape fills the Travel cover but stops at the essay width.
			if ( 'mountains' === $slug && 'activello-essay-landscape' === $class ) {
				$sizes = '(min-width: 1060px) 1060px, 100vw';
			} elseif ( 'pottery' === $slug && 'act-inset' === $class ) {
				// Allow for object-fit: cover in the 40% portrait inset on phones.
				$sizes = '(min-width: 740px) 21vw, 60vw';
			} elseif ( 'stems' === $slug && 'act-cover-image' === $class ) {
				$sizes = '(min-width: 740px) 37vw, 69vw';
			}

			$image->set_attribute( 'sizes', $sizes );
		}
	}

	$html = $image->get_updated_html();
	if ( false !== strpos( $html, 'wp-lightbox-container' ) ) {
		return activello_journal_lightbox_dimensions( $html, $src, $width, $height );
	}
	return $html;
}
add_filter( 'render_block_core/image', 'activello_journal_image_attributes', 20, 2 );

/**
 * Core has no attachment metadata for theme files. Without the full dimensions,
 * the lightbox can inherit the small, density-adjusted width of a thumbnail.
 *
 * @param string $html   Image block HTML.
 * @param string $src    Verified theme URL.
 * @param int    $width  Original image width.
 * @param int    $height Original image height.
 * @return string
 */
function activello_journal_lightbox_dimensions( $html, $src, $width, $height ) {
	$figure = new WP_HTML_Tag_Processor( $html );
	if ( ! $figure->next_tag( 'figure' ) || ! $figure->has_class( 'wp-lightbox-container' ) ) {
		return $html;
	}

	$context = json_decode( (string) $figure->get_attribute( 'data-wp-context' ), true );
	if ( ! is_array( $context ) ) {
		return $html;
	}

	$dimensions = array(
		'targetWidth'  => $width,
		'targetHeight' => $height,
	);

	// Current core uses the image store. Older versions carry the data on the figure.
	$id     = $context['imageId'] ?? null;
	$stored = is_string( $id ) && function_exists( 'wp_interactivity_state' );
	$legacy = isset( $context['core']['image']['imageUploadedSrc'] );

	if ( $stored ) {
		$meta = wp_interactivity_state( 'core/image' )['metadata'][ $id ] ?? array();
	} elseif ( $legacy ) {
		$meta = $context['core']['image'];
	} else {
		$meta = $context;
	}

	$url = $meta['uploadedSrc'] ?? $meta['imageUploadedSrc'] ?? null;
	if ( $url !== $src || 'none' !== ( $meta['targetWidth'] ?? null ) || 'none' !== ( $meta['targetHeight'] ?? null ) ) {
		return $html;
	}

	if ( $stored ) {
		wp_interactivity_state( 'core/image', array( 'metadata' => array( $id => $dimensions ) ) );
		return $html;
	}

	// Older core sizes the overlay from the cropped thumbnail. Fit the full photo
	// when there is no explicit scale setting, keeping the inline crop unchanged.
	if ( isset( $meta['scaleAttr'] ) && in_array( $meta['scaleAttr'], array( '', false ), true ) ) {
		$dimensions['scaleAttr'] = 'contain';
	}

	if ( $legacy ) {
		$context['core']['image'] = array_merge( $meta, $dimensions );
	} else {
		$context = array_merge( $context, $dimensions );
	}
	$figure->set_attribute( 'data-wp-context', wp_json_encode( $context, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP ) );
	return $figure->get_updated_html();
}
