<?php
/**
 * Twenty Twenty-Five functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_Five
 * @since Twenty Twenty-Five 1.0
 */

if ( ! function_exists( 'twentytwentyfive_post_format_setup' ) ) :
	function twentytwentyfive_post_format_setup() {
		add_theme_support( 'post-formats', array( 'aside', 'audio', 'chat', 'gallery', 'image', 'link', 'quote', 'status', 'video' ) );
	}
endif;
add_action( 'after_setup_theme', 'twentytwentyfive_post_format_setup' );

if ( ! function_exists( 'twentytwentyfive_editor_style' ) ) :
	function twentytwentyfive_editor_style() {
		add_editor_style( 'assets/css/editor-style.css' );
	}
endif;
add_action( 'after_setup_theme', 'twentytwentyfive_editor_style' );

if ( ! function_exists( 'twentytwentyfive_enqueue_styles' ) ) :
	function twentytwentyfive_enqueue_styles() {
		wp_enqueue_style( 'twentytwentyfive-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
		wp_style_add_data( 'twentytwentyfive-style', 'rtl', 'replace' );
		wp_enqueue_style( 'twentytwentyfive-fonts', get_template_directory_uri() . '/assets/css/custom-fonts.css', array(), wp_get_theme()->get( 'Version' ) );
	}
endif;
add_action( 'wp_enqueue_scripts', 'twentytwentyfive_enqueue_styles' );

if ( ! function_exists( 'twentytwentyfive_preload_fonts' ) ) :
	function twentytwentyfive_preload_fonts() {
		$fonts_url = get_template_directory_uri() . '/assets/fonts/manrope/Manrope-VariableFont_wght.woff2';
		echo '<link rel="preload" as="font" href="' . esc_url( $fonts_url ) . '" crossorigin>';
	}
endif;
add_action( 'wp_head', 'twentytwentyfive_preload_fonts' );

add_filter( 'wp_theme_json_data_user', 'twentytwentyfive_add_theme_json' );

if ( ! function_exists( 'twentytwentyfive_add_theme_json' ) ) :
	function twentytwentyfive_add_theme_json( $theme_json ) {
		$theme_json_data = array(
			'version' => 2,
			'settings' => array(
				'blocks' => array(
					'core/comment-author-avatar' => array(
						'spacing' => array(
							'margin' => array(
								'top' => '0.05em',
								'bottom' => '0',
							),
						),
					),
					'core/pullquote' => array(
						'spacing' => array(
							'padding' => array(
								'top' => 'var:preset|spacing|60',
								'right' => 'var:preset|spacing|60',
								'bottom' => 'var:preset|spacing|60',
								'left' => 'var:preset|spacing|60',
							),
						),
					),
				),
			),
		);
		return $theme_json->update_with( $theme_json_data );
	}
endif;

if ( ! function_exists( 'twentytwentyfive_register_block_styles' ) ) :
	function twentytwentyfive_register_block_styles() {
		register_block_style(
			'core/list',
			array(
				'name'  => 'checkmark-list',
				'label' => __( 'Checkmark', 'twentytwentyfive' ),
			)
		);
		register_block_style(
			'core/list',
			array(
				'name'  => 'numbered-list',
				'label' => __( 'Numbered', 'twentytwentyfive' ),
			)
		);
	}
endif;
add_action( 'init', 'twentytwentyfive_register_block_styles' );

if ( ! function_exists( 'twentytwentyfive_register_block_patterns' ) ) :
	function twentytwentyfive_register_block_patterns() {
		register_block_pattern(
			'twentytwentyfive/grid',
			array(
				'title'       => __( 'Grid', 'twentytwentyfive' ),
				'categories'  => array( 'columns' ),
				'blockTypes'  => array( 'core/group' ),
				'viewportWidth' => 1400,
				'content'     => '<!-- wp:group {"align":"full","layout":{"type":"default"}} --><div class="wp-block-group alignfull"><!-- wp:columns {"align":"wide"} --><div class="wp-block-columns alignwide"><!-- wp:column --><div class="wp-block-column"></div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column"></div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column"></div><!-- /wp:column --></div><!-- /wp:columns --></div><!-- /wp:group -->',
			)
		);
	}
endif;
add_action( 'init', 'twentytwentyfive_register_block_patterns' );

if ( ! function_exists( 'twentytwentyfive_register_block_bindings' ) ) :
	function twentytwentyfive_register_block_bindings() {
		register_block_bindings_source(
			'twentytwentyfive/format',
			array(
				'label'              => _x( 'Post format name', 'Label for the block binding placeholder in the editor', 'twentytwentyfive' ),
				'get_value_callback' => 'twentytwentyfive_format_binding',
			)
		);
	}
endif;
add_action( 'init', 'twentytwentyfive_register_block_bindings' );

if ( ! function_exists( 'twentytwentyfive_format_binding' ) ) :
	function twentytwentyfive_format_binding() {
		$post_format_slug = get_post_format();
		if ( $post_format_slug && 'standard' !== $post_format_slug ) {
			return get_post_format_string( $post_format_slug );
		}
	}
endif;

// Custom CSS for fixed navbar on Crochet Blue
add_action( 'wp_enqueue_scripts', function() {
    $css = '.mi-menu-fijo {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    z-index: 99999 !important;
    box-sizing: border-box !important;
    background-color: #0f3a8a !important;
    padding-left: 0 !important;
    padding-right: 0 !important;
    max-width: 100% !important;
}
.mi-menu-fijo.alignwide {
    max-width: 100% !important;
    width: 100% !important;
    padding-left: 2rem !important;
    padding-right: 2rem !important;
}
.mi-menu-fijo .wp-block-navigation {
    gap: 1.5rem !important;
}
.mi-menu-fijo .wp-block-navigation .wp-block-navigation__container {
    gap: 1.5rem !important;
}
.mi-menu-fijo .wp-block-navigation a {
    padding: 0.5rem 0.75rem !important;
}
@media (max-width: 768px) {
    .mi-menu-fijo.alignwide {
        padding-left: 1rem !important;
        padding-right: 1rem !important;
    }
}
/* Text contrast safety - force pure black */
.has-contrast-color {
    color: #000000 !important;
}
/* Site title white in navbar */
.mi-menu-fijo .wp-block-site-title,
.mi-menu-fijo .wp-block-site-title a {
    color: #ffffff !important;
}

/* Page 57 heading fix */
.page-id-57 h3.wp-block-heading.has-contrast-color {
    color: #000000 !important;
}

/* Text contrast safety */
.has-accent-1-background-color {
    color: var(--wp--preset--color--contrast);
}
.wp-block-group.has-accent-3-background-color,
.wp-block-group.is-style-section-4 {
    color: var(--wp--preset--color--base) !important;
}
/* Body background: light blue */
body {
    background-color: #C5DFF5 !important;
    background-image: none !important;
}
/* Default group background: light blue (use :where for low specificity) */
:where(.wp-block-group) {
    background-color: #C5DFF5;
}
/* Remove all stripes from content component */
.wp-block-post-content,
.entry-content {
    padding-top: 5rem !important;
    padding-bottom: 0 !important;
    margin-top: 0 !important;
    margin-bottom: 0 !important;
    background-color: #C5DFF5 !important;
}
.wp-block-post-content > *,
.entry-content > * {
    margin-top: 0 !important;
    margin-bottom: 0 !important;
}
.wp-block-cover.alignfull {
    margin-top: 0 !important;
    margin-bottom: 0 !important;
}
.wp-block-template-part {
    margin-top: 0 !important;
    margin-bottom: 0 !important;
    padding-top: 0 !important;
    padding-bottom: 0 !important;
}
/* Force black on CONOCE mark on home */
.home .has-accent-1-background-color mark.has-inline-color.has-base-color {
    color: #000000 !important;
}
/* Keep CROCHET BLUE white on hero */
.home .has-custom-css mark.has-inline-color.has-base-color {
    color: #ffffff !important;
}
/* Fix home hero to account for fixed navbar */
.home .entry-content {
    padding-top: 7rem !important;
}
@media (min-width: 1024px) {
    .home .entry-content {
        padding-top: 5rem !important;
    }
}
.home .wp-block-cover.alignfull {
    min-height: calc(100vh - 5rem) !important;
}
/* Premium: smooth transitions on everything interactive */
a, .wp-block-button__link, .wp-block-navigation-item__content,
.wp-block-social-link-anchor, button {
    transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94) !important;
}
/* Premium: button hover effect */
.wp-block-button__link {
    position: relative !important;
    overflow: hidden !important;
}
.wp-block-button__link:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 20px rgba(15, 58, 138, 0.4) !important;
}
.wp-block-button__link:active {
    transform: translateY(0) !important;
}
/* Premium: navigation link hover */
.wp-block-navigation-item__content:hover {
    opacity: 0.85 !important;
    text-shadow: 0 0 8px rgba(255,255,255,0.3) !important;
}
.wp-block-navigation-item__content::after {
    content: "" !important;
    display: block !important;
    width: 0 !important;
    height: 2px !important;
    background: currentColor !important;
    transition: width 0.3s ease !important;
    margin-top: 2px !important;
}
.wp-block-navigation-item__content:hover::after {
    width: 100% !important;
}
/* Premium: social link hover */
.wp-block-social-link:hover {
    transform: translateY(-3px) scale(1.1) !important;
    filter: brightness(1.2) !important;
}
/* Premium: heading subtle animation */
h1, h2, h3, h4, h5, h6 {
    transition: letter-spacing 0.3s ease, opacity 0.3s ease !important;
}
h1:hover, h2:hover, h3:hover, h4:hover, h5:hover, h6:hover {
    letter-spacing: 0.02em !important;
}
/* Premium: image hover effect */
figure.wp-block-image, .wp-block-cover {
    transition: filter 0.4s ease !important;
}
figure.wp-block-image:hover {
    filter: brightness(1.05) !important;
}
/* Premium: gallery items hover */
.wp-block-gallery figure:hover {
    transform: scale(1.02) !important;
    z-index: 2 !important;
}
/* Premium: section transitions for a polished look */
.is-style-default, .is-style-section-3, .is-style-section-4 {
    transition: box-shadow 0.3s ease !important;
}
/* Premium: site title subtle effect */
.wp-block-site-title a:hover {
    opacity: 0.85 !important;
    letter-spacing: 0.03em !important;
}
/* Premium: paragraph text selection styling */
/* More bottom space for social icons */
.page-id-57 .wp-block-social-links {
    margin-bottom: 4rem !important;
}
/* Vertical spacing for page 57 header groups */
.page-id-57 .entry-content > .wp-block-group.has-accent-1-background-color {
    padding-top: 2rem !important;
    padding-bottom: 1rem !important;
}
.page-id-57 .entry-content > .wp-block-group.has-accent-1-background-color .wp-block-group {
    padding-top: 1rem !important;
    padding-bottom: 1rem !important;
}
/* No stripes between sections on page 57 */
.page-id-57 h1.wp-block-heading.has-accent-3-background-color {
    margin-top: 0 !important;
    padding-top: 1.5rem !important;
    padding-bottom: 1.5rem !important;
    width: auto !important;
    max-width: none !important;
    margin-left: calc(-50vw + 50%) !important;
    margin-right: calc(-50vw + 50%) !important;
    padding-left: calc(50vw - 50%) !important;
    padding-right: calc(50vw - 50%) !important;
}
.page-id-57 .wp-block-columns {
    margin-top: 0 !important;
}
/* Make social icons round */
.wp-block-social-links.is-style-pill-shape .wp-block-social-link {
    width: 3.5rem !important;
    height: 3.5rem !important;
    border-radius: 50% !important;
    overflow: hidden !important;
    padding: 0 !important;
}
.wp-block-social-links.is-style-pill-shape .wp-block-social-link a {
    border-radius: 50% !important;
    padding: 0 !important;
    width: 100% !important;
    height: 100% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    box-sizing: border-box !important;
}
.wp-block-social-links.is-style-pill-shape .wp-block-social-link a svg {
    width: 2rem !important;
    height: 2rem !important;
}
::selection {
    background-color: #C5DFF5 !important;
    color: #191919 !important;
}
/* Floating WhatsApp button */
.whatsapp-float {
    position: fixed;
    bottom: 1.5rem;
    right: 1.5rem;
    z-index: 99999;
    background-color: #25d366;
    color: #fff;
    width: 3.5rem;
    height: 3.5rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    transition: transform 0.2s, box-shadow 0.2s;
    text-decoration: none;
}
.whatsapp-float:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 16px rgba(0,0,0,0.4);
    color: #fff;
}
.whatsapp-float svg {
    width: 1.75rem;
    height: 1.75rem;
    fill: #fff;
}
@media (max-width: 768px) {
    .whatsapp-float {
        width: 3rem;
        height: 3rem;
        bottom: 1rem;
        right: 1rem;
    }
    .whatsapp-float svg {
        width: 1.5rem;
        height: 1.5rem;
    }
}';
    wp_add_inline_style( 'twentytwentyfive-style', $css );
} );

// Floating WhatsApp button
add_action( 'wp_footer', function() {
    ?>
    <a href="https://api.whatsapp.com/qr/TR7DLY6LTHMEP1?autoload=1&app_absent=0" target="_blank" rel="noopener noreferrer" class="whatsapp-float" aria-label="WhatsApp">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
    </a>
    <?php
} );

// Force black color in editor too
add_action( 'admin_enqueue_scripts', function() {
    wp_add_inline_style( 'wp-block-library', '.has-contrast-color{color:#000000!important}' );
} );
add_action( 'enqueue_block_editor_assets', function() {
    wp_add_inline_style( 'wp-block-library', '.has-contrast-color{color:#000000!important}' );
} );
