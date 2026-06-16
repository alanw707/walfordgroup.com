<?php
/**
 * Walford Group theme functions.
 *
 * @package WalfordGroup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the placeholder inquiry URL until public contact details are ready.
 */
function walfordgroup_get_inquiry_url(): string {
	return (string) apply_filters( 'walfordgroup_inquiry_url', home_url( '/contact/' ) );
}

/**
 * Return the public inquiry email address.
 */
function walfordgroup_get_contact_email(): string {
	return (string) apply_filters( 'walfordgroup_contact_email', 'sandra@walfordgroup.com' );
}

/**
 * Return the configured WPForms form ID, if available.
 */
function walfordgroup_get_wpforms_id(): string {
	return (string) absint( apply_filters( 'walfordgroup_wpforms_id', get_theme_mod( 'walfordgroup_wpforms_id', '' ) ) );
}

/**
 * Return the contact mailto URL used as a fallback conversion path.
 */
function walfordgroup_get_contact_mailto(): string {
	$email = walfordgroup_get_contact_email();

	if ( '' === $email ) {
		return walfordgroup_get_inquiry_url();
	}

	return 'mailto:' . sanitize_email( $email ) . '?subject=' . rawurlencode( 'Walford Group Event Inquiry' );
}

/**
 * Render the event inquiry form. Uses WPForms when configured, with email fallback.
 */
function walfordgroup_render_inquiry_form(): string {
	$wpforms_id = walfordgroup_get_wpforms_id();

	if ( '0' !== $wpforms_id && shortcode_exists( 'wpforms' ) ) {
		return do_shortcode( sprintf( '[wpforms id="%d" title="false"]', absint( $wpforms_id ) ) );
	}

	$email = walfordgroup_get_contact_email();
	ob_start();
	?>
	<div class="wg-contact-fallback" aria-labelledby="wg-contact-fallback-title">
		<p class="wg-kicker">Inquiry form</p>
		<h2 id="wg-contact-fallback-title" class="wp-block-heading">Event inquiries are open.</h2>
		<p class="wg-lede">Send your event details by email and Walford Group will follow up directly.</p>
		<?php if ( '' !== $email ) : ?>
			<p><a class="wg-contact-email" href="<?php echo esc_url( walfordgroup_get_contact_mailto() ); ?>"><?php echo esc_html( $email ); ?></a></p>
		<?php endif; ?>
		<?php if ( current_user_can( 'manage_options' ) ) : ?>
			<p class="has-sm-font-size">Admin note: install WPForms Lite, create the Event Inquiry form, then set the form ID with the <code>walfordgroup_wpforms_id</code> filter or <code>walfordgroup_wpforms_id</code> theme mod.</p>
		<?php endif; ?>
	</div>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'walfordgroup_inquiry_form', 'walfordgroup_render_inquiry_form' );

/**
 * Return the Instagram social profile URL.
 */
function walfordgroup_get_instagram_url(): string {
	return (string) apply_filters( 'walfordgroup_instagram_url', 'https://www.instagram.com/walfordgroup/' );
}

/**
 * Return the Facebook social profile URL.
 */
function walfordgroup_get_facebook_url(): string {
	return (string) apply_filters( 'walfordgroup_facebook_url', 'https://www.facebook.com/WalfordGroup/' );
}

/**
 * Theme setup.
 */
function walfordgroup_setup(): void {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_editor_style( 'assets/css/theme.css' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'walfordgroup' ),
			'footer'  => __( 'Footer Navigation', 'walfordgroup' ),
		)
	);
}
add_action( 'after_setup_theme', 'walfordgroup_setup' );

/**
 * Enqueue frontend assets.
 */
function walfordgroup_enqueue_assets(): void {
	$theme_version = wp_get_theme()->get( 'Version' );
	$css_path      = get_theme_file_path( 'assets/css/theme.css' );

	wp_enqueue_style(
		'walfordgroup-theme',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array(),
		file_exists( $css_path ) ? (string) filemtime( $css_path ) : $theme_version
	);
}
add_action( 'wp_enqueue_scripts', 'walfordgroup_enqueue_assets' );

/**
 * Return a cache-busted theme asset URI.
 */
function walfordgroup_asset_uri( string $path ): string {
	$file_path = get_theme_file_path( $path );
	$version   = file_exists( $file_path ) ? (string) filemtime( $file_path ) : wp_get_theme()->get( 'Version' );

	return get_theme_file_uri( $path ) . '?v=' . rawurlencode( $version );
}

/**
 * Output favicon and touch icon links generated from the Walford Group logo.
 */
function walfordgroup_favicon_links(): void {
	$icons = array(
		array( 'rel' => 'icon', 'type' => 'image/png', 'sizes' => '32x32', 'path' => 'assets/img/favicon-32.png' ),
		array( 'rel' => 'icon', 'type' => 'image/png', 'sizes' => '192x192', 'path' => 'assets/img/favicon-192.png' ),
		array( 'rel' => 'apple-touch-icon', 'sizes' => '180x180', 'path' => 'assets/img/apple-touch-icon.png' ),
		array( 'rel' => 'shortcut icon', 'path' => 'assets/img/site-icon-512.png' ),
	);

	foreach ( $icons as $icon ) {
		printf(
			'<link rel="%1$s"%2$s%3$s href="%4$s">' . "\n",
			esc_attr( $icon['rel'] ),
			isset( $icon['type'] ) ? ' type="' . esc_attr( $icon['type'] ) . '"' : '',
			isset( $icon['sizes'] ) ? ' sizes="' . esc_attr( $icon['sizes'] ) . '"' : '',
			esc_url( walfordgroup_asset_uri( $icon['path'] ) )
		);
	}
}
add_action( 'wp_head', 'walfordgroup_favicon_links' );
add_action( 'admin_head', 'walfordgroup_favicon_links' );
add_action( 'login_head', 'walfordgroup_favicon_links' );

/**
 * Register custom block pattern category.
 */
function walfordgroup_register_pattern_categories(): void {
	register_block_pattern_category(
		'walfordgroup',
		array( 'label' => __( 'Walford Group', 'walfordgroup' ) )
	);
}
add_action( 'init', 'walfordgroup_register_pattern_categories' );

/**
 * Add stable slug-based body classes for page-specific styling.
 *
 * @param string[] $classes Existing body classes.
 * @return string[]
 */
function walfordgroup_body_classes( array $classes ): array {
	if ( is_page( 'about' ) ) {
		$classes[] = 'wg-page-about';
	}

	if ( is_page( 'services' ) ) {
		$classes[] = 'wg-page-services';
	}

	if ( is_page( 'contact' ) ) {
		$classes[] = 'wg-page-contact';
	}

	return $classes;
}
add_filter( 'body_class', 'walfordgroup_body_classes' );

/**
 * Improve excerpt length for post/archive templates.
 */
function walfordgroup_excerpt_length(): int {
	return 24;
}
add_filter( 'excerpt_length', 'walfordgroup_excerpt_length' );
