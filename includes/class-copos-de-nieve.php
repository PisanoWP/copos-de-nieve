<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main plugin class.
 */
class copos_de_nieve {

	/**
	 * The version number.
	 *
	 * @var     string
	 * @access  public
	 * @since   1.0.0
	 */
	public $_version; //phpcs:ignore

	/**
	 * The token.
	 *
	 * @var     string
	 * @access  public
	 * @since   1.0.0
	 */
	public $_token; //phpcs:ignore

	/**
	 * The main plugin file.
	 *
	 * @var     string
	 * @access  public
	 * @since   1.0.0
	 */
	public $file;

	/**
	 * The plugin assets URL.
	 *
	 * @var     string
	 * @access  public
	 * @since   1.0.0
	 */
	public $assets_url;

	/**
	 * The single instance of the plugin.
	 *
	 * @var     object
	 * @access  private
	 * @since   1.0.0
	 */
	private static $_instance = null; //phpcs:ignore

	public function __construct( $file = '', $version = '1.0.0' ) {
		$this->_version = $version;
		$this->_token   = 'copos-de-nieve';

		// Load plugin environment variables.
		$this->file       = $file;
		$this->assets_url = trailingslashit( plugins_url( 'assets', $this->file ) );

		if ( is_admin() ) {
			new copos_de_nieve_settings( $this->file );
		}

		// Load frontend CSS and print the snowflakes.
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_styles' ), 10 );
		add_action( 'wp_footer', array( $this, 'copos_de_nieve' ) );
	} // End __construct ()

	/**
	 * Load frontend CSS, minified or not depending on the environment.
	 *
	 * @access  public
	 * @return void
	 * @since   1.0.0
	 */
	public function enqueue_styles() {
		if ( ! $this->should_show() ) {
			return;
		}

		$suffix = copos_de_nieve_settings::asset_suffix();

		wp_enqueue_style( $this->_token . '-frontend', $this->assets_url . 'css/frontend' . $suffix . '.css', array(), $this->_version );
		$settings = copos_de_nieve_settings::get();
		$color    = sanitize_hex_color( $settings['color'] );
		if ( $color ) {
			wp_add_inline_style( $this->_token . '-frontend', '.snowflake{color:' . $color . '}' );
		}
		wp_add_inline_style( $this->_token . '-frontend', '.snowflake img{display:block;width:' . absint( $settings['size'] ) . 'px;max-width:none;height:auto}' );
	} // End enqueue_styles ()

	/**
	 * Whether the current request must show the snowflakes.
	 *
	 * @return bool
	 * @since  1.1.0
	 */
	public function should_show() {
		$settings = copos_de_nieve_settings::get();

		if ( 'selected' !== $settings['scope'] ) {
			return true;
		}

		// is_home() covers the page chosen to list the posts.
		return ( is_singular() || is_home() ) && in_array( get_queried_object_id(), $settings['posts'], true );
	} // End should_show ()

	/**
	 * Print the snowflakes markup.
	 *
	 * @access  public
	 * @return void
	 * @since   1.0.0
	 */
	public function copos_de_nieve() {
		if ( ! $this->should_show() ) {
			return;
		}

		$settings  = copos_de_nieve_settings::get();
		$types     = copos_de_nieve_settings::types();
		$type      = isset( $types[ $settings['type'] ] ) ? $settings['type'] : 'clasico';
		$image     = 'imagen' === $settings['type'] ? copos_de_nieve_settings::image_url( $settings['image'] ) : '';
		$num_copos = 12; // One per position defined in the CSS.
		?>
		<div class="snowflakes" aria-hidden="true">
			<?php for ( $i = 0; $i < $num_copos; $i++ ) { ?>
				<div class="snowflake">
					<div class="inner">
						<?php if ( $image ) : ?>
							<img src="<?php echo esc_url( $image ); ?>" alt="">
						<?php else : ?>
							<?php echo esc_html( $types[ $type ]['char'] ); ?>
						<?php endif; ?>
					</div>
				</div>
			<?php } ?>
		</div>
		<?php
	}

	public static function instance( $file = '', $version = '1.0.0' ) {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self( $file, $version );
		}

		return self::$_instance;
	} // End instance ()

	/**
	 * Cloning is forbidden.
	 *
	 * @since 1.0.0
	 */
	public function __clone() {
		_doing_it_wrong( __FUNCTION__, esc_html__( 'Cloning of this class is forbidden.', 'copos-de-nieve' ), esc_attr( $this->_version ) );
	} // End __clone ()

	/**
	 * Unserializing instances of this class is forbidden.
	 *
	 * @since 1.0.0
	 */
	public function __wakeup() {
		_doing_it_wrong( __FUNCTION__, esc_html__( 'Unserializing instances of this class is forbidden.', 'copos-de-nieve' ), esc_attr( $this->_version ) );
	} // End __wakeup ()
}
