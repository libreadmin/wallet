<?php
/**
 * Web3
 */
namespace app\common\service;

use app\common\service\web3\Web3Callback;
use Web3\Web3;
use Web3\Contract;
use Web3\Providers\HttpProvider;
use Web3\RequestManagers\HttpRequestManager;

class Web3Service extends BaseService
{
    /**
     * 获取代币详情
     * @param string $rpc_url RPC地址
     * @param string $address 合约地址
     * @return array|null
     */
    public static function getTokenInfo($rpc_url = '', $address = '')
    {
        try {
            $Web3Callback = new Web3Callback;
            $abi = '[
                {"inputs":[],"name":"name","outputs":[{"internalType":"string","name":"","type":"string"}],"stateMutability":"view","type":"function","constant":true},
                {"inputs":[],"name":"decimals","outputs":[{"internalType":"uint8","name":"","type":"uint8"}],"stateMutability":"view","type":"function","constant":true},
                {"inputs":[],"name":"symbol","outputs":[{"internalType":"string","name":"","type":"string"}],"stateMutability":"view","type":"function","constant":true},
                {"inputs":[],"name":"totalSupply","outputs":[{"internalType":"uint256","name":"","type":"uint256"}],"stateMutability":"view","type":"function","constant":true}
            ]';
            $Contract = new Contract(new HttpProvider(new HttpRequestManager($rpc_url, 60)), $abi);
            $at = $Contract->at($address);
            $at->call('name', $Web3Callback);
            $name = $Web3Callback->result[0];
            $at->call('symbol', $Web3Callback);
            $symbol = $Web3Callback->result[0];
            $at->call('decimals', $Web3Callback);
            $decimals = $Web3Callback->result[0]->toString();
            $at->call('totalSupply', $Web3Callback);
            $total_supply = $Web3Callback->result[0]->toString();
            return compact('address', 'name', 'symbol', 'decimals', 'total_supply');
        } catch (\Throwable $e) {
            return null;
        }
    }
    /**
     * 获取代币symbol和decimals
     * @param string $rpc_url RPC地址
     * @param string $address 合约地址
     * @return array|null
     */
    public static function getSymbolAndDecimals($rpc_url = '', $address = '')
    {
        try {
            $Web3Callback = new Web3Callback;
            $abi = '[
                {"inputs":[],"name":"decimals","outputs":[{"internalType":"uint8","name":"","type":"uint8"}],"stateMutability":"view","type":"function","constant":true},
                {"inputs":[],"name":"symbol","outputs":[{"internalType":"string","name":"","type":"string"}],"stateMutability":"view","type":"function","constant":true}
            ]';
            $Contract = new Contract(new HttpProvider(new HttpRequestManager($rpc_url, 60)), $abi);
            $at = $Contract->at($address);
            $at->call('symbol', $Web3Callback);
            $symbol = $Web3Callback->result[0];
            $at->call('decimals', $Web3Callback);
            $decimals = $Web3Callback->result[0]->toString();
            return compact('symbol', 'decimals');
        } catch (\Throwable $e) {
            return null;
        }
    }
    /**
     * 获取代币symbol
     * @param string $rpc_url RPC地址
     * @param string $address 合约地址
     * @return array|null
     */
    public static function getSymbol($rpc_url = '', $address = '')
    {
        try {
            $Web3Callback = new Web3Callback;
            $abi = '[
                {"inputs":[],"name":"symbol","outputs":[{"internalType":"string","name":"","type":"string"}],"stateMutability":"view","type":"function","constant":true}
            ]';
            $Contract = new Contract(new HttpProvider(new HttpRequestManager($rpc_url, 60)), $abi);
            $at = $Contract->at($address);
            $at->call('symbol', $Web3Callback);
            $symbol = $Web3Callback->result[0];
            return $symbol;
        } catch (\Throwable $e) {
            return null;
        }
    }
    /**
     * 获取代币decimals
     * @param string $rpc_url RPC地址
     * @param string $address 合约地址
     * @return array|null
     */
    public static function getDecimals($rpc_url = '', $address = '')
    {
        try {
            $Web3Callback = new Web3Callback;
            $abi = '[
                {"inputs":[],"name":"decimals","outputs":[{"internalType":"uint8","name":"","type":"uint8"}],"stateMutability":"view","type":"function","constant":true}
            ]';
            $Contract = new Contract(new HttpProvider(new HttpRequestManager($rpc_url, 60)), $abi);
            $at = $Contract->at($address);
            $at->call('decimals', $Web3Callback);
            $decimals = $Web3Callback->result[0]->toString();
            return $decimals;
        } catch (\Throwable $e) {
            return null;
        }
    }
    /**
     * 获取代币发行量
     * @param string $rpc_url RPC地址
     * @param string $address 合约地址
     * @return array|null
     */
    public static function getTotalSupply($rpc_url = '', $address = '')
    {
        try {
            $Web3Callback = new Web3Callback;
            $abi = '[
                {"inputs":[],"name":"totalSupply","outputs":[{"internalType":"uint256","name":"","type":"uint256"}],"stateMutability":"view","type":"function","constant":true}
            ]';
            $Contract = new Contract(new HttpProvider(new HttpRequestManager($rpc_url, 60)), $abi);
            $at = $Contract->at($address);
            $at->call('totalSupply', $Web3Callback);
            $total_supply = $Web3Callback->result[0]->toString();
            return $total_supply;
        } catch (\Throwable $e) {
            return null;
        }
    }
    /**
     * 根据rpc地址获取链ID
     * @param string $rpc_url RPC地址
     * @return string|null
     */
    public static function getChainIdByRpcUrl($rpc_url = '')
    {
        try {
            $Web3Callback = new Web3Callback;
            $web3 = new Web3(new HttpProvider(new HttpRequestManager($rpc_url, 60)));
            $eth = $web3->eth;
            $eth->chainId($Web3Callback);
            return $Web3Callback->result->toString();
        } catch (\Throwable $e) {
            return null;
        }
    }
    /**
     * 获取区块高度
     * @param string $rpc_url RPC地址
     * @return string|null
     */
    public static function getBlockNumber($rpc_url = '')
    {
        try {
            $Web3Callback = new Web3Callback;
            $web3 = new Web3(new HttpProvider(new HttpRequestManager($rpc_url, 60)));
            $eth = $web3->eth;
            $eth->blockNumber($Web3Callback);
            return $Web3Callback->result->toString();
        } catch (\Throwable $e) {
            return null;
        }
    }
    /**
     * 获取账户余额
     * @param string $rpc_url RPC地址
     * @param string $account 钱包地址
     * @return string|null
     */
    public static function getBalance($rpc_url = '', $account = '')
    {
        try {
            $Web3Callback = new Web3Callback;
            $web3 = new Web3(new HttpProvider(new HttpRequestManager($rpc_url, 60)));
            $eth = $web3->eth;
            $eth->getBalance($account, $Web3Callback);
            return $Web3Callback->result->toString();
        } catch (\Throwable $e) {
            return null;
        }
    }
    /**
     * 批量获取代币余额
     * @param string $rpc_url RPC地址
     * @param array $address 合约地址
     * @param string $account 钱包地址
     * @return array|null
     */
    public static function getAllContractBalance($rpc_url = '', $address = [], $account = '')
    {
        try {
            $Web3Callback = new Web3Callback;
            $abi = '[
                {"inputs":[{"internalType":"address","name":"account","type":"address"}],"name":"balanceOf","outputs":[{"internalType":"uint256","name":"","type":"uint256"}],"stateMutability":"view","type":"function","constant":true},
                {"inputs":[],"name":"name","outputs":[{"internalType":"string","name":"","type":"string"}],"stateMutability":"view","type":"function","constant":true},
                {"inputs":[],"name":"decimals","outputs":[{"internalType":"uint8","name":"","type":"uint8"}],"stateMutability":"view","type":"function","constant":true},
                {"inputs":[],"name":"symbol","outputs":[{"internalType":"string","name":"","type":"string"}],"stateMutability":"view","type":"function","constant":true}
            ]';
            $Contract = new Contract(new HttpProvider(new HttpRequestManager($rpc_url, 60)), $abi);
            $token_row = [];
            foreach ($address as $address_value) {
                $address_value = trim($address_value);
                if (strtolower($account) != strtolower($address_value)) {
                    $at = $Contract->at($address_value);
                    $at->call('name', $Web3Callback);
                    $name = $Web3Callback->result[0];
                    $at->call('symbol', $Web3Callback);
                    $symbol = $Web3Callback->result[0];
                    $at->call('decimals', $Web3Callback);
                    $decimals = $Web3Callback->result[0]->toString();
                    $at->call('balanceOf', $account, $Web3Callback);
                    $balance = $Web3Callback->result[0]->toString();
                    $token_row[] = [
                        'address' => $address_value,
                        'name' => $name,
                        'symbol' => $symbol,
                        'decimals' => $decimals,
                        'balance' => $balance
                    ];
                }
            }
            return $token_row;
        } catch (\Throwable $e) {
            return null;
        }
    }
    /**
     * 获取交易
     * @param string $rpc_url RPC地址
     * @param string $hash 交易HASH
     * @return array|null
     */
    public static function getTransactionByHash($rpc_url = '', $hash = '')
    {
        try {
            $Web3Callback = new Web3Callback;
            $web3 = new Web3(new HttpProvider(new HttpRequestManager($rpc_url, 60)));
            $eth = $web3->eth;
            $eth->getTransactionByHash($hash, $Web3Callback);
            return json_decode(json_encode($Web3Callback->result), true);
        } catch (\Throwable $e) {
            return null;
        }
    }
    /**
     * 获取交易hash回执
     * @param string $rpc_url RPC地址
     * @param string $hash 交易HASH
     * @return array|null
     */
    public static function getTransactionReceipt($rpc_url = '', $hash = '')
    {
        try {
            $Web3Callback = new Web3Callback;
            $web3 = new Web3(new HttpProvider(new HttpRequestManager($rpc_url, 60)));
            $eth = $web3->eth;
            $eth->getTransactionReceipt($hash, $Web3Callback);
            return json_decode(json_encode($Web3Callback->result), true);
        } catch (\Throwable $e) {
            return null;
        }
    }
    /**
     * 获取两个代币的LP合约地址
     * @param string $rpc_url RPC地址
     * @param string $address Factory合约地址
     * @param string $token0 代币1合约地址
     * @param string $token1 代币2合约地址
     * @return string|null
     */
    public static function getPair($rpc_url = '', $address = '', $token0 = '', $token1 = '')
    {
        try {
            $Web3Callback = new Web3Callback;
            $abi = '[
                {"constant":true,"inputs":[{"internalType":"address","name":"","type":"address"},{"internalType":"address","name":"","type":"address"}],"name":"getPair","outputs":[{"internalType":"address","name":"","type":"address"}],"payable":false,"stateMutability":"view","type":"function"}
            ]';
            $Contract = new Contract(new HttpProvider(new HttpRequestManager($rpc_url, 60)), $abi);
            $at = $Contract->at($address);
            $at->call('getPair', $token0, $token1, $Web3Callback);
            $pair_address = $Web3Callback->result[0];
            if (hexdec($pair_address) == '0') {
                return null;
            }
            return $pair_address;
        } catch (\Throwable $e) {
            return null;
        }
    }
    /**
     * 根据Pair获取代币
     * @param string $rpc_url RPC地址
     * @param string $address Pair合约地址
     * @return array|null
     */
    public static function getPairToken($rpc_url = '', $address = '')
    {
        try {
            $Web3Callback = new Web3Callback;
            $abi = '[
                {"constant":true,"inputs":[],"name":"token0","outputs":[{"internalType":"address","name":"","type":"address"}],"payable":false,"stateMutability":"view","type":"function"},
                {"constant":true,"inputs":[],"name":"token1","outputs":[{"internalType":"address","name":"","type":"address"}],"payable":false,"stateMutability":"view","type":"function"}
            ]';
            $Contract = new Contract(new HttpProvider(new HttpRequestManager($rpc_url, 60)), $abi);
            $at = $Contract->at($address);
            $at->call('token0', $Web3Callback);
            $token0 = $Web3Callback->result[0] ?? '';
            if (!$token0) {
                return null;
            }
            $at->call('token1', $Web3Callback);
            $token1 = $Web3Callback->result[0] ?? '';
            if (!$token1) {
                return null;
            }
            return [
                $token0,
                $token1
            ];
        } catch (\Throwable $e) {
            return null;
        }
    }
    /**
     * 根据Pair获取Reserve
     * @param string $rpc_url RPC地址
     * @param string $address Pair合约地址
     * @return array|null
     */
    public static function getPairReserve($rpc_url = '', $address = '')
    {
        try {
            $Web3Callback = new Web3Callback;
            $abi = '[
                {"constant":true,"inputs":[],"name":"getReserves","outputs":[{"internalType":"uint112","name":"_reserve0","type":"uint112"},{"internalType":"uint112","name":"_reserve1","type":"uint112"},{"internalType":"uint32","name":"_blockTimestampLast","type":"uint32"}],"payable":false,"stateMutability":"view","type":"function"}
            ]';
            $Contract = new Contract(new HttpProvider(new HttpRequestManager($rpc_url, 60)), $abi);
            $at = $Contract->at($address);
            $at->call('getReserves', $Web3Callback);
            $reserve0 = $Web3Callback->result['_reserve0']->toString();
            $reserve1 = $Web3Callback->result['_reserve1']->toString();
            return [
                'reserve0' => $reserve0,
                'reserve1' => $reserve1
            ];
        } catch (\Throwable $e) {
            return null;
        }
    }
}
