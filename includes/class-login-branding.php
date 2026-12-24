<?php
/**
 * Client branding on wp-login.php.
 *
 * @package SiteEssentials
 */

namespace Site_Essentials;

defined( 'ABSPATH' ) || exit;

/**
 * Replaces the WordPress logo with the site logo and applies the brand colors.
 */
class Login_Branding {

	/**
	 * Plugin options.
	 *
	 * @var Options
	 */
	private $options;

	/**
	 * Constructor.
	 *
	 * @param Options $options Plugin options.
	 */
	public function __construct( Options $options ) {
		$this->options = $options;
	}

	/**
	 * Hook into WordPress.
	 */
	public function register() {
		add_action( 'login_enqueue_scripts', array( $this, 'styles' ) );
		add_filter( 'login_headerurl', 'home_url' );
		add_filter( 'login_headertext', array( $this, 'site_name' ) );
	}

	/**
	 * Site name instead of "Powered by WordPress".
	 *
	 * @return string
	 */
	public function site_name() {
		return get_bloginfo( 'name' );
	}

	/**
	 * Logo set in the Customizer, or the site icon as a fallback.
	 *
	 * @return string
	 */
	private function logo_url() {
		$logo_id = (int) get_theme_mod( 'custom_logo' );
		$url     = $logo_id ? wp_get_attachment_image_url( $logo_id, 'medium' ) : '';

		if ( ! $url ) {
			$url = get_site_icon_url( 192 );
		}

		/**
		 * Filters the logo shown on the login screen.
		 *
		 * @param string $url Logo URL.
		 */
		return (string) apply_filters( 'site_essentials_login_logo', (string) $url );
	}

	/**
	 * Black or white, whichever has the higher WCAG contrast on the given color.
	 *
	 * @param string $hex Background color, #rgb or #rrggbb.
	 * @return string
	 */
	public static function readable_text_color( $hex ) {
		$hex = ltrim( $hex, '#' );
		if ( 3 === strlen( $hex ) ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}

		$luminance = 0;
		foreach ( array( 0.2126, 0.7152, 0.0722 ) as $i => $weight ) {
			$channel    = hexdec( substr( $hex, $i * 2, 2 ) ) / 255;
			$channel    = $channel <= 0.03928 ? $channel / 12.92 : pow( ( $channel + 0.055 ) / 1.055, 2.4 );
			$luminance += $weight * $channel;
		}

		return ( 1.05 / ( $luminance + 0.05 ) ) >= ( ( $luminance + 0.05 ) / 0.05 ) ? '#ffffff' : '#000000';
	}

	/**
	 * Print the login styles.
	 */
	public function styles() {
		$background = (string) $this->options->get( 'login_background' );
		$button     = (string) $this->options->get( 'login_button' );
		$logo       = $this->logo_url();

		$css = sprintf(
			'body.login{background:%1$s}
			.login #nav a,.login #backtoblog a,.login .privacy-policy-page-link a{color:%2$s}
			.login .button-primary{background:%3$s;border-color:%3$s;color:%4$s}
			.login .button-primary:hover,.login .button-primary:focus{background:%3$s;border-color:%3$s;color:%4$s;filter:brightness(.92)}',
			$background,
			self::readable_text_color( $background ),
			$button,
			self::readable_text_color( $button )
		);

		if ( $logo ) {
			$css .= sprintf(
				'.login h1 a{background-image:url("%s");background-size:contain;background-position:center;width:100%%;height:84px}',
				esc_url_raw( $logo )
			);
		}

		wp_add_inline_style( 'login', $css );
	}
}
