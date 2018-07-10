<?php

/**
 * Fired during plugin activation
 *
 * @link       https://ezoic.com
 * @since      1.0.0
 *
 * @package    Ezoic_Integration
 * @subpackage Ezoic_Integration/includes
 */
require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-ezoic-integration-endpoints.php';
/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Ezoic_Integration
 * @subpackage Ezoic_Integration/includes
 * @author     Ezoic Inc. <support@ezoic.com>
 */
class Ezoic_Integration_Activator {
	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {

		//Create endpoints db table
		$ez_endpoints  = new \Ezoic_Integration_Endpoints();
		$sql = $ez_endpoints->GetTableCreateStatement();
		$current_version = $ez_endpoints->GetTableVersion();
		$installed_version = get_option('ezoic_db_option');

		if( $installed_version !== $current_version ) {
			require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
			dbDelta( $sql );
			update_option('ezoic_db_version', $current_version);	
		}
		
		//Find all plugins
		// Check if get_plugins() function exists. This is required on the front end of the
		// site, since it is in a file that is normally only loaded in the admin.
		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$data = array();

		$data['plugins'] = get_plugins();
		
		$data['php_version'] = phpversion();

		//Get const info
		//$data['defined_consts'] = get_defined_constants(true);

		//Find the server type
		// if ( isset( $_SERVER['SERVER_SOFTWARE'] ) ) { // WPCS: input var ok
		// 	$server = explode( ' ', wp_unslash( $_SERVER['SERVER_SOFTWARE'] ) ); // WPCS: sanitization ok, input var ok
		// 	$server = explode( '/', reset( $server ) );
		// } else {
		// 	$server = array( '' );
		// }

		// if ( isset( $server[1] ) ) {
		// 	$server_version = $server[1];
		// } else {
		// 	$server_version = null;
		// }

		// if ( isset( $_SERVER['SERVER_ADDR'] ) ) { // WPCS: input var ok
		// 	$address = wp_unslash( $_SERVER['SERVER_ADDR'] ); // WPCS: sanitization ok, input var ok
		// } else {
		// 	$address = null;
		// }

		// $data['server'] = array(
		// 	'name'    => $server[0],
		// 	'version' => $server_version,
		// 	'address' => $address,
		// 	'host'    => null,
		// 	'OS'      => null,
		// );		
		
		//Is Activation
		$isActivation = true;
		$activator = new Ezoic_Integration_Activator();
		$request = $activator->buildIntegrationCheckEzoicRequest($data, $isActivation);
		//Gather debug information
		$activator->storeDebugInfo($request);
	}

	private function getServerAddress() {
        $protocol = isset($_SERVER["HTTPS"]) ? 'https' : 'http';
	    return "{$protocol}://svc.ezoic.com/pub/utils/wp_integration/ezwp.php/?auth_token=ez5Y42xmzi8ypZuCR521vngJrQLmzmVhV8cSGKkXn8meI94t8FcVHi48nJz";
	}

	private function buildIntegrationCheckEzoicRequest($debug_data_array, $isActivated) {
		global $wp;
		$domain = home_url( $wp->request );

		$domain = parse_url($domain);
		$domain = $domain['host'];

		$request_params = array(
            'action' => 'activate-store-debug',
			'domain' => $domain,
			'debug_information' => $debug_data_array,
			'time' => time(),
        );

	    $request = array(
	    	'timeout' => 45,
			'body' => $request_params,
			'method' => 'POST',
        );

	    return $request;
	}

	private function storeDebugInfo( $request ) {

		$result = wp_remote_post($this->getServerAddress(), $request);

		if( is_wp_error($result) ) {

			return  array("result"=>false);
		}

		return json_decode($result["body"]);
	}

}
