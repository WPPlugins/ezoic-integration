<?php
namespace Ezoic_Namespace;

class Ezoic_Integrator {
    private $ezRequest;
    private $ezResponse;
    private $ezContentCollector;
    private $ezFilter;
    private $ezEndpoints;
    private $ezDebug;

    private $ezBustEndpointCacheParam = "ez_bust_wp_endpoint_cache";

    public function __construct(iEzoic_Integration_Request $request,
                                iEzoic_Integration_Response $response,
                                iEzoic_Integration_Content_Collector $contentCollector,
                                iEzoic_Integration_Filter $filter,
                                iEzoic_Integration_Endpoints $endpoints,
                                iEzoic_Integration_Debug $debug ) {
        $this->ezRequest = $request;
        $this->ezResponse = $response;
        $this->ezContentCollector = $contentCollector;
        $this->ezFilter = $filter;
        $this->ezEndpoints = $endpoints;
        $this->ezDebug = $debug;
    }

    public function ApplyEzoicMiddleware() {
		//Get Orig Content
        $orig_content = $this->ezContentCollector->GetOrigContent();
        
        if( isset($_GET[$this->ezBustEndpointCacheParam]) && $_GET[$this->ezBustEndpointCacheParam] == "1" ) {
			$this->ezEndpoints->BustEndpointCache();
		}

	    if( $this->ezFilter->WeShouldReturnOrig() ) {
            if ( $this->ezDebug->WeShouldDebug() ) {
                $orig_content .= $this->ezDebug->GetDebugInformation();
            }
	    	//Do nothing this should just return our final content
        } elseif( $this->ezEndpoints->IsEzoicEndpoint() ) {
            $orig_content = $this->ezEndpoints->GetEndpointAsset();
        } elseif( $this->ezDebug->WeShouldDebug() ) {
			$orig_content .= $this->ezDebug->GetDebugInformation();
		} else {
            $response = $this->ezRequest->GetContentResponseFromEzoic( $orig_content );
			$orig_content = $this->ezResponse->HandleEzoicResponse( $orig_content, $response );
		}

        //Remove white space from front and back of html/xml content to prevent xml errors on map
	    echo trim($orig_content);
    }
}