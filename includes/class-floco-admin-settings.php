<?php
/**
 * Admin Settings Class
 */
class Floco_Admin_Settings {

	/**
	 * Option name
	 */
	const OPTION_NAME = 'floco_options';

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	/**
	 * Add Admin Menu
	 */
	public function add_admin_menu() {
		add_menu_page(
			__( 'FLOCO Settings', 'floco' ),
			__( 'FLOCO Settings', 'floco' ),
			'manage_options',
			'floco-settings',
			array( $this, 'render_settings_page' ),
			'dashicons-format-chat',
			100
		);
	}

	/**
	 * Register Settings
	 */
	public function register_settings() {
		register_setting( 'floco_settings_group', self::OPTION_NAME );
	}

	/**
	 * Enqueue Assets
	 */
	public function enqueue_assets( $hook ) {
		if ( 'toplevel_page_floco-settings' !== $hook ) {
			return;
		}

		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'floco-admin-css', FLOCO_PLUGIN_URL . 'assets/css/floco-admin.css', array(), FLOCO_VERSION );
		
		// FontAwesome for Admin Icon Picker
		wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0' );

		wp_enqueue_script( 'floco-admin-js', FLOCO_PLUGIN_URL . 'assets/js/floco-admin.js', array( 'jquery', 'jquery-ui-sortable', 'wp-color-picker' ), FLOCO_VERSION, true );
		
		wp_localize_script( 'floco-admin-js', 'flocoData', array(
			'icons' => $this->get_icons()
		));
		
