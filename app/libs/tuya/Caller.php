<?php

	namespace App\libs\tuya;

	use App\Exceptions\TuyaApiException;
	use Illuminate\Support\Facades\Log;

	Class Caller
	{
	
		public function __construct( $config , $endpoints , $token = null )
		{
			$this->_config = $config;
			$this->_endpoints = $endpoints;
			$this->_token = $token;
		}
	
		public function send( $name , $args = [ ] )
		{
			if ( !array_key_exists( $name , $this->_endpoints ) )
			{
				throw new TuyaApiException( 'Method "' . $name . '" is not supported!', 150 );
			}
			$uri = $this->_endpoints[ $name ];
			preg_match( '/put_|get_|post_|delete_/' , $name , $matches );
			$request = str_replace( '_' , '' , $matches[ 0 ] );
			foreach ( $args as $arg )
			{
				if ( is_array( $arg ) )
				{
					if ( empty( $this->_payload ) )
					{
						$this->_payload = $arg;
					}
					else
					{
						$this->_sigHeaders = $arg;
					}
				}
				else
				{
					$uri = preg_replace( '/\{.*?\}/' , $arg , $uri , 1 );
				}
			}
			$request = new Request( $this->_config , $uri , $request , 
						$this->_token , $this->_payload , $this->_sigHeaders );
			return $request->call( );
		}
		
		protected $_payload = [ ];
		
		protected $_sigHeaders = [ ];
		
		protected $_token = '';
	}