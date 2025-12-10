<?php
namespace App\libs\tuya;	

use App\Exceptions\TuyaApiException;
use Illuminate\Support\Facades\Cache;

Class TuyaApi
{
	public function __construct( $config )
	{
		$this->_config = array_merge( $this->_config , $config );
		$accessToken = $this->awaitToken('TApiAccessToken');
		if ($accessToken) {
		    $this->_token = $accessToken;
		} else {
		    Cache::put('TapiAwaitToken', true, 5);
    		$refreshToken = Cache::get('TApiRefreshToken');
    		if ($refreshToken) {
    		    $receivedTokenDat = $this->token()->get_refresh($refreshToken);
    		} else {
    		    $receivedTokenDat = $this->token()->get_new();
    		}
    		if (!isset($receivedTokenDat->success)) {
    		    throw new TuyaApiException("No connection to the API", 150);
    		} elseif ($receivedTokenDat->success != true) {
    		    $debug = new DebugHandler( $this->_config );
    		    if ($refreshToken) {
    		        $debug->output('clearing refresh token', [
                        'Refresh Token' => $refreshToken,
                        'Access Token' => $accessToken
                    ]);
    		        Cache::forget('TApiRefreshToken');
    		    }
    		    if ($accessToken) {
    		        $debug->output('clearing access token', [
                        'Refresh Token' => $refreshToken,
                        'Access Token' => $accessToken
                    ]);
    		        Cache::forget('TApiAccessToken');
    		    }
    		    throw new TuyaApiException("API connect error: " . $receivedTokenDat->msg, 150);
    		}
    		Cache::put(
    		    'TApiAccessToken', 
    		    $receivedTokenDat->result->access_token, 
    		    round($receivedTokenDat->result->expire_time * 0.8)
    		);
    		Cache::put(
    		    'TApiRefreshToken', 
    		    $receivedTokenDat->result->refresh_token, 
    		    $receivedTokenDat->result->expire_time - 1
    		);
    		Cache::forget('TapiAwaitToken');
    		$this->_token = $receivedTokenDat->result->access_token;
		}
	}
	
	private function awaitToken($tokenCacheName) {
	    if (Cache::get('TapiAwaitToken')) {
	        (new DebugHandler( $this->_config ))->output('Await token');
	        usleep(250000);
	        return $this->awaitToken($tokenCacheName);
        } else {
	        return Cache::get($tokenCacheName);
	    }
	}
	
	public function devices()
	{
		return new Devices( $this->_config , $this->_token );
	}

	public function statistics()
	{
		return new Statistics( $this->_config , $this->_token );
	}

	public function users()
	{
		return new Users( $this->_config , $this->_token );
	}

	public function assets()
	{
		return new Assets( $this->_config , $this->_token );
	}

	public function token()
	{
		return new Token( $this->_config );
	}

	public function __get( $name )
	{
		return $this->$name( );
	}
	
	protected $_config = 
	[
		'accessKey' 	=> '' ,
		'secretKey' 	=> '' ,
		'baseUrl'		=> '' ,
		'debug'			=> false ,
		'associative'	=> false
	];

	protected $_token;
}	