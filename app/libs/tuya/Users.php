<?php

namespace App\libs\tuya;

class Users
{
    public function __construct( $config , $token )
    {
        $this->_config = $config;
        $this->_token = $token;
    }
    
    public function __call( $name , $args = [ ] )
    {
        $request = new Caller( $this->_config , $this->_endpoints , $this->_token );
        return $request->send( $name , $args );
    }

    protected $_token = '';
    
    protected $_endpoints = 
    [
        'get_assets_user'       => '/v1.0/iot-03/users/{uid}/assets',
        'post_register_user'    => '/v1.0/iot-02/users',
        'delete_user_account'   => '/v1.0/iot-02/users/{user_id}',
        'get_information_id'	=> '/v1.0/iot-02/users/{user_id}',
        'get_information_page'  => '/v1.1/iot-02/users',
        'put_modify_user'       => '/v1.1/iot-02/users/{user_id}',
        'put_modify_password'   => '/v1.0/iot-02/users/{user_id}',
        'put_reset_password'    => '/v1.0/iot-02/users/reset-password',
        'delete_user'			=>	'/v1.0/devices/{device_id}/users/{user_id}' ,
		'delete_group'			=>	'/v1.0/device-groups/{group_id}' ,
    ];
}
