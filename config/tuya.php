<?php
/**
 * Получение параметров от TuyaAPI из .env
 * Вывод: config('tuya.config');
 */
return [
    'config' => [
        'accessKey' 	=> env('TUYA_ACCESS_KEY', ''),
        'secretKey' 	=> env('TUYA_SECRET_KEY', ''),
        'baseUrl'		=> env('TUYA_BASE_URL', ''),
        'debug'    		=> env('TUYA_DEBUG', false)
    ],
];

