<?php
/**
 * Swap
 */
namespace app\web\controller;

use app\web\model\SwapContractModel;
use app\web\model\SwapPairModel;
use app\web\model\ExchangeModel;
use app\web\model\LiquidityModel;
use app\web\model\ChainUserModel;
use app\web\model\TokenModel;
use app\web\model\SettingModel;
use app\web\service\EthService;
use app\common\service\Web3Service;

class Swap extends BaseController
{
    /**
     * 获取公链的对应swap合约
     * @param string $chainid 链ID
     * @param int $swap_id SWAP ID
     * @return \think\response\Json
     */
    public function getContract($chainid = '', $swap_id = 0)
    {
        $contract_info = SwapContractModel::getContractByChainid($chainid, $swap_id);
        return $this->json(200, 'Success', [
            'contract' => $contract_info
        ]);
    }
    /**
     * 获取公链的对应替代的币的信息
     * @param string $chainid 链ID
     * @return \think\response\Json
     */
    public function getWeth($chainid = '')
    {
        $chainid = trim($chainid);
        if (empty($chainid)) {
            return $this->json(400, 'Parameter error');
        }
        $contract_info = SwapContractModel::getContractByChainid($chainid, 1);
        $chain_user_info = ChainUserModel::getByChainid($chainid);
        if ($contract_info && $chain_user_info) {
            $token_info = EthService::getInfoByAddress($chainid, $contract_info['weth']);
            $token_info['navite_name'] = $chain_user_info['symbol'];
            $token_info['navite_decimals'] = $chain_user_info['symbol'];
        }
        return $this->json(200, 'Success', [
            'token' => $token_info ?? null
        ]);
    }
    /**
     * 获取代币信息
     * @param string $id Swap Pair ID
     * @return \think\response\Json
     */
    public function getTokenDetail($id = '')
    {
        $pair_info = SwapPairModel::getDetail($id);
        if (!$pair_info) {
            return $this->json(400, 'No data');
        }
        $token_info = EthService::getInfoByAddress($pair_info['chainid'], $pair_info['token0'], 1);
        if ($token_info) {
            return $this->json(200, 'Success', $token_info);
        }
        return $this->json(400, 'No data');
    }
    /**
     * 获取Pair信息
     * @param string $id Swap Pair ID
     * @return \think\response\Json
     */
    public function getPairDetail($id = '')
    {
        $pair_info = SwapPairModel::getDetail($id);
        if (!$pair_info) {
            return $this->json(400, 'No data');
        }
        $chain_user_info = ChainUserModel::getByChainid($pair_info['chainid']);
        if ($chain_user_info) {
            $token_info = TokenModel::getByAddress($pair_info['chainid'], $pair_info['token0']);
            if (!$token_info || $token_info['image']) {
                $setting_project_info = SettingModel::getItem('project');
                $token_info['image'] = $setting_project_info['miss_default_image'];
            }
            $web3_pair_info = web3Service::getPairReserve($chain_user_info['rpc_url'], $pair_info['address']);
            if ($pair_info['type'] == 1) {
                $decimals0 = $pair_info['token1_decimals'];
                $decimals1 = $pair_info['token0_decimals'];
            } else {
                $decimals0 = $pair_info['token0_decimals'];
                $decimals1 = $pair_info['token1_decimals'];
            }
            $reserve0 = formatAmount($web3_pair_info['reserve0']);
            $reserve1 = formatAmount($web3_pair_info['reserve1']);
            $reserve0 = formatAmount(bcdiv($reserve0, bcpow(10, $decimals0), 20), 20);
            $reserve1 = formatAmount(bcdiv($reserve1, bcpow(10, $decimals1), 20), 20);
            if ($pair_info['type'] == 1) {
                $price = formatAmount(bcdiv($reserve0, $reserve1, 20), 20);
                $temp = $reserve0;
                $reserve0 = $reserve1;
                $reserve1 = $temp;
            } else {
                $price = formatAmount(bcdiv($reserve1, $reserve0, 20), 20);
            }
            $pair[] = [
                'image' => $token_info['image'] ?? '',
                'symbol0' => $pair_info['token0_symbol'],
                'symbol1' => $pair_info['token1_symbol'],
                'reserve0' => formatAmount($reserve0, 6),
                'reserve1' => formatAmount($reserve1, 6),
                'price' => formatAmount($price, 4)
            ];
            return $this->json(200, 'Success', [
                'pair' => $pair
            ]);
        }
        return $this->json(400, 'No data');
    }
    /**
     * 兑换日志
     * @param int $page 页码
     * @param string $id Swap Pair ID
     * @param int $type 类型，0全部，1买入，2卖出
     * @param string $account 账户钱包地址
     * @return \think\response\Json
     */
    public function getLog($page = 1, $id = '', $type = 0, $account = '')
    {
        $id = trim($id);
        if (empty($id)) {
            return $this->json(200, 'Success', [
                'log' => []
            ]);
        }
        $account = trim($account);
        $type = trim($type);
        $page = trim($page);
        if (empty($page)) {
            $page = 1;
        }
        $pair_info = SwapPairModel::getDetail($id);
        if (!$pair_info) {
            return $this->json(400, 'No data');
        }
        if ($pair_info['type'] == 1) {
            $n = 1;
        } else {
            $n = 0;
        }
        $log_list = [];
        $exchange_list = ExchangeModel::getListByAccount($page, $account, $pair_info['chainid'], $pair_info['address'], $type);
        foreach ($exchange_list['data'] as $exchange_info) {
            $amount = max((float)$exchange_info['amount' . $n . '_in'], (float)$exchange_info['amount' . $n . '_out']);
            $log_list[] = [
                'type' => $exchange_info['type'],
                'timestamp' => $exchange_info['timestamp'],
                'price' => $exchange_info['price'],
                'amount' => (string)$amount,
                'account' => $exchange_info['account']
            ];
        }
        $exchange_list['data'] = $log_list;
        return $this->json(200, 'Success', [
            'log' => $exchange_list
        ]);
    }
    /**
     * 流动性日志
     * @param int $page 页码
     * @param string $id Swap Pair ID
     * @param int $type 类型，0全部，1添加，2移除
     * @return \think\response\Json
     */
    public function getLiquidity($page = 1, $id = '', $type = 0)
    {
        $id = trim($id);
        if (empty($id)) {
            return $this->json(200, 'Success', [
                'log' => []
            ]);
        }
        $type = trim($type);
        if (empty($type)) {
            $type = 0;
        }
        if ($type != 0 && $type != 1 && $type != 2) {
            return $this->json(400, 'Parameter error');
        }
        $page = trim($page);
        if (empty($page)) {
            $page = 1;
        }
        $pair_info = SwapPairModel::getDetail($id);
        if (!$pair_info) {
            return $this->json(400, 'No data');
        }
        $chain_user_info = ChainUserModel::getByChainid($pair_info['chainid']);
        $swap_contract_info = SwapContractModel::getContractByChainid($pair_info['chainid'], 1);
        if (strtolower($pair_info['token0']) == strtolower($swap_contract_info['weth'])) {
            $pair_info['token0_symbol'] = $chain_user_info['symbol'];
        } elseif (strtolower($pair_info['token1']) == strtolower($swap_contract_info['weth'])) {
            $pair_info['token1_symbol'] = $chain_user_info['symbol'];
        }
        if ($pair_info['type'] == '1') {
            $token0_symbol = $pair_info['token1_symbol'];
            $token1_symbol = $pair_info['token0_symbol'];
        } else {
            $token0_symbol = $pair_info['token0_symbol'];
            $token1_symbol = $pair_info['token1_symbol'];
        }
        $log_list = [];
        $liquidity_list = LiquidityModel::getListByAccount($page, $pair_info['chainid'], $pair_info['address'], $type);
        foreach ($liquidity_list['data'] as $liquidity_info) {
            $log_list[] = [
                'type' => $liquidity_info['type'],
                'timestamp' => $liquidity_info['timestamp'],
                'token0' => $liquidity_info['token0'],
                'token0_symbol' => $token0_symbol,
                'token1' => $liquidity_info['token1'],
                'token1_symbol' => $token1_symbol,
                'amount0' => $liquidity_info['amount0'],
                'amount1' => $liquidity_info['amount1'],
                'account' => $liquidity_info['account']
            ];
        }
        $liquidity_list['data'] = $log_list;
        return $this->json(200, 'Success', [
            'log' => $liquidity_list
        ]);
    }
}
