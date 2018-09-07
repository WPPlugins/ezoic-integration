<?php

require_once( dirname( __FILE__ ) . '/class-ezoic-integration-request-utils.php');
require_once( dirname( __FILE__ ) . '/interface-ezoic-integration-request.php');

class Ezoic_Integration_CURL_Request implements iEzoic_Integration_Request {
    private $request_data;

    public function __construct() {
        $this->request_data = \Ezoic_Integration_Request_Utils::GetRequestBaseData();
	}

    public function GetContentResponseFromEzoic( $final_content ) {
        return $this->requestDataFromEzoic($final_content);
    }

    public function requestDataFromEzoic($final_content) {
        $timeout = 5;

        $url = $_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
        $cache_key = md5($final_content);
    
        $curl = curl_init();

        $request_params = array(
            'cache_key' => $cache_key,
            'action' => 'get-index-series',
            //'content_url' => 'http://mathsucks.info/?ez_pub_site=1',
            'content_url' => $_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'],
            'request_headers' => $this->request_data["request_headers"],
            'response_headers' => $this->request_data["response_headers"],
            'http_method' => $this->request_data["http_method"],
            'ezoic_api_version' => $this->request_data["ezoic_api_version"],
            'ezoic_wp_integration_version' => $this->request_data["ezoic_wp_plugin_version"],
            'request_type' => 'cache_only',
        );

        if(!empty($_GET)){
		    $request_params = array_merge($request_params, $_GET);
        }

        //var_dump($request_params);
        
        $cookies = "";
        foreach( $_COOKIE as $key => $value ) {
            $cookies = $cookies.$key."=".$value.";";
        }
        $settings = array(
            CURLOPT_RETURNTRANSFER => 1,
            CURLOPT_COOKIE => $cookies,
            CURLOPT_URL => $this->request_data["ezoic_request_url"],
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTPHEADER => array('X-Wordpress-Integration: true', 'X-Forwarded-For' => $this->request_data["client_ip"],
            'Content-Type: application/x-www-form-urlencoded'),
            CURLOPT_POST => true,
            CURLOPT_HEADER => true,
            CURLOPT_POSTFIELDS => http_build_query($request_params)
        );
    
        $result = \Ezoic_Integration_Request_Utils::MakeCurlRequest($settings);
        //var_dump($result);
        if(  $this->nonValidCachedContent($result) || $result["error"] != "" ) {
            //Set content for non cached response
            $request_params['content'] = $final_content;
            $request_params['request_type'] = 'with_content';
            $settings[CURLOPT_POSTFIELDS] = http_build_query($request_params);
            //var_dump($request_params);
            $result = \Ezoic_Integration_Request_Utils::MakeCurlRequest($settings);
            //var_dump($result);
        }

        return $result;
    }

    private function nonValidCachedContent( $result ) {
		return ($result["status_code"] == 404 || $result["status_code"] == 400);
	}

    private function parseHeadersFromCurl($header_text) {
        $headers = array();
        foreach (explode("\r\n", $header_text) as $i => $line) {
            if ($i === 0)
                $headers['http_code'] = $line;
            else
            {
                $header_info = explode(': ', $line);
                if( count($header_info) == 2 ) {
                    $headers[$header_info[0]] = $header_info[1];
                }
            }
        }

        return $headers;
    }
}