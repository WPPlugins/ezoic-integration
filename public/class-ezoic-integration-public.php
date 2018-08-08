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

require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-ezoic-debug-data.php';
require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-ezoic-request-data.php';
require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-ezoic-request-filter.php';
require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-ezoic-response-data.php';
require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-ezoic-integration-endpoints.php';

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

	private $ezBustEndpointCacheParam = "ez_bust_wp_endpoint_cache";

	private $isEzDebug = false;

	private $isBustEndpointCache = false;

	private $isWPComSite = false;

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

		// Here we check if the site is hosted by pressable/wordpress.com
		// As long as we know we're hosted by this service we can adjust for
		// Buffer issues.
		if (function_exists('gethostname')) {
			$hostName = gethostname();
			if(strpos($hostName,'pressable.net') !== false) {
				$this->isWPComSite = true;
			}
		}

		if( isset($_GET[$this->ezDebugParam]) && $_GET[$this->ezDebugParam] == "1" ) {
			$this->isEzDebug = true;
		}

		if( isset($_GET[$this->ezBustEndpointCacheParam]) && $_GET[$this->ezBustEndpointCacheParam] == "1" ) {
			$this->isBustEndpointCache = true;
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
		//Gather final content from output buffer
		$final = $this->getBufferedFinalContent();

		$headers = getallheaders();

		$ez_req_filter = new \Ezoic_Request_Filter($headers, $this->isEzDebug) ;
		$ez_endpoints  = new \Ezoic_Integration_Endpoints();

		if( $this->isBustEndpointCache ) {
			$ez_endpoints->BustEndpointCache();
		}

	    if( $ez_req_filter->WeShouldReturnOrig() ) {
	    	//Do nothing this should just return our final content
		} elseif( $ez_endpoints->IsEzoicEndpoint() ) {
			//Make endpoint request here
			$response = $ez_endpoints->GetEndpointAsset();
			if( is_array($response) && isset($response['body']) ) {
				$headers = wp_remote_retrieve_header( $response, 'content-type' );
				if ( ! empty( $headers ) ) {
					status_header( 200 );
					header( "Content-type: {$headers}" );
				}

				$final = $response['body'];
			}
		} else {
			$ez_req = new \Ezoic_Request_Data();
			$response = $ez_req->GetContentResponseFromEzoic( $final );

			$ez_resp = new \Ezoic_Response_Data();
			$final = $ez_resp->HandleEzoicResponse( $final, $response );
		}
		
		if( $this->isEzDebug ) {
			$ez_debug = new \Ezoic_Debug_Data();
			$final .= $ez_debug->GetDebugInformation();
		}

	    echo $final;
	}

	private function getBufferedFinalContent() {
		$final = "";
		$levels = ob_get_level();
		$outputs = array();

		while( ob_get_level() >= $this->startBufferLevel ) {
			$outputs[] =  ob_get_clean();
		}

		//Are we hosted on pressable/wordpress.com
		//if so, lets reverse our buffers
		if( $this->isWPComSite ) {
			$outputs = array_reverse($outputs);
		}

		foreach($outputs as $output) {
			$final .= $output;
		}

		return $final;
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
