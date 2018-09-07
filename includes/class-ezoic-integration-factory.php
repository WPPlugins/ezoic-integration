<?php

require_once( dirname( __FILE__ ) . '/ezoic-integration-classes.php');

//Needed for nginx servers
if (!function_exists('getallheaders')) {
    function getallheaders() {
	    $headers = array();
	    foreach ($_SERVER as $name => $value) {
	        if (substr($name, 0, 5) == 'HTTP_') {
	            $headers[str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))))] = $value;
	        }
	    }
	    return $headers;
    }
}

if( !isset($GLOBALS['EZOIC_CALL_COUNT']) ) {
    $GLOBALS['EZOIC_CALL_COUNT'] = 0;
}

class Ezoic_Integration_Factory {
    private $cacheIdentifier;
    private $cacheType;
    public function __construct() {
        $this->cacheIdentifier = new \Ezoic_Integration_Cache_Identifier();
    }

    public function NewEzoicIntegrator($cacheType) {
        $this->cacheType = $cacheType;
        $GLOBALS['EZOIC_CALL_COUNT'] += 1;
        if( $cacheType != \Ezoic_Cache_Type::NO_CACHE) {
            ob_start();
            //echo "we are caching";
        } else {
            //echo "we are not caching";
        }
        
        return new \Ezoic_Integrator($this->NewEzoicRequest(),
                                     $this->NewEzoicResponse(),
                                     $this->NewEzoicContentCollector(),
                                     $this->NewEzoicFilter(),
                                     $this->NewEzoicEndpoint(),
                                     $this->NewEzoicDebug()
                                    );
    }
    
    private function NewEzoicRequest() {
        global $wp;
        if( $this->cacheType != \Ezoic_Cache_Type::NO_CACHE ) {
            //echo "we are curl request";
            return new \Ezoic_Integration_CURL_Request();
        }

        return new \Ezoic_Integration_WP_Request();
    }

    private function NewEzoicResponse() {
        if( $this->cacheType != \Ezoic_Cache_Type::NO_CACHE ) {
            //echo "we are curl response";
            return new \Ezoic_Integration_CURL_Response();
        }

        return new \Ezoic_Integration_WP_Response();
    }

    private function NewEzoicFilter() {
        if( $this->cacheType != \Ezoic_Cache_Type::NO_CACHE ) {
            //echo "we are cache filter";
            return new \Ezoic_Integration_Cache_Filter(getallheaders(), false);
        }

        return new \Ezoic_Integration_WP_Filter(getallheaders(), false);
    }

    private function NewEzoicContentCollector() {
        if( $this->cacheType == \Ezoic_Cache_Type::HTACCESS_CACHE ) {
            //echo "we are file collecting";
            return new \Ezoic_Integration_File_Content_Collector();
        }

        return new \Ezoic_Integration_Buffer_Content_Collector();
    }

    private function NewEzoicDebug() {
        if( $this->cacheType != \Ezoic_Cache_Type::NO_CACHE ) {
            //echo "we are cache debug";
            return new \Ezoic_Integration_Cache_Debug();
        }

        return new \Ezoic_Integration_WP_Debug();
    }

    private function NewEzoicEndpoint() {
        if( $this->cacheType != \Ezoic_Cache_Type::NO_CACHE ) {
            //echo "we are cache endpoints";
            return new \Ezoic_Integration_Cache_Endpoints();
        }

        return new \Ezoic_Integration_WP_Endpoints();
    }
}