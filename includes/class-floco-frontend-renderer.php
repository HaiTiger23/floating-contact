<?php
/**
 * Frontend Renderer Class
 */
class Floco_Frontend_Renderer {

	/**
	 * Options
	 *
	 * @var array
	 */
	private $options;

	/**
	 * Constructor
	 */
	public function __construct() {
		$this->options = get_option( 'floco_options', array() );
		
		add_shortcode( 'floco', array( $this, 'render_shortcode' ) );
		add_action( 'wp_footer', array( $this, 'auto_inject' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	/**
	 * Enqueue Assets
	 */
	public function enqueue_assets() {
		wp_enqueue_style( 'floco-frontend-css', FLOCO_PLUGIN_URL . 'assets/css/floco-frontend.css', array(), FLOCO_VERSION );
		wp_enqueue_script( 'floco-frontend-js', FLOCO_PLUGIN_URL . 'assets/js/floco-frontend.js', array(), FLOCO_VERSION, true );

		// FontAwesome
		wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0' );
		
		// Dashicons
		wp_enqueue_style( 'dashicons' );
	}

	/**
	 * Auto Inject
	 */
	public function auto_inject() {
		if ( isset( $this->options['enabled'] ) && $this->options['enabled'] ) {
			echo $this->render_html();
		}
	}

	/**
	 * Shortcode Handler
	 */
	public function render_shortcode( $atts ) {
		return $this->render_html();
	}

	/**
	 * Render HTML
	 *
	 * @return string HTML content.
	 */
	private function render_html() {
		$items = isset( $this->options['contact_items'] ) ? $this->options['contact_items'] : array();
		if ( empty( $items ) ) {
			return '';
		}

		$position = isset( $this->options['position'] ) ? $this->options['position'] : 'bottom-right';
		$display_mode = isset( $this->options['display_mode'] ) ? $this->options['display_mode'] : 'click';
		$template = isset( $this->options['template'] ) ? $this->options['template'] : 'default';
		$direction = isset( $this->options['direction'] ) ? $this->options['direction'] : 'vertical';
		
		$main_icon = isset( $this->options['main_icon'] ) ? $this->options['main_icon'] : 'dashicons-format-chat';
		$main_bg = isset( $this->options['main_bg_color'] ) ? $this->options['main_bg_color'] : '#0073aa';
		$main_color = isset( $this->options['main_text_color'] ) ? $this->options['main_text_color'] : '#ffffff';
		
		$font_size = isset( $this->options['font_size'] ) ? $this->options['font_size'] : '16';
		$border_radius = isset( $this->options['border_radius'] ) ? $this->options['border_radius'] : '50';
		$item_padding = isset( $this->options['item_padding'] ) ? $this->options['item_padding'] : '10';
		$item_gap = isset( $this->options['item_gap'] ) ? $this->options['item_gap'] : '10';
		$border_width = isset( $this->options['border_width'] ) ? $this->options['border_width'] : '0';
		$border_color = isset( $this->options['border_color'] ) ? $this->options['border_color'] : '#dddddd';
		$offset_x = isset( $this->options['offset_x'] ) ? $this->options['offset_x'] : '30';
		$offset_y = isset( $this->options['offset_y'] ) ? $this->options['offset_y'] : '30';
		$show_labels = isset( $this->options['show_labels'] ) ? $this->options['show_labels'] : '1';
		$show_icons = isset( $this->options['show_icons'] ) ? $this->options['show_icons'] : '1';
		$custom_css = isset( $this->options['custom_css'] ) ? $this->options['custom_css'] : '';

		// Dynamic Styles
		$style = "font-size: {$font_size}px;";
		
		// Position Offsets
		if ( strpos( $position, 'bottom' ) !== false ) {
			$style .= "bottom: {$offset_y}px;";
		} else {
			$style .= "top: {$offset_y}px;";
		}
		
		if ( strpos( $position, 'right' ) !== false ) {
			$style .= "right: {$offset_x}px;";
		} else {
			$style .= "left: {$offset_x}px;";
		}
		
		// Gap
		$style .= "gap: {$item_gap}px;";

		$btn_style = "border-radius: {$border_radius}%; background-color: {$main_bg}; color: {$main_color};";
		
		// Item Styles (Border, Padding, Radius)
		$item_style_css = "
			.floco-wrapper .floco-item-icon, .floco-wrapper .floco-item-label {
				border-radius: {$border_radius}%;
			}
			.floco-wrapper .floco-item-label {
				padding: {$item_padding}px;
				border: {$border_width}px solid {$border_color};
			}
			.floco-wrapper .floco-item-icon {
				border: {$border_width}px solid {$border_color};
			}
			/* Override for specific templates if needed, but user wants control */
		";
		
		// Custom CSS
		echo '<style>' . wp_strip_all_tags( $item_style_css . $custom_css ) . '</style>';

		$wrapper_classes = array(
			'floco-wrapper',
			'floco-pos-' . $position,
			'floco-mode-' . $display_mode,
			'floco-tpl-' . $template,
			'floco-dir-' . $direction,
			'floco-anim-fade' // Default animation
		);
		
		if ( ! $show_labels ) {
			$wrapper_classes[] = 'floco-hide-labels';
		}
		if ( ! $show_icons ) {
			$wrapper_classes[] = 'floco-hide-icons';
		}

		ob_start();
		?>
		<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>" style="<?php echo esc_attr( $style ); ?>">
			<ul class="floco-list">
				<?php foreach ( $items as $item ) : 
					$icon = isset( $item['icon'] ) ? $item['icon'] : '';
					$label = isset( $item['label'] ) ? $item['label'] : '';
					$link = isset( $item['link'] ) ? $item['link'] : '#';
					$target = isset( $item['target_blank'] ) && $item['target_blank'] ? '_blank' : '_self';
					$bg = isset( $item['bg_color'] ) ? $item['bg_color'] : '#0073aa';
					?>
					<li>
						<a href="<?php echo esc_url( $link ); ?>" target="<?php echo esc_attr( $target ); ?>" class="floco-item">
							<div class="floco-item-label"><?php echo esc_html( $label ); ?></div>
							<div class="floco-item-icon" style="background-color: <?php echo esc_attr( $bg ); ?>;">
								<?php if ( strpos( $icon, 'http' ) !== false ) : ?>
									<img src="<?php echo esc_url( $icon ); ?>" alt="<?php echo esc_attr( $label ); ?>" style="width:20px;height:20px;object-fit:contain;" />
								<?php else : ?>
									<i class="<?php echo esc_attr( $icon ); ?>"></i>
								<?php endif; ?>
							</div>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
			
			<?php if ( $display_mode !== 'always' ) : ?>
			<div class="floco-btn" style="<?php echo esc_attr( $btn_style ); ?>">
				<?php if ( strpos( $main_icon, 'http' ) !== false ) : ?>
					<img src="<?php echo esc_url( $main_icon ); ?>" style="width:30px;height:30px;object-fit:contain;" />
				<?php else : ?>
					<i class="<?php echo esc_attr( $main_icon ); ?>"></i>
				<?php endif; ?>
			</div>
			<?php endif; ?>
		</div>
		<?php
		return ob_get_clean();
	}
}
