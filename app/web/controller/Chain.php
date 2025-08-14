<?php
/**
 * 链
 */
namespace app\web\controller;

use app\web\model\ChainModel;
use app\web\model\RpcModel;
use app\web\model\SettingModel;
use app\common\service\Web3Service;

class Chain extends BaseController
{
    /**
     * 获取全部链
     * @param string|int $is_main 是否主网，0否，1是，空全部
     * @return \think\response\Json
     */
    public function all($is_main = '')
    {
        $setting_project_info = SettingModel::getItem('project');
        $chain_list = ChainModel::getAll($is_main);
        foreach ($chain_list as &$chain_info) {
            if ($setting_project_info['default_chain_id'] == $chain_info['chainid']) {
                $chain_info['is_default'] = 1;
            } else {
                $chain_info['is_default'] = 0;
            }
        }
        return $this->json(200, 'Success', [
            'chain' => $chain_list,
            'chain_version_time' => time()
        ]);
    }
    /**
     * 根据rpc地址获取详情
     * @param string $rpc_url RPC地址
     * @return \think\response\Json
     */
    public function getInfo($rpc_url = '')
    {
        $chainid = Web3Service::getChainIdByRpcUrl($rpc_url);
        if ($chainid) {
            return $this->json(200, 'Success', [
                'chainid' => $chainid
            ]);
        }
        return $this->json(400, 'Not found');
    }
    /**
     * 获取全部rpc地址
     * @param string $chainid 链ID
     * @return \think\response\Json
     */
    public function getAllRpc($chainid = '')
    {
        $chainid = trim($chainid);
        if (empty($chainid)) {
            return $this->json(400, 'Parameter error');
        }
        $rpc_list = RpcModel::getAllByChainid($chainid);
        return $this->json(200, 'Success', [
            'rpc' => $rpc_list
        ]);
    }
    /**
     * 获取系统初始公链
     * @param
     * @return \think\response\Json
     */
    public function getDefault()
    {
        $setting_project_info = SettingModel::getItem('project');
        return $this->getDetailByChainid($setting_project_info['default_chain_id']);
    }
    /**
     * 获取公链信息
     * @param string $chainid 链ID
     * @return \think\response\Json
     */
    public function getDetail($chainid = '')
    {
        return $this->getDetailByChainid($chainid);
    }
    /**
     * 根据链ID获取公链信息
     * @param string $chainid 链ID
     * @return \think\response\Json
     */
    public function getDetailByChainid($chainid = '')
    {
        $chain_info = ChainModel::getByChainid($chainid);
        return $this->json(200, 'Success', [
            'chain' => [
                'chainid' => $chain_info['chainid'] ?? '',
                'name' => $chain_info['name'] ?? '',
                'full_name' => $chain_info['full_name'] ?? '',
                'image' => $chain_info['image'] ?? '',
                'symbol' => $chain_info['symbol'] ?? '',
                'decimals' => $chain_info['decimals'] ?? '',
                'rpc_url' => $chain_info['rpc_url'] ?? '',
                'transaction_explorer_url' => $chain_info['transaction_explorer_url'] ?? '',
                'explorer_url_address' => $chain_info['explorer_url_address'] ?? '',
                'explorer_url_block' => $chain_info['explorer_url_block'] ?? '',
                'explorer_url_tx' => $chain_info['explorer_url_tx'] ?? '',
                'explorer_api' => $chain_info['explorer_api'] ?? '',
                'is_main' => $chain_info['is_main'] ?? 1
            ]
        ]);
    }
}
