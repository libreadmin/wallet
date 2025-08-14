<?php
/**
 * 代币
 */
namespace app\web\controller;

use app\web\model\CoinModel;
use app\web\model\TokenModel;
use app\web\model\ChainModel;
use app\web\model\ChainUserModel;
use app\common\service\Web3Service;

class Coin extends BaseController
{
    /**
     * 获取热门币种
     * @param string $chainid 链ID
     * @param string $rpc_url RPC地址
     * @param string $keywords 搜素关键词，名称/符号
     * @return \think\response\Json
     */
    public function getTopCoin($chainid = '', $rpc_url = '', $keywords = '')
    {
        $chainid = trim($chainid);
        if (empty($chainid) || !is_numeric($chainid)) {
            return $this->json(400, 'Parameter error');
        }
        $coin_list = CoinModel::getTopByChainid($chainid, $keywords);
        if ($coin_list) {
            foreach ($coin_list as &$coin_info) {
                $coin_info['is_self_defined'] = $coin_info['is_top'] ? 0 : 1;
                unset($coin_info['is_top']);
            }
        } else {
            if (preg_match('/^0x[a-fA-F0-9]{40}$/', $keywords) >= 1) {
                if ($rpc_url) {
                    $token_info = Web3Service::getTokenInfo($rpc_url, $keywords);
                    if ($token_info && $token_info['symbol']) {
                        $coin_list[] = [
                            'chainid' => $chainid,
                            'address' => $token_info['address'],
                            'name' => $token_info['name'],
                            'symbol' => $token_info['symbol'],
                            'image' => '',
                            'decimals' => $token_info['decimals']
                        ];
                    }
                }
            }
        }
        return $this->json(200, 'Success', [
            'coin' => $coin_list
        ]);
    }
    /**
     * 根据合约地址获取代币详情
     * @param string $chainid 链ID
     * @param string $rpc_url RPC地址
     * @param string $address 合约地址
     * @return \think\response\Json
     */
    public function getInfo($chainid = '', $rpc_url = '', $address = '')
    {
        $rpc_url = trim($rpc_url);
        $address = trim($address);
        if (empty($rpc_url) || empty($address) || preg_match('/^0x[a-fA-F0-9]{40}$/', $address) < 1) {
            return $this->json(400, 'Parameter error');
        }
        $coin_info = CoinModel::getByAddress($address);
        if ($coin_info) {
            $coin_info['is_self_define'] = $coin_info['is_top'] ? 0 : 1;
            unset($coin_info['is_top']);
        } else {
            $token_info = TokenModel::getByAddress($chainid, $address);
            if ($token_info) {
                $token_info['is_self_define'] = 0;
                $coin_info = $token_info;
            } else {
                $token_info = Web3Service::getTokenInfo($rpc_url, $address);
                if ($token_info && $token_info['symbol']) {
                    $coin_info = [
                        'address' => $token_info['address'],
                        'name' => $token_info['name'],
                        'symbol' => $token_info['symbol'],
                        'image' => '',
                        'decimals' => $token_info['decimals'],
                        'is_self_define' => 1
                    ];
                    $token_data = $coin_info;
                    $token_data['chainid'] = $chainid ?? '';
                    TokenModel::add($token_data);
                } else {
                    return $this->json(400, 'No data');
                }
            }
        }
        return $this->json(200, 'Success', $coin_info);
    }
    /**
     * 概览
     * @param string $chainid 链ID
     * @param string $rpc_url RPC地址
     * @param string $address 合约地址
     * @param string $account 钱包地址
     * @return \think\response\Json
     */
    public function overview($chainid = '', $rpc_url = '', $address = '', $account = '')
    {
        $chainid = trim($chainid);
        $rpc_url = trim($rpc_url);
        $address = trim($address);
        $account = trim($account);
        if (empty($chainid) || empty($rpc_url) || empty($address) || preg_match('/^0x[a-fA-F0-9]{40}$/', $address) < 1) {
            return $this->json(400, 'Parameter error');
        }
        $token_info = [];
        $chain_user_info = ChainUserModel::getByChainid($chainid);
        if (empty($address) || strtolower($address) == strtolower($account)) {
            if ($chain_user_info) {
                $token_info = [
                    'name' => $chain_user_info['name'],
                    'symbol' => $chain_user_info['symbol'],
                    'decimals' => $chain_user_info['decimals'],
                    'total_supply' => $chain_user_info['total_supply'],
                    'introduction' => $chain_user_info['introduction']
                ];
            }
        } else {
            $token_info = TokenModel::getByAddress($chainid, $address);
            if ($chain_user_info) {
                $web3_token_info = Web3Service::getTokenInfo($rpc_url, $address);
            }
            $token_info['total_supply'] = $web3_token_info['total_supply'] ?? 0;
            $token_info['total_supply'] = (float)(bcdiv($token_info['total_supply'], bcpow(10, $token_info['decimals']), 20));
        }
        if ($token_info) {
            return $this->json(200, 'Success', $token_info);
        } else {
            return $this->json(200, 'No data');
        }
    }
}
