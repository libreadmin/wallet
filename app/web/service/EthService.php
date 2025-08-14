<?php
/**
 * Eth
 */
namespace app\web\service;

use app\web\model\TokenModel;
use app\web\model\ChainUserModel;
use app\web\model\SettingModel;
use app\common\service\Web3Service;
use app\common\service\OklinkService;
use app\common\service\EthApiService;

class EthService extends BaseService
{
    /**
     * 通过链ID和代币地址获取精度
     * @param string $chainid 链ID
     * @param string $rpc_url RPC地址
     * @param string $address 代币地址
     * @return int
     */
    public static function getDecimalsByAddress($chainid = '', $rpc_url = '', $address = '')
    {
        $decimals = TokenModel::getDecimalsByAddress($chainid, $address);
        if (!$decimals) {
            $decimals = Web3Service::getDecimals($rpc_url, $address);
        }
        return (int)($decimals ?: '18');
    }
    /**
     * 通过链ID和代币地址获取基本信息
     * @param string $chainid 链ID
     * @param string $address 代币地址
     * @param int $need_total_supply 是否需要发行量，0否，1是
     * @return array
     */
    public static function getInfoByAddress($chainid = '', $address = '', $need_total_supply = 0)
    {
        $token_info = TokenModel::getByAddress($chainid, $address);
        if (!$token_info) {
            $chain_user_info = ChainUserModel::getByChainid($chainid);
            $token_info = Web3Service::getTokenInfo($chain_user_info['rpc_url'], $address);
        } elseif ($need_total_supply) {
            $chain_user_info = ChainUserModel::getByChainid($chainid);
            $token_info['total_supply'] = Web3Service::getTotalSupply($chain_user_info['rpc_url'], $address);
        }
        if ($need_total_supply && !empty($token_info['total_supply'])) {
            $token_info['total_supply'] = (float)(bcdiv($token_info['total_supply'], bcpow(10, $token_info['decimals']), 20));
        }
        if (empty($token_info['image'])) {
            $setting_project_info = SettingModel::getItem('project');
            $token_info['image'] = $setting_project_info['miss_default_image'];
        }
        return [
            'chainid' => $token_info['chainid'] ?? $chainid,
            'address' => $token_info['address'] ?? $address,
            'name' => $token_info['name'] ?? '',
            'symbol' => $token_info['symbol'] ?? '',
            'decimals' => $token_info['decimals'] ?? '',
            'image' => $token_info['image'] ?? '',
            'total_supply' => $token_info['total_supply'] ?? ''
        ];
    }
    /**
     * 通过链ID和代币地址获取价格
     * @param string $chainid 链ID
     * @param string $address 代币地址
     * @return array
     */
    public static function getPriceByAddress($chainid = '', $address = '')
    {
        $price_item = [];
        $address_item = explode(',', $address);
        if ($chainid == '1' || $chainid == '56') {
            foreach ($address_item as $address_val) {
                if (empty($address_val)) {
                    if ($chainid == '1') {
                        $new_chainid = '56';
                        $new_address = '0x2170ed0880ac9a755fd29b2688956bd959f933f8';
                    } elseif ($chainid == '56') {
                        $new_chainid = '1';
                        $new_address = '0xB8c77482e45F1F44dE1745F52C74426C631bDD52';
                    }
                    if (!empty($new_chainid) && !empty($new_address)) {
                        $token_info = EthApiService::getTokenInfo($new_chainid, $new_address);
                        if ($token_info && $token_info['price'] && $token_info['price']['rate']) {
                            $price_item[] = [
                                'address' => $address_val,
                                'price' => (float)$token_info['price']['rate']
                            ];
                        }
                    }
                } else {
                    $token_info = EthApiService::getTokenInfo($chainid, $address_val);
                    if ($token_info && $token_info['price'] && $token_info['price']['rate']) {
                        $price_item[] = [
                            'address' => $address_val,
                            'price' => (float)$token_info['price']['rate']
                        ];
                    }
                }
            }
        } else {
            $new_token_address = [];
            foreach ($address_item as $address_val) {
                if (empty($address_val)) {
                    $native_token_data = OklinkService::getMarketData($chainid);
                    $price_item[] = [
                        'address' => $address_val,
                        'price' => $native_token_data['lastPrice'] ?? 0
                    ];
                } else {
                    $new_token_address[] = $address_val;
                }
            }
            if ($new_token_address) {
                $new_price_token_address = implode(',', $new_token_address);
                $price_list = OklinkService::getTokenPrice($chainid, $new_price_token_address);
                $token_price_item = [];
                foreach ($price_list as $price_info) {
                    $token_price_item[strtolower($price_info['tokenContractAddress'])] = $price_info['lastPrice'];
                }
                foreach ($new_token_address as $new_token_address_val) {
                    $price_item[] = [
                        'address' => $new_token_address_val,
                        'price' => (float)($token_price_item[strtolower($new_token_address_val)] ?? 0)
                    ];
                }
            }
        }
        return $price_item;
//        $price_item = [];
//        $address_item = explode(',', $address);
//        $new_token_address = [];
//        foreach ($address_item as $address_val) {
//            if (empty($address_val)) {
//                $native_token_data = OklinkService::getMarketData($chainid);
//                $price_item[] = [
//                    'address' => $address_val,
//                    'price' => $native_token_data['lastPrice'] ?? 0
//                ];
//            } else {
//                $new_token_address[] = $address_val;
//            }
//        }
//        if ($new_token_address) {
//            $new_price_token_address = implode(',', $new_token_address);
//            $price_list = OklinkService::getTokenPrice($chainid, $new_price_token_address);
//            $token_price_item = array_column($price_list, 'lastPrice', 'tokenContractAddress');
//            foreach ($new_token_address as $new_token_address_val) {
//                $price_item[] = [
//                    'address' => $new_token_address_val,
//                    'price' => (float)($token_price_item[$new_token_address_val] ?? 0)
//                ];
//            }
//        }
//        return $price_item;
    }
}
