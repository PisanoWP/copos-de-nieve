<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Settings storage and admin page (Ajustes > Copos de Nieve).
 */
class copos_de_nieve_settings {

	const OPTION = 'copos_de_nieve_settings';
	const PAGE   = 'copos-de-nieve';
	const WHITE  = '#ffffff';
	const BLUE   = '#6cb8e8';

	private $file;

	public function __construct( $file ) {
		$this->file = $file;

		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
		add_action( 'admin_menu', array( $this, 'add_page' ) );
		add_action( 'admin_init', array( $this, 'register' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( $file ), array( $this, 'action_links' ) );
	}

	/**
	 * Available snowflakes. U+FE0E asks for the text form, so the color applies (no emoji).
	 */
	public static function types() {
		return array(
			'clasico'  => array( 'char' => "❅\u{FE0E}", 'label' => __( 'Clásico', 'copos-de-nieve' ) ),
			'cristal'  => array( 'char' => "❄\u{FE0E}", 'label' => __( 'Cristal', 'copos-de-nieve' ) ),
			'estrella' => array( 'char' => "❆\u{FE0E}", 'label' => __( 'Estrella', 'copos-de-nieve' ) ),
			'punto'    => array( 'char' => '•', 'label' => __( 'Bolita', 'copos-de-nieve' ) ),
		);
	}

	/**
	 * URL of the custom snowflake image, or an empty string if there is none.
	 */
	public static function image_url( $id, $size = 'medium' ) {
		$src = $id && wp_attachment_is_image( $id ) ? wp_get_attachment_image_src( $id, $size ) : false;

		return $src ? $src[0] : '';
	}

	public function enqueue_scripts( $hook ) {
		if ( 'settings_page_' . self::PAGE !== $hook ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_script( self::PAGE . '-admin', plugins_url( 'assets/js/admin' . self::asset_suffix() . '.js', $this->file ), array( 'media-editor' ), '1.2.0', true );
	}

	/**
	 * Suffix of the CSS and JS files to load: unminified in local, development and staging
	 * environments (WP_ENVIRONMENT_TYPE) or with SCRIPT_DEBUG; minified in production.
	 */
	public static function asset_suffix() {
		if ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) {
			return '';
		}

		// Before WordPress 5.5 there are no environment types: assume production.
		$environment = function_exists( 'wp_get_environment_type' ) ? wp_get_environment_type() : 'production';

		return 'production' === $environment ? '.min' : '';
	}

	public static function defaults() {
		return array(
			'type'  => 'clasico',
			'image' => 0,
			'size'  => 32,
			'color' => self::WHITE,
			'scope' => 'all',
			'posts' => array(),
		);
	}

	public static function get() {
		return wp_parse_args( get_option( self::OPTION, array() ), self::defaults() );
	}

	public function add_page() {
		add_options_page(
			__( 'Copos de Nieve', 'copos-de-nieve' ),
			__( 'Copos de Nieve', 'copos-de-nieve' ),
			'manage_options',
			self::PAGE,
			array( $this, 'render' )
		);
	}

	public function register() {
		register_setting(
			self::PAGE,
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize' ),
				'default'           => self::defaults(),
			)
		);
	}

	public function action_links( $links ) {
		$url = admin_url( 'options-general.php?page=' . self::PAGE );
		array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Ajustes', 'copos-de-nieve' ) . '</a>' );
		return $links;
	}

	/**
	 * Clean the submitted values. It may run twice on the first save, so it must be idempotent.
	 */
	public function sanitize( $input ) {
		$input = is_array( $input ) ? $input : array();
		$clean = self::defaults();

		if ( isset( $input['type'] ) && ( 'imagen' === $input['type'] || array_key_exists( $input['type'], self::types() ) ) ) {
			$clean['type'] = $input['type'];
		}

		$image = isset( $input['image'] ) ? absint( $input['image'] ) : 0;
		if ( $image && wp_attachment_is_image( $image ) ) {
			$clean['image'] = $image;
		}

		if ( ! empty( $input['size'] ) ) {
			$clean['size'] = min( 128, max( 8, absint( $input['size'] ) ) );
		}

		// The form sends a preset in color_choice; "custom" means use the color field.
		$color = isset( $input['color'] ) ? $input['color'] : '';
		if ( isset( $input['color_choice'] ) && 'custom' !== $input['color_choice'] ) {
			$color = $input['color_choice'];
		}
		$color = sanitize_hex_color( $color );
		if ( $color ) {
			$clean['color'] = $color;
		}

		if ( isset( $input['scope'] ) && 'selected' === $input['scope'] ) {
			$clean['scope'] = 'selected';
		}

		if ( isset( $input['posts'] ) && is_array( $input['posts'] ) ) {
			$clean['posts'] = array_values( array_unique( array_filter( array_map( 'absint', $input['posts'] ) ) ) );
		}

		return $clean;
	}

