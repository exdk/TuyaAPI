<?php

namespace App\libs\tuya;

class Statistics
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
        'get_statistics_total'		=>	'/v1.0/devices/{device_id}/statistics/total' ,
        'get_statistic_type'		=>	'/v1.0/devices/{device_id}/all-statistic-type' ,
        'get_statistics_quarters'	=>	'/v1.0/devices/{device_id}/statistics/quarters' ,
        'get_statistics_hours'		=>	'/v1.0/devices/{device_id}/statistics/hours' ,
        'get_statistics_days'		=>	'/v1.0/devices/{device_id}/statistics/days' ,
        'get_statistics_weeks'		=>	'/v1.0/devices/{device_id}/statistics/weeks' ,
        'get_statistics_months'		=>	'/v1.0/devices/{device_id}/statistics/months',
        'get_energy'                =>  '/v1.0/iot-03/energy/{energy_type}/devices/statistics-trend'
    ];
}
