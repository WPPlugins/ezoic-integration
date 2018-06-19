<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://ezoic.com
 * @since      1.0.0
 *
 * @package    Ezoic_Integration
 * @subpackage Ezoic_Integration/public
 */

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
class Ezoic_Integration_Public {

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

	private $output;

	private $numCallbacks;

	private $ezHeaders;

	private $startBufferLevel;

	private $ezDebugParam = "ez_wp_debug";

	private $isEzDebug = false;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;
		$this->output = '';
		$this->numCallbacks = 0;

		if( isset($_GET[$this->ezDebugParam]) && $_GET[$this->ezDebugParam] == "1" ) {
			$this->isEzDebug = true;
		}

	}

	public function ez_callback($data) {
		$this->numCallbacks++;
		return $data;
	}

	public function ez_buffer_start() {
		ob_start(array($this, "ez_callback"));
		$this->startBufferLevel = ob_get_level();
	}

	public function ez_buffer_end() {
		$final = '';

		$levels = ob_get_level();

		while( ob_get_level() >= $this->startBufferLevel ) {
			$final .= ob_get_clean();
		}

	    $headers = getallheaders();

	    if( is_admin() 
			|| isset($headers['x-middleton'])
			|| $this->isSpecialContentType($headers)
	    	|| $this->isSpecialRoute() 
	    	|| $_SERVER['REQUEST_METHOD'] === 'POST'
	    	|| $_SERVER['REQUEST_METHOD'] === 'PUT'
			|| $_SERVER['REQUEST_METHOD'] === 'DELETE'
			|| $this->isEzDebug) {
	    	//Do nothing this should just return our final content
	    } else {

	    	$cache_key = md5($final);
	    	//Create proper request data structure
	    	$request = $this->buildEzoicRequest($cache_key);
	    	//Attempt to retrieve cached content
	    	$result = $this->getCachedContentEzoicResponse( $request );

	    	if( is_wp_error($result) || $this->nonValidCachedContent($result) ) {
	    		//Send content to ezoic and return back altered content
	    		$result = $this->getNonCachedContentEzoicResponse($final, $request);
	    	}

	    	if( !is_wp_error($result) || $this->isBadRequestCode($request) ) {
			   	//Get headers and add them to the response
				$this->ezHeaders = wp_remote_retrieve_headers( $result );
				$this->alter_response_headers();

				//Replace final content with ezoic content
				//$final = $result;
				if( is_array($result) && isset($result['body']) ) {
					$final = $result['body'];
				} else {
					$final = $result;
				}
				
	    	} else {
	    		$final = $final . "<!-- " . $result->get_error_message() . " -->";
	    	}

		}
		
		if( $this->isEzDebug ) {
			$final .= $this->getDebugInformation();
		}

	    echo $final;

	    //End buffer and return final content.
		//ob_end_flush();
	}

	private function isBadResponseCode( $result ) {
		if( $result['response']['code'] != 200 ) {
			return true;
		}

		return false;
	}

	private function nonValidCachedContent( $result ) {
		return ($result['response']['code'] == 404 || $result['response']['code'] == 400);
	}

	private function getServerAddress() {
        $protocol = isset($_SERVER["HTTPS"]) ? 'https' : 'http';
	    return "{$protocol}://g.ezoic.net/wp/data.go";
	}

	private function buildEzoicRequest( $cache_key ) {
		global $wp;
		$current_url = add_query_arg( $_SERVER['QUERY_STRING'], '', home_url( $wp->request ) );

		//Build proper cookies for WP remote post
		$cookies = array();
		foreach ( $_COOKIE as $name => $value ) {
			if(is_array($value)) {
				foreach( $value as $key => $inner_value ) {
					if(is_string($inner_value)) {
						$cookies[] = new WP_Http_Cookie( array( 'name' => $name . '[' . $key . ']', 'value' => $inner_value ) );
					}
				}
			} else {
				if(is_string($value)) {
					$cookies[] = new WP_Http_Cookie( array( 'name' => $name, 'value' => $value ) );
				}
			}
		}
		

		if(!empty($_GET)){
		    $request_params = array_merge(array(
                'cache_key' => $cache_key,
                'action' => 'get-index-series',
                'content_url' => $current_url,
            ), $_GET);
		} else {
		    $request_params = array(
                'cache_key' => $cache_key,
                'action' => 'get-index-series',
                'content_url' => $current_url,
            );
		}

		$headers = getallheaders();
		unset($headers["Content-Length"]);
		$headers['X-Wordpress-Integration'] = 'true';
	    $request = array(
	    	'timeout' => 45,
	        'body' => $request_params,
            'headers' => $headers,
            'cookies' => $cookies
        );

	    return $request;
	}

	private function getCachedContentEzoicResponse( $request ) {
        $request['body']['request_type'] = 'cache_only';
		$result = wp_remote_post($this->getServerAddress(), $request);

		if( is_wp_error($result) ) {
			return  $result;
		}

		return $result;
	}

	private function getNonCachedContentEzoicResponse( $final, $request ) {

		//Set content for non cached response
		$request['body']['content'] = $final;
		$request['body']['request_type'] = 'with_content';

		$result = wp_remote_post($this->getServerAddress(), $request);

		if( is_wp_error($result) ) {
			return  $final . $result->get_error_message($result->errors[0]);
		}

		return $result;
	}

	private function alter_response_headers() {
		if( !is_null($this->ezHeaders) ){

			$headers = array();

			if( is_array($this->ezHeaders) ) {
				$headers = $this->ezHeaders;
			} else {
				$headers = $this->ezHeaders->getAll();
			}

			foreach( $headers as $key => $header ) {
				//Avoid content encoding as this will cause rendering problems
				if( $key !== 'content-type' && $key !== 'content-encoding' && $key !== 'set-cookie' ) {
					if( is_array($header) ) {
						foreach( $header as $subheader) {
							header($key . ': ' . $subheader, false);
						}
					} else {
						header($key . ': ' . $header);
					}

				}

				if( $key == 'set-cookie' ) {
					if( is_array($header) ) {
						foreach( $header as $setCookieHeader) {
							header($key . ': ' . $setCookieHeader, false);
						}
					}
				}
			}
		}
	}

	private function isSpecialRoute() {
		global $wp;

		$request_path = '';

		if( $_SERVER['QUERY_STRING'] == NULL ) {
			$request_path = $_SERVER['SCRIPT_NAME'];
		} else {
			$request_path = $_SERVER['QUERY_STRING'];
		}

		$current_url = add_query_arg( $request_path, '', home_url( $wp->request ) );

		if( preg_match('/(.*\/wp\/v2\/.*)/', $current_url) ) {
			return true;
		}

		if( preg_match('/(.*wp-login.*)/', $current_url) ) {
			return true;
		}

		if( preg_match('/(.*wp-admin.*)/', $current_url) ) {
			return true;
		}

		if( preg_match('/(.*wp-content.*)/', $current_url) ) {
			return true;
		}

		return false;
	}

	private function isSpecialContentType($headers) {
		if(isset($headers['Accept'])) {
			$contentType = $headers['Accept'];

			if( is_array($contentType) ) {
				foreach( $contentType as $name => $value ) {
					if( $value == "application/json" ) {
						return true;
					}
				}
			}

		}

		return false;
	}

	private function getDebugInformation() {
		global $wp;
		$home_url = home_url( $wp->request );
		$buffer_num = $this->startBufferLevel;
		$current_url = add_query_arg( $_SERVER['QUERY_STRING'], '', home_url( $wp->request ) );

		$debug_content = "Home url: " . $home_url . "\n" . "Ez Buffer level: " . $buffer_num . "\n" . "Current URL : " . $current_url;
		return "<!-- " . $debug_content . "-->";
	}

	public function ez_set_cookies() {

	}

	public function ez_flush_rules() {
		$rules = get_option( 'rewrite_rules' );

		if( !isset( $rules['cupcakewizard/(.*?)/(.+?)'] ) ) {
			global $wp_rewrite;
			$wp_rewrite->flush_rules();
		}
	}

	public function add_routing_rewrite_rules( $rules ) {
		$newrules = array();
		$newrules['cupcakewizard/(.*?)/(.+?)'] = 'index.php?ezroute=$matches[1]&ezarg=$matches[2]';
	}

	public function ez_query_vars( $vars ) {
	    array_push($vars, 'ezroute', 'ezarg');
	    return $vars;
	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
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

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/ezoic-integration-public.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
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

		//wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/ezoic-integration-public.js', array( 'jquery' ), $this->version, false );

	}

}
