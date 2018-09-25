<?php
namespace Ezoic_Namespace;

class Ezoic_Integration_Cache_Endpoints implements iEzoic_Integration_Endpoints {
    private $endpoints;
    private $tableName;
    private $cacheTime;
    private $request_url;
    private $current_endpoint;
    private $protocol;
    private $filePath;
    private $ip;

    public function __construct() {
        $this->filePath = dirname( __FILE__ ) ."/endpoints/cache.json";

        //Cache endpoints for 24hours
        $this->cacheTime = 86400;

        $this->protocol = isset($_SERVER["HTTPS"]) ? 'https' : 'http';
        $this->request_url = "{$this->protocol}://g.ezoic.net/wp/endpoints.go";
        $this->ip = "";

        if ( ! empty( $_SERVER['HTTP_CLIENT_IP'] ) ) {
            $this->ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif ( ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
            //to check ip is pass from proxy
            $this->ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $this->ip = $_SERVER['REMOTE_ADDR'];
        }
    }

    public function BustEndpointCache() {
        if( file_exists($this->filePath) ) {
            unlink($this->filePath);
        }
    }

    public function IsEzoicEndpoint() {
		$request_path = '';

		if( $_SERVER['QUERY_STRING'] == NULL ) {
			$request_path = $_SERVER['SCRIPT_NAME'];
		} else {
			$request_path = $_SERVER['QUERY_STRING'];
        }
        
        $current_url = "{$this->protocol}://" . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"];
        
        //Make sure we have our endpoints available eh?
        $this->getEndpoints();
        
        if( is_array($this->endpoints) ) {
            foreach($this->endpoints as $endpoint) {
                $matches = array();
                if( preg_match('/('. preg_quote($endpoint, '/') .'.*)/', $current_url, $matches) ) {
                    if( isset($matches[0]) ) {
                        $this->current_endpoint = str_replace("/?", "?", $matches[0]);
                    } else {
                        $this->current_endpoint = $endpoint;
                    }
                    
                    return true;
                }
            }
        }


        return false;
    }

    public function GetEndpointAsset() {
        $response = $this->curlRequestEndpointsFromEzoic();

        if( is_array($response) && isset($response['body']) ) {
            $final = $response['body'];
            $headers = $response['headers'];
            if(!empty($headers)) {
                status_header(200);
	            if(is_array($headers) || is_object($headers)) {
		            foreach ( $headers as $key => $header ) {
			            $this->handleHeaderObject( $key, $header );
		            }
	            } else {
		            header("Content-type: {$headers}");
	            }
            }
            return $response['body'];
        }

        return "";
    }

    private function getEndpoints() {
        $result = $this->getEndpointsFromFile();

        if( $result == false ) {
            $this->getEndpointsFromServer();
            $this->storeEndpointsToFile();
        }
    }

    private function getEndpointsFromServer() {
        $settings = array(
            CURLOPT_RETURNTRANSFER => 1,
            CURLOPT_URL => $this->request_url,
            CURLOPT_TIMEOUT => 5,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTPHEADER => array('Referrer' => "{$this->protocol}://" . $_SERVER["HTTP_HOST"],
            'X-Forwarded-for' => $this->ip),
            CURLOPT_POST => true,
            CURLOPT_HEADER => true
        );

        $result = Ezoic_Integration_Request_Utils::MakeCurlRequest($settings);
        var_dump($result);
        $this->endpoints = array();

        if( $result["status_code"] != 200 ) {
            return;
        }

        $ez_data = json_decode($result["body"]);
        if( $ez_data->result === "true" ) {
            foreach($ez_data->endpoints as $endpoint) {
                $this->endpoints[] = $endpoint;
            }
        }
    }

    private function curlRequestEndpointsFromEzoic() {
        $timeout = 5;

        $url = "{$this->protocol}://g.ezoic.net" . $this->current_endpoint;

        $settings = array(
            CURLOPT_RETURNTRANSFER => 1,
            CURLOPT_URL => $url,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTPHEADER => array('Referrer' => "{$this->protocol}://" . $_SERVER["HTTP_HOST"],
            'X-Forwarded-for' => $this->ip),
            CURLOPT_POST => true,
            CURLOPT_HEADER => true
        );
        
        return Ezoic_Integration_Request_Utils::MakeCurlRequest($settings);
    }

    private function getEndpointsFromFile() {
        if( file_exists($this->filePath) && is_readable($this->filePath) ) {
            $cacheContent = file_get_contents($this->filePath);
            $content = json_decode($cacheContent, true);
            if(is_array($content) && isset($content["cache_time"]) && isset($content["endpoints"]) ) {
                if(count($content["endpoints"]) == 0) {
                    return false;
                }
                $this->endpoints = $content["endpoints"];
                return true;
            }
        }

        return false;
    }

    private function storeEndpointsToFile() {
        $cacheContent = array( "cache_time" => $this->cacheTime, "endpoints" => $this->endpoints);
        $fileContents = json_encode($cacheContent);

	    if ( ( $handle = fopen( $this->filePath, 'w' ) ) !== false ) {
		    fwrite( $handle, $fileContents );
		    fclose( $handle );
	    }
    }

	private function handleHeaderObject($key, $header) {
		if( is_array($header) ) {
			foreach( $header as $subheader) {
				header($key . ': ' . $subheader, false);
			}
		} else {
			header($key . ': ' . $header);
		}
	}

}