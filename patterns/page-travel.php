<?php
/**
 * Title: Travel journal homepage
 * Slug: activello/page-travel
 * Description: Use with the Journal homepage template. Includes category links, illustrated notes, the four latest posts and an author introduction.
 * Categories: activello, featured, pages
 * Viewport Width: 1360
 *
 * @package activello
 */

?>
<!-- wp:group {"className":"act-journal act-travel"} -->
<div class="wp-block-group act-journal act-travel"><!-- wp:group {"className":"act-cover"} -->
<div class="wp-block-group act-cover"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"act-cover-image"} -->
<figure class="wp-block-image size-full act-cover-image"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/journal/mountains.webp' ); ?>" alt="<?php esc_attr_e( 'Sun breaking through cloud above a line of dark firs and distant snow peaks', 'activello' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"act-deck"} -->
<div class="wp-block-group act-deck"><!-- wp:paragraph {"className":"act-kicker"} -->
<p class="act-kicker"><?php esc_html_e( 'Field journal / The Alps', 'activello' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo wp_kses( __( 'Above the <em>tree line</em>', 'activello' ), array( 'em' => array() ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"act-intro"} -->
<p class="act-intro"><?php esc_html_e( 'Three places to stop between the mountains and the Mediterranean, with room in the day to miss a train.', 'activello' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"act-jump"} -->
<p class="act-jump"><a href="#travel-notes"><?php esc_html_e( 'Follow the route', 'activello' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:categories {"className":"act-topics","showHierarchy":false} /-->

<!-- wp:group {"className":"act-posts"} -->
<div id="travel-stories" class="wp-block-group act-posts"><!-- wp:query {"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"act-feature"} -->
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
<div id="travel-notes" class="wp-block-group act-notes"><!-- wp:group {"className":"act-section-title"} -->
<div class="wp-block-group act-section-title"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'From lake to sea', 'activello' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"act-kicker"} -->
<p class="act-kicker"><?php esc_html_e( 'Three stops south', 'activello' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"act-triptych"} -->
<div class="wp-block-group act-triptych"><!-- wp:group {"className":"act-note"} -->
<div class="wp-block-group act-note"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/journal/reservoir.webp' ); ?>" alt="<?php esc_attr_e( 'A forest and an alpine pasture above the green water of Gänglesee', 'activello' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Gänglesee, Liechtenstein', 'activello' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Start by the water at Steg. From the far bank, the little houses on the meadow almost disappear against the trees.', 'activello' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"act-note"} -->
<div class="wp-block-group act-note"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/journal/dolomites.webp' ); ?>" alt="<?php esc_attr_e( 'The pale spires of the Italian Dolomites seen from a grassy slope', 'activello' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'The Dolomites, Italy', 'activello' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Leave an evening free for the peaks. The last of the sun turns the pale rock pink, then slips away in minutes.', 'activello' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"act-note"} -->
<div class="wp-block-group act-note"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/journal/capri.webp' ); ?>" alt="<?php esc_attr_e( 'Pink bougainvillea above the blue sea at Capri', 'activello' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Capri, Italy', 'activello' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Walk uphill from the harbour before looking back. Find a patch of shade under the bougainvillea and watch the ferries come in.', 'activello' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"act-author"} -->
<div id="travel-about" class="wp-block-group act-author"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/journal/boathouse.webp' ); ?>" alt="<?php esc_attr_e( 'A wooden boat pulled up on the grass beside a small boathouse', 'activello' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"act-letter"} -->
<div class="wp-block-group act-letter"><!-- wp:paragraph {"className":"act-kicker"} -->
<p class="act-kicker"><?php esc_html_e( 'Behind the map', 'activello' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Hi, I’m Theo.', 'activello' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'I take photographs from train windows and keep a paper timetable folded inside my notebook. On the back are the names of the swimming spots, village bakeries and overnight stops that made me get off a train early.', 'activello' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
