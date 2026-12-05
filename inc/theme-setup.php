<?php
/**
 * Theme setup and asset enqueueing.
 *
 * @package Custom_Theme
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Set up theme supports and navigation menus.
 */
function custom_theme_setup()
{
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('custom-logo');
	add_theme_support('automatic-feed-links');
	add_theme_support('responsive-embeds');
	add_theme_support('align-wide');
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	register_nav_menus(
		array(
			'primary' => __('Primary Menu', 'custom-theme'),
			'footer' => __('Footer Menu', 'custom-theme'),
		)
	);
}
add_action('after_setup_theme', 'custom_theme_setup');

/**
 * Enqueue theme scripts and styles.
 *
 * @since 1.0.0
 */
function custom_theme_enqueue_assets()
{
	$theme_dir = get_template_directory();
	$theme_uri = get_template_directory_uri();

	// Google Fonts — Roboto & Questrial.
	wp_enqueue_style(
		'google-fonts-roboto-questrial',
		'https://fonts.googleapis.com/css2?family=Questrial&family=Roboto:ital,wght@0,400;0,700;1,400;1,700&display=swap',
		array(),
		'1.0'
	);

	// Font Awesome icons.
	wp_enqueue_style(
		'font-awesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
		array(),
		'6.5.1'
	);

	// Main theme CSS.
	if (file_exists($theme_dir . '/assets/css/main.css')) {
		wp_enqueue_style(
			'custom-theme-main',
			$theme_uri . '/assets/css/main.css',
			array(),
			filemtime($theme_dir . '/assets/css/main.css')
		);
	}

	// Main theme JS.
	if (file_exists($theme_dir . '/assets/js/main.js')) {
		wp_enqueue_script(
			'custom-theme-main',
			$theme_uri . '/assets/js/main.js',
			array(),
			filemtime($theme_dir . '/assets/js/main.js'),
			true
		);
	}

	// Dynamic enqueue for all section CSS files.
	$css_sections_dir = $theme_dir . '/assets/css/sections/';
	if ( is_dir( $css_sections_dir ) ) {
		$css_files = glob( $css_sections_dir . '*.css' );
		if ( $css_files ) {
			foreach ( $css_files as $file ) {
				$basename = basename( $file, '.css' );
				wp_register_style(
					'custom-theme-' . $basename,
					$theme_uri . '/assets/css/sections/' . basename( $file ),
					array( 'custom-theme-main' ),
					filemtime( $file )
				);
			}
		}
	}

	// Dynamic enqueue for all section JS files.
	$js_sections_dir = $theme_dir . '/assets/js/sections/';
	if ( is_dir( $js_sections_dir ) ) {
		$js_files = glob( $js_sections_dir . '*.js' );
		if ( $js_files ) {
			foreach ( $js_files as $file ) {
				$basename = basename( $file, '.js' );
				wp_register_script(
					'custom-theme-' . $basename,
					$theme_uri . '/assets/js/sections/' . basename( $file ),
					array( 'custom-theme-main' ),
					filemtime( $file ),
					true
				);
			}
		}
	}

	// Redesign layer: loads after all section styles so it can refine them.
	if ( file_exists( $theme_dir . '/assets/css/redesign.css' ) ) {
		wp_enqueue_style(
			'custom-theme-redesign',
			$theme_uri . '/assets/css/redesign.css',
			array( 'custom-theme-main', 'custom-theme-hero-banner' ),
			filemtime( $theme_dir . '/assets/css/redesign.css' )
		);
	}

	// Always enqueue global section styles/scripts
	wp_enqueue_style( 'custom-theme-header' );
	wp_enqueue_style( 'custom-theme-footer' );
	wp_enqueue_script( 'custom-theme-header' );

	// Sarathi AI Concierge Chatbot Assets
	wp_enqueue_style(
		'sarathi-chatbot-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap',
		array(),
		null
	);

	if ( file_exists( $theme_dir . '/assets/css/sarathi-chatbot.css' ) ) {
		wp_enqueue_style(
			'sarathi-chatbot-style',
			$theme_uri . '/assets/css/sarathi-chatbot.css',
			array(),
			filemtime( $theme_dir . '/assets/css/sarathi-chatbot.css' )
		);
	}

	if ( file_exists( $theme_dir . '/assets/js/sarathi-chatbot.js' ) ) {
		wp_enqueue_script(
			'sarathi-chatbot-script',
			$theme_uri . '/assets/js/sarathi-chatbot.js',
			array(),
			filemtime( $theme_dir . '/assets/js/sarathi-chatbot.js' ),
			true
		);
		wp_localize_script(
			'sarathi-chatbot-script',
			'SARATHI_CHATBOT_SETTINGS',
			array(
				'themeUri'       => $theme_uri,
				'siteUrl'        => home_url(),
				'chatWebhookUrl' => 'https://n8n.srv1178467.hstgr.cloud/webhook/sal-ai-chat',
				'leadWebhookUrl' => 'https://n8n.srv1178467.hstgr.cloud/webhook/sal-lead-cap',
			)
		);
	}
}
add_action('wp_enqueue_scripts', 'custom_theme_enqueue_assets');

/**
 * Configure 8 posts per page for main Blog Archive queries.
 *
 * @param WP_Query $query Main query object.
 */
