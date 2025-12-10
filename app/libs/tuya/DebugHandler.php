<?php

	namespace App\libs\tuya;
	use Illuminate\Support\Facades\Log;

	Class DebugHandler
	{
		public function __construct( $config )
		{
			$this->_config = $config;
		}
	
		public function output( $msg , $data = null )
		{
		    if (!isset($this->_config[ 'debug' ]) || !$this->_config[ 'debug' ]) { 
		        return;
		    }
			
			switch ($this->_config[ 'debug' ]) {
			case 'log':
			    Log::channel('tuya')->debug(
			        $msg,
    			    [
        			    'systemPlace'    => Request()->getPathInfo(),
        			    'additionalInfo' => $data
    			    ]
			    );
			    break;
			case 'print':
			    if ( $data ) {
			        echo $msg;
			        echo "\n" . print_r( $data , true ) . "\n";
			        return;
			    }
			    echo $msg . "\n";
			    break;
			}
		}
	}