<?php
/**
 * 交易模型
 */
namespace app\web\model;

use app\common\model\TransactionModel as CommonTransactionModel;
use app\web\model\ChainModel;
use app\web\service\EthService;

class TransactionModel extends CommonTransactionModel
{
    /**
     * 获取历史记录
     * @param string $account 账户钱包地址
     * @return array
     */
    public static function getAllHistoryByAccount($account = '')
    {
        $token_item = [];
        $transaction_list = self::list(0, 0, ['account' => $account], 'id_desc', 'rpc_url, address, type, hash, log_index, chainid, address, from, to, value, gas, gas_price, timestamp, status');
        foreach ($transaction_list as $transaction_info) {
            $token_item[$transaction_info['chainid'] . $transaction_info['address']] = [
                'chainid' => $transaction_info['chainid'],
                'address' => $transaction_info['address'],
            ];
        }
        foreach ($token_item as &$token_info) {
            $token_info = EthService::getInfoByAddress($token_info['chainid'], $token_info['address']);
        }
        $transaction_list->each(function($item) use($token_item) {
            $chain_info = ChainModel::getByChainid($item['chainid']);
            $item['status'] = hexdec($item['status']);
            $item['timestamp'] = (int)hexdec($item['timestamp']);
            $decimals = 18;
            if ($item['type'] == '2') {
                $token = $token_item[$item['chainid'] . $item['address']];
                if ($token) {
                    $decimals = $token['decimals'];
                }
            } else {
                $token = [
                    'symbol' => $chain_info['symbol'],
                    'image' => $chain_info['token_image'],
                ];
            }
            $item['to'] = $item['to'] ?: '0x0';
            $item['value'] = formatAmount(hexdec($item['value']), 20);
            $item['value'] = formatAmount(bcdiv($item['value'], bcpow(10, $decimals), 20));
            $item['image'] = $token['image'] ?? '';
            $item['symbol'] = $token['symbol'] ?? '';
            $item['chain_name'] = $chain_info['name'] ?? '';
            $item['rpc_url'] = $chain_info['rpc_url'] ?? '';
            $item['explorer_url_tx'] = $chain_info['explorer_url_tx'] ?? '';
            $item['date'] = date('Y/m/d', $item['timestamp']);
            $item['time'] = date('H:i', $item['timestamp']);
            return $item;
        })->toArray();
        $transaction_day_list = [];
        foreach ($transaction_list as $transaction_info) {
            $transaction_day_list[$transaction_info['date']][] = $transaction_info;
        }
        $list = [];
        foreach ($transaction_day_list as $transaction_day_key => $transaction_day_info) {
            $list[] = [
                'date' => $transaction_day_key,
                'list' => $transaction_day_info
            ];
        }
        return $list;
    }
    /**
     * 获取交易记录
     * @param string $chainid 链ID
     * @param string $address 合约地址，空为查询主币
     * @param string $account 账户钱包地址
     * @return array
     */
    public static function getAllByAccount($chainid = '', $address = '', $account = '')
    {
        $decimals = 18;
        if ($address && strtolower($address) != strtolower($account)) {
            $type = '2';
            $rpc_url = ChainModel::getRpcUrlByChainid($chainid);
            if ($rpc_url) {
                $decimals = EthService::getDecimalsByAddress($chainid, $rpc_url, $address);
            }
        } else {
            $address = '';
            $type = '1';
        }
        $transaction_list = self::list(0, 0, ['chainid' => $chainid, 'address' => $address, 'type' => $type, 'account' => $account], 'id_desc', 'type, hash, log_index, from, to, value, gas, gas_price, timestamp, status')->each(function($item) use($decimals) {
            $item['to'] = $item['to'] ?: '0x0';
            $item['status'] = hexdec($item['status']);
            $item['timestamp'] = (int)hexdec($item['timestamp']);
            $item['value'] = formatAmount(hexdec($item['value']), 20);
            $item['value'] = formatAmount(bcdiv($item['value'], bcpow(10, $decimals), 20));
            unset($item['type']);
            return $item;
        });
        return $transaction_list->toArray();
    }
    /**
     * 获取交易记录
     * @param string $chainid 链ID
     * @param string $hash 交易哈希
     * @param string $log_index 日志序号
     * @return array
     */
    public static function getDetail($chainid = '', $hash = '', $log_index = '')
    {
        $transaction_info = self::detail(['chainid' => $chainid, 'hash' => $hash, 'log_index' => $log_index], 'rpc_url, address, type, hash, block_hash, block_number, from, to, value, gas, gas_price, nonce, timestamp, status');
        if ($transaction_info) {
            $transaction_info = $transaction_info->toArray();
            $transaction_info['to'] = $transaction_info['to'] ?: '0x0';
            $transaction_info['status'] = hexdec($transaction_info['status']);
            $transaction_info['timestamp'] = (int)hexdec($transaction_info['timestamp']);
            $decimals = 18;
            if ($transaction_info['type'] == '2') {
                $decimals = EthService::getDecimalsByAddress($chainid, $transaction_info['rpc_url'], $transaction_info['address']);
            }
            $transaction_info['value'] = formatAmount(hexdec($transaction_info['value']), 20);
            $transaction_info['value'] = formatAmount(bcdiv($transaction_info['value'], bcpow(10, $decimals), 20));
            unset($transaction_info['type']);
        }
        return $transaction_info;
    }
    /**
     * 通过交易hash获取交易记录状态
     * @param string $chainid 链ID
     * @param string $hash 交易哈希
     * @return array
     */
    public static function getHashStatus($chainid = '', $hash = '')
    {
        $transaction_info = self::detail(['chainid' => $chainid, 'hash' => $hash], 'log_index, status');
        if ($transaction_info) {
            $transaction_info = $transaction_info->toArray();
            $transaction_info['status'] = hexdec($transaction_info['status']);
        }
        return $transaction_info;
    }
}
