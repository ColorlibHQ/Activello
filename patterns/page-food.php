<?php
/**
 * Title: Food journal homepage
 * Slug: activello/page-food
 * Description: Use with the Journal homepage template. Includes category links, illustrated notes, the four latest posts and an author introduction.
 * Categories: activello, featured, pages
 * Viewport Width: 1360
 *
 * @package activello
 */

?>
<!-- wp:group {"className":"act-journal act-food"} -->
<div class="wp-block-group act-journal act-food"><!-- wp:group {"className":"act-cover"} -->
<div class="wp-block-group act-cover"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"act-cover-image"} -->
<figure class="wp-block-image size-full act-cover-image"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/journal/pancakes.webp' ); ?>" alt="<?php esc_attr_e( 'A stack of pancakes with berry preserves, strawberries and a sprig of mint', 'activello' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"act-deck"} -->
<div class="wp-block-group act-deck"><!-- wp:paragraph {"className":"act-kicker"} -->
<p class="act-kicker"><?php esc_html_e( 'The breakfast issue', 'activello' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo wp_kses( __( 'Sunday at <em>the table</em>', 'activello' ), array( 'em' => array() ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"act-intro"} -->
<p class="act-intro"><?php esc_html_e( 'Buttermilk pancakes, a spoonful of warm berry jam and the second pot of coffee. Breakfast worth lingering over.', 'activello' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"act-jump"} -->
<p class="act-jump"><a href="#food-notes"><?php esc_html_e( 'Read the kitchen notes', 'activello' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:categories {"className":"act-topics","showHierarchy":false} /-->

<!-- wp:group {"className":"act-posts"} -->
<div id="food-stories" class="wp-block-group act-posts"><!-- wp:query {"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"act-feature"} -->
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
<div id="food-notes" class="wp-block-group act-notes"><!-- wp:group {"className":"act-section-title"} -->
<div class="wp-block-group act-section-title"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'The breakfast table', 'activello' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"act-kicker"} -->
<p class="act-kicker"><?php esc_html_e( 'Three kitchen notes', 'activello' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"act-triptych"} -->
<div class="wp-block-group act-triptych"><!-- wp:group {"className":"act-note"} -->
<div class="wp-block-group act-note"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/journal/croissants.webp' ); ?>" alt="<?php esc_attr_e( 'Layers of golden pastry on a plate of croissants', 'activello' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Flakes on the table', 'activello' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Give yesterday’s croissants five minutes in a warm oven. Split one while the centre is still soft.', 'activello' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"act-note"} -->
<div class="wp-block-group act-note"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/journal/berries.webp' ); ?>" alt="<?php esc_attr_e( 'Fresh strawberries in a cardboard punnet', 'activello' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'A quick berry jam', 'activello' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Crush two handfuls of strawberries with a spoonful of sugar. Simmer until the juice coats the back of a spoon.', 'activello' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"act-note"} -->
<div class="wp-block-group act-note"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/journal/citrus.webp' ); ?>" alt="<?php esc_attr_e( 'A lemon being squeezed in a brass citrus press', 'activello' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'A squeeze of lemon', 'activello' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Stir a little fresh juice into the berries off the heat. Taste again before adding more sugar.', 'activello' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"act-author"} -->
<div id="food-about" class="wp-block-group act-author"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/journal/bread.webp' ); ?>" alt="<?php esc_attr_e( 'A flour-dusted sourdough loaf on a wooden board', 'activello' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"act-letter"} -->
<div class="wp-block-group act-letter"><!-- wp:paragraph {"className":"act-kicker"} -->
<p class="act-kicker"><?php esc_html_e( 'Behind the recipes', 'activello' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Hi, I’m Lena.', 'activello' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'I started writing down recipes when I realised my mother’s “one cup” was an old blue teacup. These days I test them in my own kitchen, with a scale and a few very willing neighbours.', 'activello' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