		wp_enqueue_media();
	}

	/**
	 * Get Available Icons
	 */
	private function get_icons() {
		return array(
			'dashicons' => array(
				'dashicons-phone', 'dashicons-email', 'dashicons-location', 'dashicons-admin-site',
				'dashicons-format-chat', 'dashicons-facebook', 'dashicons-twitter', 'dashicons-instagram',
				'dashicons-whatsapp', 'dashicons-video-alt3'
			),
			'fontawesome' => array(
				'fab fa-facebook', 'fab fa-facebook-messenger', 'fab fa-twitter', 'fab fa-instagram',
				'fab fa-whatsapp', 'fab fa-telegram', 'fab fa-skype', 'fab fa-youtube', 'fab fa-tiktok',
				'fab fa-linkedin', 'fab fa-pinterest', 'fab fa-snapchat', 'fab fa-reddit', 'fab fa-tumblr',
				'fab fa-viber', 'fab fa-line', 'fab fa-discord', 'fab fa-slack', 'fab fa-weixin',
				'fas fa-phone', 'fas fa-envelope', 'fas fa-map-marker-alt', 'fas fa-globe', 'fas fa-comment-dots',
				'fas fa-sms', 'fas fa-mobile-alt', 'fas fa-headset', 'fas fa-user', 'fas fa-store'
			)
		);
	}

	/**
	 * Render Settings Page
	 */
	public function render_settings_page() {
		$options = get_option( self::OPTION_NAME, array() );
		
		// Defaults
		$enabled = isset( $options['enabled'] ) ? $options['enabled'] : 0;
		$position = isset( $options['position'] ) ? $options['position'] : 'bottom-right';
		$display_mode = isset( $options['display_mode'] ) ? $options['display_mode'] : 'click';
		
		$main_icon = isset( $options['main_icon'] ) ? $options['main_icon'] : 'dashicons-format-chat';
		$main_bg = isset( $options['main_bg_color'] ) ? $options['main_bg_color'] : '#0073aa';
		$main_color = isset( $options['main_text_color'] ) ? $options['main_text_color'] : '#ffffff';
		
		$font_size = isset( $options['font_size'] ) ? $options['font_size'] : '16';
		$border_radius = isset( $options['border_radius'] ) ? $options['border_radius'] : '50';
		$item_padding = isset( $options['item_padding'] ) ? $options['item_padding'] : '10';
		$item_gap = isset( $options['item_gap'] ) ? $options['item_gap'] : '10';
		$border_width = isset( $options['border_width'] ) ? $options['border_width'] : '0';
		$border_color = isset( $options['border_color'] ) ? $options['border_color'] : '#dddddd';
		$offset_x = isset( $options['offset_x'] ) ? $options['offset_x'] : '30';
		$offset_y = isset( $options['offset_y'] ) ? $options['offset_y'] : '30';
		$show_labels = isset( $options['show_labels'] ) ? $options['show_labels'] : '1';
		$show_icons = isset( $options['show_icons'] ) ? $options['show_icons'] : '1';
		$custom_css = isset( $options['custom_css'] ) ? $options['custom_css'] : '';
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'FLOCO - Floating Contact Settings', 'floco' ); ?></h1>
			<form method="post" action="options.php">
				<?php
				settings_fields( 'floco_settings_group' );
				do_settings_sections( 'floco_settings_group' );
				?>
				
				<div class="floco-admin-wrapper">
					
					<!-- Card 1: General & Main Button -->
					<div class="floco-card">
						<h2><?php esc_html_e( 'General & Main Button', 'floco' ); ?></h2>
						<table class="form-table">
							<tr>
								<th scope="row"><?php esc_html_e( 'Enable Plugin', 'floco' ); ?></th>
								<td>
									<label class="switch">
										<input type="checkbox" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[enabled]" value="1" <?php checked( 1, $enabled ); ?> />
										<?php esc_html_e( 'Enable', 'floco' ); ?>
									</label>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Position', 'floco' ); ?></th>
								<td>
									<select name="<?php echo esc_attr( self::OPTION_NAME ); ?>[position]">
										<option value="bottom-right" <?php selected( 'bottom-right', $position ); ?>><?php esc_html_e( 'Bottom Right', 'floco' ); ?></option>
										<option value="bottom-left" <?php selected( 'bottom-left', $position ); ?>><?php esc_html_e( 'Bottom Left', 'floco' ); ?></option>
										<option value="top-right" <?php selected( 'top-right', $position ); ?>><?php esc_html_e( 'Top Right', 'floco' ); ?></option>
										<option value="top-left" <?php selected( 'top-left', $position ); ?>><?php esc_html_e( 'Top Left', 'floco' ); ?></option>
									</select>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Template', 'floco' ); ?></th>
								<td>
									<select name="<?php echo esc_attr( self::OPTION_NAME ); ?>[template]">
										<option value="default" <?php selected( 'default', isset( $options['template'] ) ? $options['template'] : '' ); ?>><?php esc_html_e( 'Individual Bubbles', 'floco' ); ?></option>
										<option value="card" <?php selected( 'card', isset( $options['template'] ) ? $options['template'] : '' ); ?>><?php esc_html_e( 'Unified Card (Menu)', 'floco' ); ?></option>
										<option value="sidebar" <?php selected( 'sidebar', isset( $options['template'] ) ? $options['template'] : '' ); ?>><?php esc_html_e( 'Edge Sidebar', 'floco' ); ?></option>
									</select>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Layout Direction', 'floco' ); ?></th>
								<td>
									<select name="<?php echo esc_attr( self::OPTION_NAME ); ?>[direction]">
										<option value="vertical" <?php selected( 'vertical', isset( $options['direction'] ) ? $options['direction'] : 'vertical' ); ?>><?php esc_html_e( 'Vertical', 'floco' ); ?></option>
										<option value="horizontal" <?php selected( 'horizontal', isset( $options['direction'] ) ? $options['direction'] : '' ); ?>><?php esc_html_e( 'Horizontal', 'floco' ); ?></option>
									</select>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Display Mode', 'floco' ); ?></th>
								<td>
									<select name="<?php echo esc_attr( self::OPTION_NAME ); ?>[display_mode]">
										<option value="click" <?php selected( 'click', $display_mode ); ?>><?php esc_html_e( 'Click to Expand', 'floco' ); ?></option>
										<option value="hover" <?php selected( 'hover', $display_mode ); ?>><?php esc_html_e( 'Hover to Expand', 'floco' ); ?></option>
										<option value="always" <?php selected( 'always', $display_mode ); ?>><?php esc_html_e( 'Always Visible', 'floco' ); ?></option>
									</select>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Main Button Icon', 'floco' ); ?></th>
								<td>
										<div class="floco-icon-picker-wrapper">
											<input type="hidden" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[main_icon]" value="<?php echo esc_attr( $main_icon ); ?>" class="floco-icon-input" />
											<div class="floco-icon-picker-trigger">
												<span class="floco-icon-preview">
													<?php if ( strpos( $main_icon, 'http' ) !== false ) : ?>
														<img src="<?php echo esc_url( $main_icon ); ?>" style="width:20px;height:20px;" />
													<?php else : ?>
														<i class="<?php echo esc_attr( $main_icon ); ?>"></i>
													<?php endif; ?>
												</span>
												<span class="button"><?php esc_html_e( 'Select Icon', 'floco' ); ?></span>
											</div>
											<button type="button" class="button floco-upload-image" style="margin-left: 5px;"><?php esc_html_e( 'Upload Image', 'floco' ); ?></button>
										</div>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Main Button Colors', 'floco' ); ?></th>
								<td>
									<p>
										<label><?php esc_html_e( 'Background', 'floco' ); ?></label><br>
										<input type="text" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[main_bg_color]" value="<?php echo esc_attr( $main_bg ); ?>" class="floco-color-picker" />
									</p>
									<p>
										<label><?php esc_html_e( 'Icon Color', 'floco' ); ?></label><br>
										<input type="text" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[main_text_color]" value="<?php echo esc_attr( $main_color ); ?>" class="floco-color-picker" />
									</p>
								</td>
							</tr>
						</table>
					</div>

					<!-- Card 2: Contact Items -->
					<div class="floco-card">
						<h2><?php esc_html_e( 'Contact Items', 'floco' ); ?></h2>
						<div id="floco-items-list" class="floco-items-list">
							<?php
							$items = isset( $options['contact_items'] ) ? $options['contact_items'] : array();
							if ( ! empty( $items ) ) {
								foreach ( $items as $index => $item ) {
									$this->render_contact_item( $index, $item );
								}
							}
							?>
						</div>
						<button type="button" class="button button-primary" id="floco-add-item"><?php esc_html_e( 'Add New Item', 'floco' ); ?></button>
					</div>

					<!-- Card 3: Styling -->
					<div class="floco-card">
						<h2><?php esc_html_e( 'Styling', 'floco' ); ?></h2>
						<table class="form-table">
							<tr>
								<th scope="row"><?php esc_html_e( 'Font Size', 'floco' ); ?></th>
								<td>
									<input type="number" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[font_size]" value="<?php echo esc_attr( $font_size ); ?>" class="small-text" /> px
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Border Radius', 'floco' ); ?></th>
								<td>
									<input type="number" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[border_radius]" value="<?php echo esc_attr( $border_radius ); ?>" class="small-text" /> %
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Item Padding', 'floco' ); ?></th>
								<td>
									<input type="number" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[item_padding]" value="<?php echo esc_attr( $item_padding ); ?>" class="small-text" /> px
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Item Gap (Margin)', 'floco' ); ?></th>
								<td>
									<input type="number" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[item_gap]" value="<?php echo esc_attr( $item_gap ); ?>" class="small-text" /> px
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Border', 'floco' ); ?></th>
								<td>
									<label><?php esc_html_e( 'Width:', 'floco' ); ?> <input type="number" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[border_width]" value="<?php echo esc_attr( $border_width ); ?>" class="small-text" /> px</label>
									<br><br>
									<label><?php esc_html_e( 'Color:', 'floco' ); ?> <input type="text" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[border_color]" value="<?php echo esc_attr( $border_color ); ?>" class="floco-color-picker" /></label>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Position Offsets', 'floco' ); ?></th>
								<td>
									<label><?php esc_html_e( 'Horizontal (Left/Right):', 'floco' ); ?> <input type="number" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[offset_x]" value="<?php echo esc_attr( $offset_x ); ?>" class="small-text" /> px</label>
									<br><br>
									<label><?php esc_html_e( 'Vertical (Top/Bottom):', 'floco' ); ?> <input type="number" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[offset_y]" value="<?php echo esc_attr( $offset_y ); ?>" class="small-text" /> px</label>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Element Visibility', 'floco' ); ?></th>
								<td>
									<label style="margin-right: 20px;">
										<input type="checkbox" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[show_labels]" value="1" <?php checked( '1', $show_labels ); ?> />
										<?php esc_html_e( 'Show Labels', 'floco' ); ?>
									</label>
									<label>
										<input type="checkbox" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[show_icons]" value="1" <?php checked( '1', $show_icons ); ?> />
										<?php esc_html_e( 'Show Icons', 'floco' ); ?>
									</label>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Custom CSS', 'floco' ); ?></th>
								<td>
									<textarea name="<?php echo esc_attr( self::OPTION_NAME ); ?>[custom_css]" rows="5" cols="50" class="large-text code"><?php echo esc_textarea( $custom_css ); ?></textarea>
								</td>
							</tr>
						</table>
					</div>

					<?php submit_button(); ?>
				</div>

				<!-- Icon Picker Modal -->
				<div id="floco-icon-modal" class="floco-icon-modal">
					<div class="floco-icon-modal-content">
						<h3><?php esc_html_e( 'Select an Icon', 'floco' ); ?></h3>
						<input type="text" id="floco-icon-search" class="widefat" placeholder="<?php esc_attr_e( 'Search icons...', 'floco' ); ?>">
						<div id="floco-icon-grid" class="floco-icon-grid">
							<!-- Icons loaded via JS -->
						</div>
						<div style="margin-top: 20px; text-align: right;">
							<button type="button" class="button floco-close-modal"><?php esc_html_e( 'Cancel', 'floco' ); ?></button>
						</div>
					</div>
				</div>

				<!-- Live Preview Bubble -->
				<div class="floco-preview-wrapper">
					<div class="floco-preview-list">
						<!-- Preview Items -->
					</div>
					<div class="floco-preview-btn">
						<span class="floco-preview-main-icon"><i class="dashicons dashicons-format-chat"></i></span>
					</div>
				</div>

				<!-- Template for new item -->
				<script type="text/template" id="floco-item-template">
					<?php $this->render_contact_item( '{{INDEX}}', array() ); ?>
				</script>
			</form>
		</div>
		<?php
	}

	/**
	 * Render a single contact item
	 */
	private function render_contact_item( $index, $item ) {
		$icon  = isset( $item['icon'] ) ? $item['icon'] : 'dashicons-phone';
		$label = isset( $item['label'] ) ? $item['label'] : '';
		$link  = isset( $item['link'] ) ? $item['link'] : '';
		$target = isset( $item['target_blank'] ) ? $item['target_blank'] : 0;
		$bg    = isset( $item['bg_color'] ) ? $item['bg_color'] : '#0073aa';
		?>
		<div class="floco-item" data-index="<?php echo esc_attr( $index ); ?>">
			<div class="floco-item-header">
				<span class="floco-item-title"><?php echo $label ? esc_html( $label ) : __( 'New Item', 'floco' ); ?></span>
				<div class="floco-item-actions">
					<button type="button" class="button-link floco-toggle-item"><span class="dashicons dashicons-arrow-down-alt2"></span></button>
					<button type="button" class="button-link floco-remove-item" style="color: #a00;"><span class="dashicons dashicons-trash"></span></button>
				</div>
			</div>
			<div class="floco-item-body">
				<div class="floco-item-row">
					<div class="floco-col">
						<label><?php esc_html_e( 'Label', 'floco' ); ?></label>
						<input type="text" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[contact_items][<?php echo esc_attr( $index ); ?>][label]" value="<?php echo esc_attr( $label ); ?>" class="widefat floco-input-label" />
					</div>
					<div class="floco-col">
						<label><?php esc_html_e( 'Link', 'floco' ); ?></label>
						<input type="text" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[contact_items][<?php echo esc_attr( $index ); ?>][link]" value="<?php echo esc_attr( $link ); ?>" class="widefat" placeholder="tel:, mailto:, https://" />
						<label style="font-weight: normal; margin-top: 5px; display: block;">
							<input type="checkbox" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[contact_items][<?php echo esc_attr( $index ); ?>][target_blank]" value="1" <?php checked( 1, $target ); ?> />
							<?php esc_html_e( 'Open in new tab', 'floco' ); ?>
						</label>
					</div>
				</div>
				<div class="floco-item-row">
					<div class="floco-col">
						<label><?php esc_html_e( 'Icon', 'floco' ); ?></label>
						<div class="floco-icon-picker-wrapper">
							<input type="hidden" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[contact_items][<?php echo esc_attr( $index ); ?>][icon]" value="<?php echo esc_attr( $icon ); ?>" class="floco-icon-input" />
							<div class="floco-icon-picker-trigger">
								<span class="floco-icon-preview">
									<?php if ( strpos( $icon, 'http' ) !== false ) : ?>
										<img src="<?php echo esc_url( $icon ); ?>" style="width:20px;height:20px;" />
									<?php else : ?>
										<i class="<?php echo esc_attr( $icon ); ?>"></i>
									<?php endif; ?>
								</span>
								<span class="button"><?php esc_html_e( 'Select', 'floco' ); ?></span>
							</div>
							<button type="button" class="button floco-upload-image" style="margin-left: 5px;"><?php esc_html_e( 'Img', 'floco' ); ?></button>
						</div>
					</div>
					<div class="floco-col">
						<label><?php esc_html_e( 'Background Color', 'floco' ); ?></label>
						<input type="text" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[contact_items][<?php echo esc_attr( $index ); ?>][bg_color]" value="<?php echo esc_attr( $bg ); ?>" class="floco-color-picker" />
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}
