<?php
/**
 * Title: Photo essay
 * Slug: activello/story
 * Description: A reading column with a quotation, a two-image gallery and a captioned landscape.
 * Categories: activello, text, gallery
 * Viewport Width: 880
 *
 * @package activello
 */

?>
<!-- wp:group {"className":"is-style-activello-reading"} -->
<div class="wp-block-group is-style-activello-reading"><!-- wp:paragraph {"className":"act-opening"} -->
<p class="act-opening"><?php esc_html_e( 'The first train was almost empty. I had a window seat, a warm paper bag from the bakery and two days to reach the other side of the mountains.', 'activello' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'The first stop', 'activello' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'In the village I left my bag at the station and followed the road down to the lake. A thin strip of sun had reached the opposite shore. The benches on my side were still wet.', 'activello' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:quote {"className":"is-style-activello-editorial"} -->
<blockquote class="wp-block-quote is-style-activello-editorial"><!-- wp:paragraph -->
<p><?php esc_html_e( 'For a few minutes the only sound on the lake was the dip of a single oar.', 'activello' ); ?></p>
<!-- /wp:paragraph --></blockquote>
<!-- /wp:quote -->

<!-- wp:gallery {"columns":2,"linkTo":"none","className":"is-style-activello-spread"} -->
<figure class="wp-block-gallery has-nested-images columns-2 is-cropped is-style-activello-spread"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/journal/reservoir.webp' ); ?>" alt="<?php esc_attr_e( 'A forest and an alpine pasture above the green water of Gänglesee', 'activello' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/journal/dolomites.webp' ); ?>" alt="<?php esc_attr_e( 'The pale spires of the Italian Dolomites seen from a grassy slope', 'activello' ); ?>"/></figure>
<!-- /wp:image --></figure>
<!-- /wp:gallery -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Up the valley', 'activello' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'By noon the clouds had lifted. Through the trees I could see pale towers of rock, each one a little sharper than the last. I took the slower bus back, the one that stops at every farm.', 'activello' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"activello-essay-landscape"} -->
<figure class="wp-block-image size-full activello-essay-landscape"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/journal/mountains.webp' ); ?>" alt="<?php esc_attr_e( 'Sun breaking through cloud above a line of dark firs and distant snow peaks', 'activello' ); ?>"/><figcaption class="wp-element-caption"><?php esc_html_e( 'The last light on the ridge, just before the clouds closed in.', 'activello' ); ?></figcaption></figure>
<!-- /wp:image -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'On the train that evening I unfolded the map and drew a small circle around the lake. Next time I’ll bring a towel.', 'activello' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
