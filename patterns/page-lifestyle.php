<?php
/**
 * Title: Lifestyle journal homepage
 * Slug: activello/page-lifestyle
 * Description: Use with the Journal homepage template. Includes category links, illustrated notes, the four latest posts and an author introduction.
 * Categories: activello, featured, pages
 * Viewport Width: 1360
 *
 * @package activello
 */

?>
<!-- wp:group {"className":"act-journal act-lifestyle"} -->
<div class="wp-block-group act-journal act-lifestyle"><!-- wp:group {"className":"act-cover"} -->
<div class="wp-block-group act-cover"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"act-cover-image"} -->
<figure class="wp-block-image size-full act-cover-image"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/journal/stems.webp' ); ?>" alt="<?php esc_attr_e( 'Dried white flowers in a slender vase against a deep green wall', 'activello' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"act-deck"} -->
<div class="wp-block-group act-deck"><!-- wp:paragraph {"className":"act-kicker"} -->
<p class="act-kicker"><?php esc_html_e( 'Home & everyday life', 'activello' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo wp_kses( __( 'The art of <em>staying in</em>', 'activello' ), array( 'em' => array() ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"act-intro"} -->
<p class="act-intro"><?php esc_html_e( 'Flowers drying by the window, bowls gathered on our travels and a quiet hour to rearrange the shelves.', 'activello' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"act-jump"} -->
<p class="act-jump"><a href="#lifestyle-notes"><?php esc_html_e( 'Open the notebook', 'activello' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"act-inset"} -->
<figure class="wp-block-image size-full act-inset"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/journal/pottery.webp' ); ?>" alt="<?php esc_attr_e( 'Stacks of shallow terracotta bowls by a blue window', 'activello' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:categories {"className":"act-topics","showHierarchy":false} /-->

<!-- wp:group {"className":"act-posts"} -->
<div id="lifestyle-stories" class="wp-block-group act-posts"><!-- wp:query {"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"act-feature"} -->
<div class="wp-block-query act-feature"><!-- wp:post-template {"className":"activello-timeline"} -->
<!-- wp:post-featured-image {"isLink":true,"sizeSlug":"large"} /-->

<!-- wp:group {"className":"act-post-copy"} -->
<div class="wp-block-group act-post-copy"><!-- wp:post-terms {"term":"category"} /-->

<!-- wp:post-title {"level":2,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":26,"showMoreOnNewLine":false} /-->

<!-- wp:post-date /-->

<!-- wp:read-more /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:query {"query":{"perPage":3,"pages":0,"offset":1,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"act-grid"} -->
<div class="wp-block-query act-grid"><!-- wp:post-template {"className":"activello-timeline"} -->
<!-- wp:post-featured-image {"isLink":true,"sizeSlug":"large"} /-->

<!-- wp:group {"className":"act-post-copy"} -->
<div class="wp-block-group act-post-copy"><!-- wp:post-terms {"term":"category"} /-->

<!-- wp:post-title {"level":2,"isLink":true} /-->

<!-- wp:post-date /--></div>
<!-- /wp:group -->

<!-- wp:read-more {"className":"act-untitled-link"} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"act-notes"} -->
<div id="lifestyle-notes" class="wp-block-group act-notes"><!-- wp:group {"className":"act-section-title"} -->
<div class="wp-block-group act-section-title"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'A Saturday notebook', 'activello' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"act-kicker"} -->
<p class="act-kicker"><?php esc_html_e( 'Little rituals', 'activello' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"act-triptych"} -->
<div class="wp-block-group act-triptych"><!-- wp:group {"className":"act-note"} -->
<div class="wp-block-group act-note"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/journal/bicycle.webp' ); ?>" alt="<?php esc_attr_e( 'A mint green bicycle with a basket beside a brick wall', 'activello' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'The long way home', 'activello' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'I take the lane behind the old bakery on market days. It adds ten minutes and goes past every front garden on the street.', 'activello' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"act-note"} -->
<div class="wp-block-group act-note"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/journal/bouquet.webp' ); ?>" alt="<?php esc_attr_e( 'A bunch of pink chrysanthemums with white and purple flowers', 'activello' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'One bunch, three rooms', 'activello' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The tall stems go in a jug on the table. I snip the short ones for a pair of small glasses by the bed and the sink.', 'activello' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"act-note"} -->
<div class="wp-block-group act-note"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/journal/coffee.webp' ); ?>" alt="<?php esc_attr_e( 'Two coffees and a spiral pastry on a dark café table', 'activello' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'A table for two', 'activello' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Our standing Saturday plan is coffee and a pastry to share. Whoever gets there first takes the seat facing the door.', 'activello' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"act-author"} -->
<div id="lifestyle-about" class="wp-block-group act-author"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/journal/veranda.webp' ); ?>" alt="<?php esc_attr_e( 'A short stack of books on a sunlit veranda', 'activello' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"act-letter"} -->
<div class="wp-block-group act-letter"><!-- wp:paragraph {"className":"act-kicker"} -->
<p class="act-kicker"><?php esc_html_e( 'A note from the editor', 'activello' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Hello, I’m June.', 'activello' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'I write from the small table on my balcony, usually with a library book propping up one leg. This is where I keep the ideas I’ve tried at home and the things I’d happily do twice.', 'activello' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
