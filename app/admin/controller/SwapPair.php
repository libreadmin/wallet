<?php
/**
 * SWAP Pair合约地址
 */
namespace app\admin\controller;

use app\admin\model\SwapPairModel;
use app\admin\model\SwapModel;
use app\admin\model\SwapContractModel;
use app\admin\model\ChainUserModel;
use app\common\service\Web3Service;
use think\facade\Cache;

class SwapPair extends BaseController
{
    /**
     * 搜索用基本信息
     * @param
     * @return \think\response\Json
     */
    public function search_base()
    {
        $data = [
            'swap' => SwapModel::getOption()
        ];
        return $this->json(200, 'Success', $data);
    }
    /**
     * 列表
     * @param int $page 页码
     * @param string $chainid 链ID
     * @param int $swap_id SWAP ID
     * @param string $address LP合约地址
     * @param string $token 代币合约地址
     * @return \think\response\Json
     */
    public function list($page = 1, $swap_id = 0, $chainid = '', $address = '', $token = '')
    {
        $post_data = $this->request->post();
        $pair_list = SwapPairModel::getList($page, $post_data);
        return $this->json(200, 'Success', $pair_list);
    }
    /**
     * 保存用基本信息
     * @param
     * @return \think\response\Json
     */
    public function save_base()
    {
        $data = [
            'swap' => SwapModel::getOption(),
            'default_swap_id' => 1
        ];
        return $this->json(200, 'Success', $data);
    }
    /**
     * 添加
     * @param int $swap_id SWAP ID
     * @param string $chainid 链ID
     * @param string $token0 代币1合约地址
     * @param string $token1 代币2合约地址
     * @param int $sort 排序
     * @return \think\response\Json
     */
    public function add($swap_id = 0, $chainid = '', $token0 = '', $token1 = '', $sort = '')
    {
        $validate = $this->validate($this->request->post(), 'SwapPairValidate.add');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $rpc_url = ChainUserModel::getRpcUrlByChainid($chainid);
        if (empty($rpc_url)) {
            return $this->json(400, '无法获取RPC地址');
        }
        $factory_address = SwapContractModel::getFactory($swap_id, $chainid);
        if (empty($factory_address)) {
            return $this->json(400, '未查到Factory合约地址');
        }
        $pair_address = Web3Service::getPair($rpc_url, $factory_address, $token0, $token1);
        if (empty($pair_address)) {
            return $this->json(400, '未查到Pair合约地址');
        }
        if (SwapPairModel::isExist(['swap_id' => $swap_id, 'chainid' => $chainid, 'address' => $pair_address])) {
            return $this->json(400, '该Pair已存在，请不要重复添加');
        }
        $token = Web3Service::getPairToken($rpc_url, $pair_address);
        if (empty($token)) {
            return $this->json(400, '获取代币失败');
        }
        $token0_info = Web3Service::getSymbolAndDecimals($rpc_url, $token0);
        if (empty($token0_info)) {
            return $this->json(400, '获取代币失败');
        }
        $token1_info = Web3Service::getSymbolAndDecimals($rpc_url, $token1);
        if (empty($token1_info)) {
            return $this->json(400, '获取代币失败');
        }
        $post_data = $this->request->post();
        $post_data['address'] = $pair_address;
        $post_data['type'] = $token[0] == $token0 ? 0 : 1;
        $post_data['token0_symbol'] = $token0_info['symbol'];
        $post_data['token1_symbol'] = $token1_info['symbol'];
        $post_data['token0_decimals'] = $token0_info['decimals'];
        $post_data['token1_decimals'] = $token1_info['decimals'];
        if (SwapPairModel::add($post_data)) {
            Cache::delete('kline_pair_data');
            Cache::delete('kline_price_data');
            return $this->json(200, '创建成功');
        } else {
            return $this->json(400, '创建失败');
        }
    }
    /**
     * 获取详情
     * @param int $id SWAP Pair ID
     * @return \think\response\Json
     */
    public function info($id = 0)
    {
        $pair_info = SwapPairModel::getInfo($id);
        return $this->json(200, 'Success', $pair_info);
    }
    /**
     * 编辑
     * @param int $id SWAP Pair ID
     * @param int $swap_id SWAP ID
     * @param string $chainid 链ID
     * @param string $token0 代币1合约地址
     * @param string $token1 代币2合约地址
     * @param int $sort 排序
     * @return \think\response\Json
     */
    public function edit($id = 0, $swap_id = 0, $chainid = '', $token0 = '', $token1 = '', $sort = '')
    {
        $validate = $this->validate($this->request->post(), 'SwapPairValidate.edit');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $rpc_url = ChainUserModel::getRpcUrlByChainid($chainid);
        if (empty($rpc_url)) {
            return $this->json(400, '无法获取RPC地址');
        }
        $factory_address = SwapContractModel::getFactory($swap_id, $chainid);
        if (empty($factory_address)) {
            return $this->json(400, '未查到Factory合约地址');
        }
        $pair_address = Web3Service::getPair($rpc_url, $factory_address, $token0, $token1);
        if (empty($pair_address)) {
            return $this->json(400, '未查到Pair合约地址');
        }
        if (SwapPairModel::isExist(['swap_id' => $swap_id, 'chainid' => $chainid, 'address' => $pair_address], $id)) {
            return $this->json(400, '该Pair已存在，请不要重复添加');
        }
        $token = Web3Service::getPairToken($rpc_url, $pair_address);
        if (empty($token)) {
            return $this->json(400, '获取代币失败');
        }
        $token0_info = Web3Service::getSymbolAndDecimals($rpc_url, $token0);
        if (empty($token0_info)) {
            return $this->json(400, '获取代币失败');
        }
        $token1_info = Web3Service::getSymbolAndDecimals($rpc_url, $token1);
        if (empty($token1_info)) {
            return $this->json(400, '获取代币失败');
        }
        $post_data = $this->request->post();
        $post_data['address'] = $pair_address;
        $post_data['type'] = $token[0] == $token0 ? 0 : 1;
        $post_data['token0_symbol'] = $token0_info['symbol'];
        $post_data['token1_symbol'] = $token1_info['symbol'];
        $post_data['token0_decimals'] = $token0_info['decimals'];
        $post_data['token1_decimals'] = $token1_info['decimals'];
        if (SwapPairModel::edit($post_data)) {
            Cache::delete('kline_pair_data');
            Cache::delete('kline_price_data');
            return $this->json(200, '编辑成功');
        } else {
            return $this->json(400, '未编辑');
        }
    }
    /**
     * 删除
     * @param int $id SWAP Pair ID
     * @return \think\response\Json
     */
    public function del($id = 0)
    {
        $validate = $this->validate($this->request->post(), 'SwapPairValidate.del');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $pair_info = SwapPairModel::detail($id, 'id');
        if (empty($pair_info)) {
            return $this->json(400, '未查到数据');
        }
        if (SwapPairModel::del($id)) {
            return $this->json(200, '删除成功');
        } else {
            return $this->json(400, '删除失败');
        }
    }
    /**
     * 获取代币基本信息和Pair合约信息
     * @param int $swap_id SWAP ID
     * @param string $chainid 链ID
     * @param string $token0 代币1合约地址
     * @param string $token1 代币2合约地址
     * @return \think\response\Json
     */
    public function token_info($swap_id = 0, $chainid = '', $token0 = '', $token1 = '')
    {
        $validate = $this->validate($this->request->post(), 'SwapPairValidate.token_info');
        if ($validate !== true) {
            return $this->json(200, 'Success', [
                'symbol' => '',
                'address' => ''
            ]);
        }
        $rpc_url = ChainUserModel::getRpcUrlByChainid($chainid);
        if (!$rpc_url) {
            return $this->json(400, '链ID不存在');
        }
        $token0_symbol = Web3Service::getSymbol($rpc_url, $token0);
        $pair_address = '';
        if (!empty($token1)) {
            $factory_address = SwapContractModel::getFactory($swap_id, $chainid);
            $pair_address = Web3Service::getPair($rpc_url, $factory_address, $token0, $token1);
        }
        return $this->json(200, 'Success', [
            'symbol' => $token0_symbol ?: '',
            'address' => $pair_address ?: ''
        ]);
    }
}
