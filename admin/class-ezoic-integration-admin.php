<?php
namespace Ezoic_Namespace;

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://ezoic.com
 * @since      1.0.0
 *
 * @package    Ezoic_Integration
 * @subpackage Ezoic_Integration/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Ezoic_Integration
 * @subpackage Ezoic_Integration/admin
 * @author     Ezoic Inc. <support@ezoic.com>
 */
class Ezoic_Integration_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Add settings action link to the plugins page.
	 *
	 * @since 1.0.0
	 *
	 * @param $links
	 *
	 * @return array
	 */
	public function add_action_links( $links ) {
		$settings_link = array(
			'<a href="' . EZOIC__SITE_LOGIN . '" target="_blank">' .
			sprintf( __( '%s Login' ), EZOIC__SITE_NAME ) . '</a>',
		);

		return array_merge( $links, $settings_link );
	}

	public function display_notice() {
		//Make check to internal that this publisher has the domain integrated with ezoic n shit.
		global $hook_suffix;

		if ( in_array( $hook_suffix, array( 'plugins.php' ) ) ) {
			$results = $this->getIntegrationCheckEzoicResponse($this->buildIntegrationCheckEzoicRequest());

			if( $results->result === false ) {
				$args = apply_filters( 'ezoic_view_arguments', array('type' => 'not_integrated'), 'ezoic-integration-admin' );

				foreach ( $args AS $key => $val ) {
					$$key = $val;
				}

				$file = EZOIC__PLUGIN_DIR . 'admin/partials/'. 'ezoic-integration-admin-display' . '.php';

				include( $file );
			}
		}

	}

	private function getServerAddress() {
        $protocol = isset($_SERVER["HTTPS"]) ? 'https' : 'http';
	    return "{$protocol}://svc.ezoic.com/pub/utils/wp_integration/ezwp.php";
	}

	private function buildIntegrationCheckEzoicRequest() {
		global $wp;
		$domain = home_url( $wp->request );

		$domain = parse_url($domain);
		$domain = $domain['host'];

		$request_params = array(
            'action' => 'is-site-integrated',
            'domain' => $domain,
            'auth_token' => 'ez5Y42xmzi8ypZuCR521vngJrQLmzmVhV8cSGKkXn8meI94t8FcVHi48nJz',
        );

	    $request = array(
	    	'timeout' => 45,
	        'body' => $request_params,
        );

	    return $request;
	}

	private function getIntegrationCheckEzoicResponse( $request ) {

		$result = wp_remote_post($this->getServerAddress(), $request);

		if( is_wp_error($result) ) {
			return  array("result"=>false);
		}

		return json_decode($result["body"]);
	}


	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Ezoic_Integration_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Ezoic_Integration_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/ezoic-integration-admin.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Ezoic_Integration_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Ezoic_Integration_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		//wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/ezoic-integration-admin.js', array( 'jquery' ), $this->version, false );

	}

}
