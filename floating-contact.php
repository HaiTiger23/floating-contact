<?php
/**
 * Plugin Name: FLOCO - FloatContact
 * Plugin URI:  https://villatheme.com
 * Description: Adds a floating contact button with a modern UI and flexible settings.
 * Version:     1.0.0
 * Author:      VillaTheme
 * Author URI:  https://villatheme.com
 * Text Domain: floco
 * Domain Path: /languages
 * License:     GPL-2.0+
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FLOCO_VERSION', '1.0.0' );
define( 'FLOCO_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'FLOCO_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Main Plugin Class
 */
class Floco_Plugin {

	/**
	 * Instance of this class.
	 *
	 * @var object
	 */
	protected static $instance = null;

	/**
	 * Return an instance of this class.
	 *
	 * @return object A single instance of this class.
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor
	 */
	private function __construct() {
		$this->includes();
		$this->init_hooks();
	}

	/**
	 * Include required files
	 */
	private function includes() {
		require_once FLOCO_PLUGIN_DIR . 'includes/class-floco-admin-settings.php';
		require_once FLOCO_PLUGIN_DIR . 'includes/class-floco-frontend-renderer.php';
		require_once FLOCO_PLUGIN_DIR . 'includes/class-floco-preview-controller.php';
	}

	/**
	 * Initialize hooks
	 */
	private function init_hooks() {
		add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );
		
		// Initialize classes
		if ( is_admin() ) {
			new Floco_Admin_Settings();
			new Floco_Preview_Controller();
		}
		
		new Floco_Frontend_Renderer();
	}

	/**
	 * Load plugin textdomain
	 */
	public function load_textdomain() {
		load_plugin_textdomain( 'floco', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	}
}

/**
 * Initialize the plugin
 */
function floco_init() {
	return Floco_Plugin::get_instance();
}
add_action( 'plugins_loaded', 'floco_init' );