function custom_theme_blog_query_limit( $query ) {
	if ( ! is_admin() && $query->is_main_query() ) {
		if ( $query->is_home() || $query->is_category() || $query->is_tag() || ( $query->is_archive() && ! $query->is_post_type_archive( 'training' ) ) ) {
			$query->set( 'posts_per_page', 8 );
		}
	}
}
add_action( 'pre_get_posts', 'custom_theme_blog_query_limit' );


/**
 * Performance: drop the emoji detection script/styles (unused by the design) and
 * preconnect to the third-party hosts the theme already loads from.
 */
function custom_theme_disable_emoji() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'custom_theme_disable_emoji' );

/**
 * Add preconnect resource hints for fonts and icon CDN.
 *
 * @param array  $urls          URLs to print.
 * @param string $relation_type Relation type.
 * @return array
 */
function custom_theme_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
		$urls[] = 'https://cdnjs.cloudflare.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'custom_theme_resource_hints', 10, 2 );

/**
 * Favicon fallback: use the brand logo when no Site Icon is set in Appearance > Customize.
 */
function custom_theme_favicon_fallback() {
	if ( has_site_icon() ) {
		return;
	}
	printf(
		'<link rel="icon" type="image/webp" href="%s" />' . "\n",
		esc_url( get_template_directory_uri() . '/assets/images/sarathi-logo-256.webp' )
	);
}
add_action( 'wp_head', 'custom_theme_favicon_fallback', 5 );

/**
 * Official social profiles (single source of truth; used by the footer, contact card and Instagram sections).
 * Change them here or with the `sarathi_social_urls` filter.
 *
 * @return array<string,string>
 */
function custom_theme_social_urls() {
	return apply_filters(
		'sarathi_social_urls',
		array(
			'linkedin'  => 'https://www.linkedin.com/company/sarathi-ai-labs/',
			'instagram' => 'https://www.instagram.com/sarathiailabs',
			'youtube'   => 'https://www.youtube.com/@vaibhav_arde',
		)
	);
}

/**
 * Footer-style list of social links: LinkedIn, Instagram, YouTube (+ contact email).
 *
 * @return array<int,array<string,string>>
 */
function custom_theme_social_links() {
	$urls = custom_theme_social_urls();
	return array(
		array( 'name' => 'LinkedIn', 'url' => $urls['linkedin'] ),
		array( 'name' => 'Instagram', 'url' => $urls['instagram'] ),
		array( 'name' => 'YouTube', 'url' => $urls['youtube'] ),
		array( 'name' => 'Email', 'url' => 'mailto:support@sarathiailabs.com' ),
	);
}

/**
 * Instagram call-to-action: always points at the official profile; keeps an editor-supplied label/target.
 *
 * @param mixed $cta ACF link array or empty.
 * @return array<string,string>
 */
function custom_theme_instagram_cta( $cta ) {
	$urls = custom_theme_social_urls();
	$cta  = is_array( $cta ) ? $cta : array();
	return array(
		'url'    => $urls['instagram'],
		'title'  => ! empty( $cta['title'] ) ? $cta['title'] : __( 'View on Instagram', 'custom-theme' ),
		'target' => '_blank',
	);
}

/**
 * Motion layer: tiny inline flag (no flash of hidden content), stylesheet and script.
 * The flag is skipped for visitors who prefer reduced motion, and removed again after 4 s if animations.js never loads,
 * so content can never stay hidden.
 */
function custom_theme_animation_flag() {
	echo "<script>(function(d){if(window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches){return;}d.classList.add('sal-js');window.__salFail=setTimeout(function(){d.classList.remove('sal-js');},4000);})(document.documentElement);</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'custom_theme_animation_flag', 1 );

/**
 * Enqueue the motion layer after every other theme style so it can refine them.
 */
function custom_theme_enqueue_animations() {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	if ( file_exists( $dir . '/assets/css/animations.css' ) ) {
		wp_enqueue_style( 'custom-theme-animations', $uri . '/assets/css/animations.css', array( 'custom-theme-redesign' ), filemtime( $dir . '/assets/css/animations.css' ) );
	}
	if ( file_exists( $dir . '/assets/css/3d.css' ) ) {
		wp_enqueue_style( 'custom-theme-3d', $uri . '/assets/css/3d.css', array( 'custom-theme-animations' ), filemtime( $dir . '/assets/css/3d.css' ) );
	}
	if ( file_exists( $dir . '/assets/js/animations.js' ) ) {
		wp_enqueue_script(
			'custom-theme-animations',
			$uri . '/assets/js/animations.js',
			array(),
			filemtime( $dir . '/assets/js/animations.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'custom_theme_enqueue_animations', 30 );

/** Home hero scene slider (only loaded on the front page). */
function custom_theme_enqueue_hero_slides() {
	$file = get_template_directory() . '/assets/js/hero-slides.js';
	if ( is_front_page() && file_exists( $file ) ) {
		wp_enqueue_script( 'custom-theme-hero-slides', get_template_directory_uri() . '/assets/js/hero-slides.js', array(), filemtime( $file ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
}
add_action( 'wp_enqueue_scripts', 'custom_theme_enqueue_hero_slides', 31 );
