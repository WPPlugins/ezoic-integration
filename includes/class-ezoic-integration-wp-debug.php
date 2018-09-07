<?php

require_once( dirname( __FILE__ ) . '/interface-ezoic-integration-debug.php');

class Ezoic_Integration_WP_Debug implements iEzoic_Integration_Debug {
    private $ezHeaders;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.1.0
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct() {
    }

    public function GetDebugInformation() {
		global $wp;
		$home_url = home_url( $wp->request );
		$buffer_num = $this->startBufferLevel;
        $current_url = add_query_arg( $_SERVER['QUERY_STRING'], '', home_url( $wp->request ) );

		$data = array();

		if(function_exists('get_plugins')) {
			$data['plugins'] = get_plugins();
		}

		if(function_exists('phpversion')) {
			$data['php_version'] = phpversion();
		}

        $debug_content = "Home url: " . $home_url . "\n" . "Ez Buffer level: " . $buffer_num . "\n" . "Current URL : " . $current_url;
		$debug_content .= print_r($data, true);
		return "<!-- " . $debug_content . "-->";
    }
	
	public function WeShouldDebug() {
		if( isset($_GET["ez_wp_debug"]) && $_GET["ez_wp_debug"] == "1" ) {
			return true;
		}

        return false;
    }
}