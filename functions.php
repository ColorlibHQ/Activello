<?php
/**
 * activello functions and definitions
 *
 * @package activello
 */

/**
 * Theme version, used to cache-bust every asset the theme enqueues.
 *
 * Read from style.css so it can never drift from the version WordPress reports.
 */
if ( ! defined( 'ACTIVELLO_VERSION' ) ) {
	$activello_theme = wp_get_theme( get_template() );
	define( 'ACTIVELLO_VERSION', $activello_theme->get( 'Version' ) ? $activello_theme->get( 'Version' ) : '1.4.9' );
}

/**
 * Set the content width based on the theme's design and stylesheet.
 */
if ( ! isset( $content_width ) ) {
	$content_width = 697; /* pixels */
}

/**
 * Set the content width for full width pages with no sidebar.
 */
if ( ! function_exists( 'activello_content_width' ) ) {
	/**
	 * Widen $content_width (embeds, image sizes) for the full-width layout.
	 *
	 * Follows the layout actually used -- including a post's own full-width
	 * layout -- and the 1060px that column really is (it said 1008px).
	 */
	function activello_content_width() {
		if ( 'full-width' === activello_get_layout() ) {
			$GLOBALS['content_width'] = 1060; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- the theme sets this global.
		}
	}
}

add_action( 'template_redirect', 'activello_content_width' );


if ( ! function_exists( 'activello_main_content_bootstrap_classes' ) ) :
	/**
 * Add Bootstrap classes to the main-content-area wrapper.
 */
	function activello_main_content_bootstrap_classes() {
		if ( is_page_template( array( 'page-fullwidth.php', 'page-blocks.php', 'page-journal.php' ) ) ) {
			return 'col-sm-12 col-md-12';
		}
		return 'col-sm-12 col-md-8';
	}
endif; // activello_main_content_bootstrap_classes

if ( ! function_exists( 'activello_setup' ) ) :
	/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
	function activello_setup() {

			/*
			* Make theme available for translation.
			* Translations can be filed in the /languages/ directory.
			*/
			load_theme_textdomain( 'activello', get_template_directory() . '/languages' );

			// Add default posts and comments RSS feed links to head.
			add_theme_support( 'automatic-feed-links' );

			/**
	* Enable support for Post Thumbnails on posts and pages.
	*
	* @link http://codex.wordpress.org/Function_Reference/add_theme_support#Post_Thumbnails
	*/
			add_theme_support( 'post-thumbnails' );

			add_image_size( 'activello-featured', 1170, 550, true );
			add_image_size( 'activello-slider', 1920, 550, true );
			add_image_size( 'activello-thumbnail', 330, 220, true );
			add_image_size( 'activello-medium', 640, 480, true );
			add_image_size( 'activello-big', 710, 335, true );

			// This theme uses wp_nav_menu() in one location.
			register_nav_menus(
				array(
					'primary' => esc_html__( 'Primary Menu', 'activello' ),
				)
			);

			// Enable support for Post Formats.
			add_theme_support(
				'post-formats',
				array(
					'video',
					'audio',
				)
			);

			// Setup the WordPress core custom background feature.
			add_theme_support(
				'custom-background',
				apply_filters(
					'activello_custom_background_args',
					array(
						'default-color' => 'FFFFFF',
						'default-image' => '',
					)
				)
			);

			// Enable support for HTML5 markup.
			add_theme_support(
				'html5',
				array(
					'comment-list',
					'search-form',
					'comment-form',
					'gallery',
					'caption',
					'style',
					'script',
					'navigation-widgets',
				)
			);

			/*
			* Block editor support. The theme predates the block editor, so without
			* these WordPress falls back to visibly degraded defaults.
			*/
			add_theme_support( 'wp-block-styles' );
			add_theme_support( 'align-wide' );
			add_theme_support( 'responsive-embeds' );
			add_theme_support( 'customize-selective-refresh-widgets' );

			// Match the editor's content width and typography to the theme's.
			add_editor_style( array( 'assets/css/google-fonts.css', 'assets/css/editor-style.css', 'assets/css/journal.css', 'assets/css/story.css' ) );

			// Enable Custom Logo
			add_theme_support(
				'custom-logo',
				array(
					'height'     => 200,
					'width'      => 400,
					'flex-width' => true,
				)
			);

			activello_migrate_header_logo();

			/*
			* Let WordPress manage the document title.
			* By adding theme support, we declare that this theme does not use a
			* hard-coded <title> tag in the document head, and expect WordPress to
			* provide it for us.
			*/
			add_theme_support( 'title-tag' );
	}
