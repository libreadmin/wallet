<?php
/**
 * 初始化
 */
namespace app\web\controller;

use app\web\model\SettingModel;
use app\web\model\ChainModel;
use app\web\model\CoinModel;
use app\web\model\VersionModel;

class Init extends BaseController
{
    /**
     * 初始值
     * @param string $type 类型，android安卓，iosIOS
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @param int $chain_version_time 链版本时间戳
     * @return \think\response\Json
     */
    public function default($type = '', $language = '', $chain_version_time = 0)
    {
        if ($type == 'android') {
            $type = '1';
        } elseif ($type == 'ios') {
            $type = '2';
        } else {
            return $this->json(400, '类型错误');
        }
        $setting_base_info = SettingModel::getItem('base');
        $setting_project_info = SettingModel::getItem('project');
        $chain_info = ChainModel::getByChainid($setting_project_info['default_chain_id']);
        if ($chain_version_time) {
            $chain_update = ChainModel::getAllByUpdateTime($chain_version_time);
        } else {
            $chain_update = [];
        }
        $token_list = CoinModel::getShowByChainid();
        $version_info = VersionModel::getVersion($type, $language);
        return $this->json(200, 'Success', [
            'name' => $setting_base_info['name'],
            'logo' => $setting_base_info['logo'],
            'email' => $setting_base_info['email'],
            'miss_default_image' => $setting_project_info['miss_default_image'],
            'wallet_default_name' => $setting_project_info['wallet_default_name'],
            'chain_default' => [
                'rpc_url' => $chain_info['rpc_url'] ?? '',
                'chainid' => $chain_info['chainid'] ?? '',
                'name' => $chain_info['name'] ?? '',
                'full_name' => $chain_info['full_name'] ?? '',
                'token_image' => $chain_info['token_image'] ?? '',
                'token_name' => $chain_info['token_name'] ?? '',
                'symbol' => $chain_info['symbol'] ?? '',
                'image' => $chain_info['image'] ?? '',
                'transaction_explorer_url' => $chain_info['transaction_explorer_url'] ?? '',
                'explorer_url_address' => $chain_info['explorer_url_address'] ?? '',
                'explorer_url_block' => $chain_info['explorer_url_block'] ?? '',
                'explorer_url_tx' => $chain_info['explorer_url_tx'] ?? '',
                'explorer_api' => $chain_info['explorer_api'] ?? '',
                'is_main' => $chain_info['is_main'] ?? 1
            ],
            'chain_update' => $chain_update,
            'chain_version_time' => time(),
            'token' => $token_list,
            'version' => $version_info
        ]);
    }
}
