<?php


/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Ezoic_Integration
 * @subpackage Ezoic_Integration/public
 * @author     Ezoic Inc. <support@ezoic.com>
 */
class Ezoic_Debug_Data {

    private $ezHeaders;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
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

}
