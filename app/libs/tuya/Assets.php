<?php

namespace App\libs\tuya;

use App\Exceptions\BadRequest;
use App\Exceptions\TuyaApiException;
use App\Helpers\AppHelper;
use App\Http\Controllers\Auth\AuthController;
use App\Models\User;

class Assets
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
        'post_add_assets'               => '/v1.0/iot-02/assets',
        'put_modify_assets'             => '/v1.0/iot-02/assets/{asset_id}',
        'delete_assets'                 => '/v1.0/iot-02/assets/{asset_id}',
        'get_information_assets'        => '/v1.0/iot-02/assets/{asset_id}',
        'get_device_assets'             => '/v1.0/iot-02/assets/{asset_id}/devices',
        'get_sub_assets'                => '/v1.0/iot-02/assets/{asset_id}/sub-assets',
        'post_cross_level_sub_assets'   => '/v1.1/iot-02/cross-level-sub-assets',
        'get_users_assets'              => '/v1.0/iot-03/users/{uid}/assets',
        'get_auth_user_list'            => '/v1.0/iot-03/{asset_id}/authorized_users',
        'post_authorize_user'           => '/v1.0/iot-03/assets/actions/user-authorized',
        'post_unauthorize_user'         => '/v1.0/iot-03/users/{uid}/actions/assets-unauthorized',
        'post_transfer_device'		    => '/v1.0/iot-03/assets/devices/{device_id}/actions/transfer', //не работает через IP вне Китая - path invalid
        'delete_device'                 => '/v1.0/iot-03/devices/{device_id}'
    ];
    
    /**
     * Получение списка всех сущностей от Tuya по нужному методу
     *
     * @param AppHelper $aHelper
     * @param string $method 
     * @param array $body
     * @param int $params 
     * 
     * @return array
     */
    public function getAssetsList(AppHelper $aHelper, string $method, array $body, int $params = null):array
    {
        $assetsList = [];
        $hasNext = false;
        $lastRowKey = null;
        $body['page_size'] = $aHelper->getPageSize();
        do {
            try {
                if (!empty($assetsList)) {
                    $body['last_row_key'] = $lastRowKey;
                }
                $assets = $aHelper->takeResult($this->{$method}($params, $body));
                $hasNext = $assets->has_next;
                $lastRowKey = isset($assets->last_row_key) ? $assets->last_row_key : null;
                foreach ($assets->list as $asset) {
                    $assetsList[$asset->asset_id] = ['ext_id' => $asset->asset_id, 'name' => $asset->asset_name];
                }
            } catch (TuyaApiException $e) {
                throw new BadRequest(
                    "Cant get the assets list", 150
                );
            }
        } while ($hasNext === true);
        return $assetsList;
    }
    
    
    /**
     * Создание нового ассетса в Tuya
     * 
     * @param AppHelper $aHelper
     * @param string $assetName
     * @param string $parentExtId (если не передано то будет создана компания)
     * @throws BadRequest
     * 
     * @return string
     */
    public function postAsset(AppHelper $aHelper, string $assetName, string $parentExtId = null):string
    {
        $extId = '';
        try {
            $extId = $aHelper->takeResult(
                $this->post_add_assets([
                    'name' => $assetName,
                    'parent_asset_id' => $parentExtId
                ])
            );
            $adminExtId = User::whereName('Admin')
                ->pluck('ext_id')
                ->first();
            if ($adminExtId) {
                $this->post_authorize_user([
                    'asset_id' => $extId,
                    'uid' => $adminExtId
                ]);
            }
            $user = AuthController::getUserInfo(request()->bearerToken());
            if ($user->ext_id !== $adminExtId) {
                $this->post_authorize_user([
                    'asset_id' => $extId,
                    'uid' => $user->ext_id
                ]);
            }
        } catch (TuyaApiException $e) {
            if (isset($e->getData()->msg) && str_contains($e->getData()->msg, 'exists')) {
                throw new BadRequest(
                    "Asset with name '{$assetName}' already exists", 412
                );
            } else {
                throw new BadRequest(
                    "Cant add new asset", 150
                );
            }
        }
        return $extId;
    }
}