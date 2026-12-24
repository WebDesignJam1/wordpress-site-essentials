<?php
/**
 * Settings -> Site Essentials.
 *
 * @package SiteEssentials
 */

namespace Site_Essentials;

defined( 'ABSPATH' ) || exit;

/**
 * Settings screen built on the core Settings API.
 */
class Settings_Page {

	const SLUG = 'site-essentials';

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
		add_action( 'admin_menu', array( $this, 'add_page' ) );
		add_action( 'admin_init', array( $this, 'add_fields' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( SITE_ESSENTIALS_FILE ), array( $this, 'add_link' ) );
	}

	/**
	 * Add the submenu page.
	 */
	public function add_page() {
		$title = __( 'Site Essentials', 'site-essentials' );
		add_options_page( $title, $title, 'manage_options', self::SLUG, array( $this, 'render' ) );
	}

	/**
	 * Register the option and its fields.
	 */
	public function add_fields() {
		register_setting(
			self::SLUG,
			Options::NAME,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( Options::class, 'sanitize' ),
				'default'           => Options::defaults(),
			)
		);

		add_settings_section( 'main', '', '__return_false', self::SLUG );

		$fields = array(
			'login_branding'   => __( 'Branded login screen', 'site-essentials' ),
			'login_background' => __( 'Login background color', 'site-essentials' ),
			'login_button'     => __( 'Login button color', 'site-essentials' ),
			'head_cleanup'     => __( 'Clean up the page head', 'site-essentials' ),
			'disable_xmlrpc'   => __( 'Turn off XML-RPC', 'site-essentials' ),
			'schema'           => __( 'Organization and Breadcrumb schema', 'site-essentials' ),
		);

		foreach ( $fields as $key => $label ) {
			add_settings_field(
				$key,
				$label,
				array( $this, 'render_field' ),
				self::SLUG,
				'main',
				array(
					'key'       => $key,
					'label_for' => 'site-essentials-' . $key,
				)
			);
		}
	}

	/**
	 * Render one field: a checkbox for switches, a color input for colors.
	 *
	 * @param array{key: string, label_for: string} $args Field arguments.
	 */
	public function render_field( $args ) {
		$defaults = Options::defaults();
		$value    = $this->options->get( $args['key'] );
		$name     = Options::NAME . '[' . $args['key'] . ']';

		if ( is_int( $defaults[ $args['key'] ] ) ) {
			printf(
				'<input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s>',
				esc_attr( $args['label_for'] ),
				esc_attr( $name ),
				checked( 1, (int) $value, false )
			);
			return;
		}

		printf(
			'<input type="color" id="%1$s" name="%2$s" value="%3$s">',
			esc_attr( $args['label_for'] ),
			esc_attr( $name ),
			esc_attr( $value )
		);
	}

	/**
	 * Render the page.
	 */
	public function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<form action="options.php" method="post">
				<?php
				settings_fields( self::SLUG );
				do_settings_sections( self::SLUG );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	/**
	 * Settings link on the Plugins screen.
	 *
	 * @param string[] $links Existing links.
	 * @return string[]
	 */
	public function add_link( $links ) {
		array_unshift(
			$links,
			sprintf(
				'<a href="%s">%s</a>',
				esc_url( admin_url( 'options-general.php?page=' . self::SLUG ) ),
				esc_html__( 'Settings', 'site-essentials' )
			)
		);
		return $links;
	}
}
