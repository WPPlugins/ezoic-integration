<?php
require_once( dirname( __FILE__ ) . '/interface-ezoic-integration-content-collector.php');

class Ezoic_Integration_Buffer_Content_Collector implements iEzoic_Integration_Content_Collector {

    public function __construct() {

    }

    public function GetOrigContent() {
        return $this->getBufferedFinalContent();
    }
    
    private function getBufferedFinalContent() {
		$final = "";
		$levels = ob_get_level();
		$outputs = array();

		while( ob_get_level() >= 1 ) {
			$outputs[] =  ob_get_clean();
		}

		$outputs = array_reverse($outputs);

		foreach($outputs as $output) {
			$final .= $output;
		}

		return $final;
	}

}