	public function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$settings = self::get();
		$name     = self::OPTION;
		$color    = strtolower( $settings['color'] );
		$presets  = array(
			self::WHITE => __( 'Blanco', 'copos-de-nieve' ),
			self::BLUE  => __( 'Azulado', 'copos-de-nieve' ),
		);
		$choice   = isset( $presets[ $color ] ) ? $color : 'custom';
		$preview  = self::image_url( $settings['image'], 'thumbnail' );
		$groups   = array(
			'page' => __( 'Páginas', 'copos-de-nieve' ),
			'post' => __( 'Entradas', 'copos-de-nieve' ),
		);
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<form action="options.php" method="post">
				<?php settings_fields( self::PAGE ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Tipo de copo', 'copos-de-nieve' ); ?></th>
						<td>
							<fieldset>
								<?php foreach ( self::types() as $key => $type ) : ?>
									<label style="display:inline-block;margin-right:24px">
										<input type="radio" name="<?php echo esc_attr( $name ); ?>[type]" value="<?php echo esc_attr( $key ); ?>" <?php checked( $settings['type'], $key ); ?>>
										<span style="font-size:24px;vertical-align:middle" aria-hidden="true"><?php echo esc_html( $type['char'] ); ?></span>
										<?php echo esc_html( $type['label'] ); ?>
									</label>
								<?php endforeach; ?>
								<label style="display:inline-block">
									<input type="radio" name="<?php echo esc_attr( $name ); ?>[type]" value="imagen" <?php checked( $settings['type'], 'imagen' ); ?>>
									<?php esc_html_e( 'Imagen propia', 'copos-de-nieve' ); ?>
								</label>
							</fieldset>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Imagen del copo', 'copos-de-nieve' ); ?></th>
						<td>
							<input type="hidden" id="copos-image-id" name="<?php echo esc_attr( $name ); ?>[image]" value="<?php echo (int) $settings['image']; ?>">
							<img id="copos-image-preview" src="<?php echo esc_url( $preview ); ?>" alt="" style="display:block;max-width:96px;height:auto;margin-bottom:8px" <?php echo $preview ? '' : 'hidden'; ?>>
							<button type="button" class="button" id="copos-image-select" data-title="<?php esc_attr_e( 'Imagen del copo', 'copos-de-nieve' ); ?>"><?php esc_html_e( 'Subir o elegir imagen', 'copos-de-nieve' ); ?></button>
							<button type="button" class="button-link" id="copos-image-remove" <?php echo $preview ? '' : 'hidden'; ?>><?php esc_html_e( 'Quitar', 'copos-de-nieve' ); ?></button>
							<p class="description"><?php esc_html_e( 'Mejor un PNG con fondo transparente. El color no se aplica a las imágenes.', 'copos-de-nieve' ); ?></p>
							<p>
								<label>
									<?php esc_html_e( 'Ancho en píxeles:', 'copos-de-nieve' ); ?>
									<input type="number" class="small-text" min="8" max="128" name="<?php echo esc_attr( $name ); ?>[size]" value="<?php echo (int) $settings['size']; ?>">
								</label>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Color del copo', 'copos-de-nieve' ); ?></th>
						<td>
							<fieldset>
								<?php foreach ( $presets as $value => $label ) : ?>
									<label style="display:block">
										<input type="radio" name="<?php echo esc_attr( $name ); ?>[color_choice]" value="<?php echo esc_attr( $value ); ?>" <?php checked( $choice, $value ); ?>>
										<span style="display:inline-block;width:14px;height:14px;border:1px solid #8c8f94;border-radius:50%;vertical-align:middle;background:<?php echo esc_attr( $value ); ?>"></span>
										<?php echo esc_html( $label ); ?>
									</label>
								<?php endforeach; ?>
								<label style="display:block">
									<input type="radio" name="<?php echo esc_attr( $name ); ?>[color_choice]" value="custom" <?php checked( $choice, 'custom' ); ?>>
									<?php esc_html_e( 'Otro:', 'copos-de-nieve' ); ?>
								</label>
								<input type="color" name="<?php echo esc_attr( $name ); ?>[color]" value="<?php echo esc_attr( $color ); ?>" aria-label="<?php esc_attr_e( 'Color personalizado', 'copos-de-nieve' ); ?>" oninput="this.form.querySelector('input[value=custom]').checked = true">
							</fieldset>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Dónde mostrar los copos', 'copos-de-nieve' ); ?></th>
						<td>
							<fieldset>
								<label style="display:block">
									<input type="radio" name="<?php echo esc_attr( $name ); ?>[scope]" value="all" <?php checked( $settings['scope'], 'all' ); ?>>
									<?php esc_html_e( 'En todo el sitio web', 'copos-de-nieve' ); ?>
								</label>
								<label style="display:block">
									<input type="radio" name="<?php echo esc_attr( $name ); ?>[scope]" value="selected" <?php checked( $settings['scope'], 'selected' ); ?>>
									<?php esc_html_e( 'Solo en determinadas páginas o entradas', 'copos-de-nieve' ); ?>
								</label>
							</fieldset>
							<div style="max-height:260px;max-width:480px;overflow:auto;margin-top:8px;padding:8px 12px;border:1px solid #c3c4c7;background:#fff">
								<?php foreach ( $groups as $post_type => $heading ) : ?>
									<p><strong><?php echo esc_html( $heading ); ?></strong></p>
									<?php
									$items = get_posts(
										array(
											'post_type'   => $post_type,
											'post_status' => 'publish',
											'numberposts' => -1,
											'orderby'     => 'title',
											'order'       => 'ASC',
										)
									);
									foreach ( $items as $item ) :
										?>
										<label style="display:block">
											<input type="checkbox" name="<?php echo esc_attr( $name ); ?>[posts][]" value="<?php echo (int) $item->ID; ?>" <?php checked( in_array( $item->ID, $settings['posts'], true ) ); ?>>
											<?php echo esc_html( '' !== $item->post_title ? $item->post_title : '#' . $item->ID ); ?>
										</label>
									<?php endforeach; ?>
								<?php endforeach; ?>
							</div>
							<p class="description"><?php esc_html_e( 'La lista solo se tiene en cuenta si eliges determinadas páginas o entradas.', 'copos-de-nieve' ); ?></p>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}