endif; // activello_setup
add_action( 'after_setup_theme', 'activello_setup' );

/**
 * Never replace a newer logo or discard the old attachment ID after a failed save.
 */
function activello_migrate_header_logo() {
	$old_logo = get_theme_mod( 'header_logo' );
	if ( ! is_numeric( $old_logo ) || $old_logo <= 0 || get_theme_mod( 'custom_logo' ) ) {
		return;
	}

	if ( set_theme_mod( 'custom_logo', $old_logo ) && get_theme_mod( 'custom_logo' ) === $old_logo ) {
		remove_theme_mod( 'header_logo' );
	}
}

/**
 * Keep legacy CSS before Additional CSS, as it appears in wp_head.
 * The existing front-end fallback stays active until the save succeeds.
 */
function activello_migrate_custom_css() {
	$legacy = get_theme_mod( 'custom_css' );
	if ( ! is_string( $legacy ) || '' === trim( $legacy ) || ! current_user_can( 'edit_theme_options' ) || ! current_user_can( 'edit_css' ) ) {
		return;
	}

	// Leave markup and preprocessor-managed styles in their original stores.
	$css  = trim( $legacy );
	$post = wp_get_custom_css_post();
	if ( wp_strip_all_tags( $css ) !== $css ) {
		return;
	}
	if ( $post && ( 'custom_css' !== $post->post_type || 'publish' !== $post->post_status || '' !== $post->post_content_filtered ) ) {
		return;
	}

	$core = $post ? $post->post_content : '';
	if ( $core !== $css && 0 !== strpos( $core, $css . "\n\n" ) ) {
		$merged = '' === $core ? $css : $css . "\n\n" . $core;
		$saved  = wp_update_custom_css_post( $merged );
		if ( ! ( $saved instanceof WP_Post ) || $saved->post_content !== $merged ) {
			return;
		}
	}

	if ( get_theme_mod( 'custom_css' ) === $legacy ) {
		remove_theme_mod( 'custom_css' );
	}
}
add_action( 'admin_init', 'activello_migrate_custom_css' );

/**
 * Register widgetized area and update sidebar with default widgets.
 */
if ( ! function_exists( 'activello_widgets_init' ) ) {
	function activello_widgets_init() {
		register_sidebar(
			array(
				'name'          => esc_html__( 'Sidebar', 'activello' ),
				'id'            => 'sidebar-1',
				'before_widget' => '<aside id="%1$s" class="widget %2$s">',
				'after_widget'  => '</aside>',
				'before_title'  => '<h3 class="widget-title">',
				'after_title'   => '</h3>',
			)
		);

		register_widget( 'Activello_Social_Widget' );
		register_widget( 'Activello_Recent_Posts' );
		register_widget( 'Activello_Categories' );
	}
}
add_action( 'widgets_init', 'activello_widgets_init' );


/* --------------------------------------------------------------
		Theme Widgets
-------------------------------------------------------------- */
require_once get_template_directory() . '/inc/widgets/class-activello-categories.php';
require_once get_template_directory() . '/inc/widgets/class-activello-social-widget.php';
require_once get_template_directory() . '/inc/widgets/class-activello-recent-posts.php';

/**
 * This function removes inline styles set by WordPress gallery.
 */
if ( ! function_exists( 'activello_remove_gallery_css' ) ) {
	function activello_remove_gallery_css( $css ) {
		return preg_replace( "#<style type='text/css'>(.*?)</style>#s", '', $css );
	}
}

add_filter( 'gallery_style', 'activello_remove_gallery_css' );

/**
 * Enqueue scripts and styles.
 */
if ( ! function_exists( 'activello_scripts' ) ) {
	function activello_scripts() {

		$template_uri = get_template_directory_uri();

		// Whether the front-page slider is showing; used to gate its CSS and JS.
		$slider_active = ( is_home() || is_front_page() ) && ! is_page_template( 'page-journal.php' ) && (bool) get_theme_mod( 'activello_featured_hide' );

		// Add Bootstrap default CSS
		wp_enqueue_style( 'activello-bootstrap', $template_uri . '/assets/css/bootstrap.min.css', array(), '3.4.1-1' );

		// Add Font Awesome stylesheet
		wp_enqueue_style( 'activello-icons', $template_uri . '/assets/css/font-awesome.min.css', array(), '7.3.1-1' );

		// Add Google Fonts
		wp_enqueue_style( 'activello-fonts', $template_uri . '/assets/css/google-fonts.css', array(), ACTIVELLO_VERSION );

		// Add slider CSS only if is front page and slider is enabled
		if ( $slider_active ) {
			wp_enqueue_style( 'activello-flexslider-css', $template_uri . '/assets/css/flexslider.css', array(), ACTIVELLO_VERSION );
		}

		// Add main theme stylesheet
		wp_enqueue_style( 'activello-style', get_stylesheet_uri(), array(), ACTIVELLO_VERSION );

		/*
		 * Bootstrap's JS needs jQuery, but it belongs in the footer: it binds its
		 * data-api handlers on ready, so nothing is lost by not blocking the head.
		 */
		/*
		 * Restores the jQuery utilities jQuery 4 removed and Bootstrap 3 and
		 * FlexSlider still call. A guarded no-op on jQuery 3.
		 */
		wp_register_script( 'activello-jquery-compat', $template_uri . '/assets/js/jquery-compat.js', array( 'jquery' ), ACTIVELLO_VERSION, true );

		wp_enqueue_script( 'activello-bootstrapjs', $template_uri . '/assets/js/vendor/bootstrap.min.js', array( 'jquery', 'activello-jquery-compat' ), '3.4.1-activello.2', true );

		// Slider JS, registered here; activello_featured_slider() enqueues both
		// handles only when it actually renders the slider.
		wp_register_script( 'activello-flexslider-js', $template_uri . '/assets/js/vendor/flexslider.min.js', array( 'jquery', 'activello-jquery-compat' ), '2.7.0', true );
		wp_register_script( 'activello-flexslider', $template_uri . '/assets/js/flexslider-custom.js', array( 'jquery', 'activello-flexslider-js' ), ACTIVELLO_VERSION, true );
		wp_localize_script(
			'activello-flexslider',
			'activelloSlider',
			array(
				'prev'  => __( 'Previous slide', 'activello' ),
				'next'  => __( 'Next slide', 'activello' ),
				'pause' => __( 'Pause slideshow', 'activello' ),
				'play'  => __( 'Play slideshow', 'activello' ),
				/* translators: %d: Slide number. */
				'slide' => __( 'Go to slide %d', 'activello' ),
			)
		);

		// Main theme related functions -- plain JS, no jQuery dependency.
		wp_enqueue_script( 'activello-functions', $template_uri . '/assets/js/functions.js', array(), ACTIVELLO_VERSION, true );

		// Threaded comments
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'activello_scripts' );

/**
 * Swap the no-js class for js on <html> as early as possible.
 *
 * Printed inline at wp_head priority 0 -- before the stylesheets print -- so it
 * runs ahead of first paint and the no-JS styling never flashes. Hooked rather
 * than hardcoded in header.php so child themes and plugins can remove it.
 */
function activello_no_js_class_swap() {
	echo "<script>document.documentElement.className = document.documentElement.className.replace( 'no-js', 'js' );</script>\n";
}
add_action( 'wp_head', 'activello_no_js_class_swap', 0 );

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Custom functions that act independently of the theme templates.
 */
require get_template_directory() . '/inc/extras.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
require get_template_directory() . '/inc/jetpack.php';

/**
 * Block editor sizing.
 */
require get_template_directory() . '/inc/block-editor.php';
require get_template_directory() . '/inc/journal.php';

/**
 * Load custom nav walker
 */
require get_template_directory() . '/inc/class-activello-wp-bootstrap-navwalker.php';

/**
 * Load custom metabox
 */
require get_template_directory() . '/inc/metaboxes.php';

/**
 * Social Nav Menu
 */
require get_template_directory() . '/inc/socialnav.php';

/**
 * Populate the option-list globals.
 *
 * Runs on init, not at parse time or on after_setup_theme: translating these
 * labels any earlier triggers WordPress 6.7+'s _load_textdomain_just_in_time
 * notice on every request. Everything that reads them (Customizer, metaboxes,
 * templates) runs on init or later.
 */
function activello_setup_globals() {
	// Unprefixed, but child themes and the Customizer have read these names since 1.0.
	global $site_layout, $header_show;
	$site_layout = array( // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- see above.
		'pull-right' => esc_html__( 'Left Sidebar', 'activello' ),
		'side-right' => esc_html__( 'Right Sidebar', 'activello' ),
		'no-sidebar' => esc_html__( 'No Sidebar', 'activello' ),
		'full-width' => esc_html__( 'Full Width', 'activello' ),
	);
	$header_show = array( // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- see above.
		'logo-only'  => __( 'Logo Only', 'activello' ),
		'logo-text'  => __( 'Logo + Tagline', 'activello' ),
		'title-only' => __( 'Title Only', 'activello' ),
		'title-text' => __( 'Title + Tagline', 'activello' ),
	);
}
add_action( 'init', 'activello_setup_globals' );

if ( ! function_exists( 'activello_get_single_category' ) ) :
	/* Get Single Post Category */
	function activello_get_single_category( $post_id ) {

		if ( ! $post_id ) {
			return '';
		}

		$post_categories   = wp_get_post_categories( $post_id );
		$show_one_category = get_theme_mod( 'activello_categories', 0 );

		if ( ! empty( $post_categories ) ) {
			if ( ! $show_one_category && count( $post_categories ) > 1 ) {
				$extra_categories      = array_slice( $post_categories, 1, count( $post_categories ) - 1, true );
				$extra_categories_args = array(
					'echo'       => 0,
					'title_li'   => '',
					'show_count' => 0,
					'include'    => $extra_categories,
				);
				$html                  = '<div class="activello-categories">';
				$html                 .= '<ul class="single-category">' . wp_list_categories( 'echo=0&title_li=&show_count=0&include=' . $post_categories[0] ) . '<li class="show-more-categories">...<ul class="subcategories">' . wp_list_categories( $extra_categories_args ) . '</ul></li></ul>';
				$html                 .= '</div>';
				return $html;
			} else {
				return '<ul class="single-category">' . wp_list_categories( 'echo=0&title_li=&show_count=0&include=' . $post_categories[0] ) . '</ul>';
			}
		}
		return '';
	}
endif;

if ( ! function_exists( 'activello_woo_setup' ) ) :
	/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
	function activello_woo_setup() {
		/*
		 * Enable support for WooCemmerce.
		*/
		add_theme_support( 'woocommerce' );

			/*
			* Enable support for WooCemmerce Lightbox & Zoom.
		 */
			add_theme_support( 'wc-product-gallery-zoom' );
			add_theme_support( 'wc-product-gallery-lightbox' );
			add_theme_support( 'wc-product-gallery-slider' );
	}
endif; // activello_woo_setup
add_action( 'after_setup_theme', 'activello_woo_setup' );

/*
 * Function to modify search template for header
 */
if ( ! function_exists( 'activello_header_search_filter' ) ) {
	/**
	 * The header's compact search form.
	 *
	 * @param string $form Core's search form, replaced.
	 * @return string
	 */
	function activello_header_search_filter( $form ) {
		$field = wp_unique_id( 'activello-header-search-' );

		/*
		 * A real label for the field and a name for the icon-only button: the
		 * field had only a placeholder and the button no text at all. The
		 * button no longer reuses id="searchsubmit", which the sidebar search
		 * form and the password form printed as well.
		 */
		$form = '<search><form action="' . esc_url( home_url( '/' ) ) . '" method="get">'
			. '<label for="' . esc_attr( $field ) . '" class="screen-reader-text">' . esc_html__( 'Search for:', 'activello' ) . '</label>'
			. '<input type="text" id="' . esc_attr( $field ) . '" name="s" value="' . esc_attr( get_search_query( false ) ) . '" placeholder="' . esc_attr_x( 'Search', 'search placeholder', 'activello' ) . '">'
			. '<button type="submit" class="header-search-icon"><i class="fa-solid fa-search" aria-hidden="true"></i><span class="screen-reader-text">' . esc_html_x( 'Search', 'submit button', 'activello' ) . '</span></button>'
			. '</form></search>';
		return $form;
	}
}

/**
 * Customizer toggle control (replaces the removed Epsilon framework).
 */
require get_template_directory() . '/inc/class-activello-customize-toggle-control.php';

// Add welcome screen - moved to init hook
function activello_welcome_screen_setup() {
	require get_template_directory() . '/inc/welcome-screen/welcome-page-setup.php';
}
add_action( 'init', 'activello_welcome_screen_setup', 20 );


/**
 * Editor and markup support this theme predates.
 */
if ( ! function_exists( 'activello_modern_supports' ) ) {
	function activello_modern_supports() {
		add_theme_support( 'editor-styles' );
	}
	add_action( 'after_setup_theme', 'activello_modern_supports', 20 );
}
