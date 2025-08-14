<?php
/**
 * OKLink API
 * https://www.oklink.com/docs/zh/#introduction
 */
namespace app\common\service;

use think\facade\Log;

class OklinkService extends BaseService
{
    /**
     * 配置
     * @var array
     */
    private array $config;
    /**
     * 构造方法
     * @param
     * @return void
     */
    public function __construct()
    {
        $this->config = [
            'key' => '63f18716-2455-4a09-b062-c790c0abff7a'
        ];
    }
    /**
    /**
     * 获取主币交易列表
     * @param string $chain 链名称
     * @param string $account 钱包地址
     * @param int $page 页码
     * @param int $starttime 开始时间
     * @return array|null
     */
    public static function getNormalTransaction($chain = '', $account = '', $page = 1, $starttime = 0)
    {
        $url = 'https://www.oklink.com/api/v5/explorer/address/normal-transaction-list';
        $url .= '?chainShortName=' . $chain;
        $url .= '&address='. $account;
        $url .= '&limit=100';
        $url .= '&page=' . $page;
        $result = self::curlGet($url);
        if ($result && $result['code'] == '0') {
            foreach ($result['data'][0]['transactionList'] as $transaction_key => $transaction_info) {
                if ($transaction_info['transactionTime'] / 1000 < $starttime) {
                    unset($result['data'][0]['transactionList'][$transaction_key]);
                }
            }
            if ($result['data'][0]['transactionList']) {
                if ($result['data'][0]['totalPage'] > 1 && $page < $result['data'][0]['totalPage']) {
                    $page = $page + 1;
                    $next_data = self::getNormalTransaction($chain, $account, $page, $starttime);
                    if ($next_data) {
                        $result['data'][0]['transactionList'] = array_merge($result['data'][0]['transactionList'], $next_data);
                    }
                }
            }
            return $result['data'][0]['transactionList'];
        }
        if ($result && $result['code'] == '0') {
            return $result['data'][0]['transactionList'];
        }
        return null;
    }
    /**
     * 获取代币交易列表
     * @param string $chain 链名称
     * @param string $address 合约地址
     * @param string $account 钱包地址
     * @param int $page 页码
     * @param int $starttime 开始时间
     * @return array|null
     */
    public static function getTokenTransaction($chain = '', $address = '', $account = '', $page = 1, $starttime = 0)
    {
        $url = 'https://www.oklink.com/api/v5/explorer/address/token-transaction-list';
        $url .= '?chainShortName=' . $chain;
        $url .= '&address='. $account;
        $url .= '&protocolType=token_20';
        $url .= '&tokenContractAddress='. $address;
        $url .= '&limit=100';
        $url .= '&page=' . $page;
        $result = self::curlGet($url);
        if ($result && $result['code'] == '0') {
            foreach ($result['data'][0]['transactionList'] as $transaction_key => $transaction_info) {
                if ($transaction_info['transactionTime'] / 1000 < $starttime) {
                    unset($result['data'][0]['transactionList'][$transaction_key]);
                }
            }
            if ($result['data'][0]['transactionList']) {
                if ($result['data'][0]['totalPage'] > 1 && $page < $result['data'][0]['totalPage']) {
                    $page = $page + 1;
                    $next_data = self::getTokenTransaction($chain, $address, $account, $page, $starttime);
                    if ($next_data) {
                        $result['data'][0]['transactionList'] = array_merge($result['data'][0]['transactionList'], $next_data);
                    }
                }
            }
            return $result['data'][0]['transactionList'];
        }
        if ($result && $result['code'] == '0') {
            return $result['data'][0]['transactionList'];
        }
        return null;
    }
    /**
     * 获取钱包持有数量和总额
     * @param string $chain 链名称
     * @param string $account 钱包地址
     * @param string $page 页码
     * @return array|null
     */
    public static function getAddressBalance($chain = '', $account = '', $page = 1)
    {
        $url = 'https://www.oklink.com/api/v5/explorer/address/token-balance';
        $url .= '?chainShortName=' . $chain;
        $url .= '&protocolType=token_20';
        $url .= '&address='. $account;
        $url .= '&limit=50';
        $url .= '&page=' . $page;
        $result = self::curlGet($url);
        if ($result && $result['code'] == '0') {
            if ($result['data'][0]['totalPage'] > 1 && $page < $result['data'][0]['totalPage']) {
                $page = $page + 1;
                $next_data = self::getAddressBalance($chain, $account, $page);
                if ($next_data) {
                    $result['data'][0]['tokenList'] = array_merge($result['data'][0]['tokenList'], $next_data);
                }
            }
            return $result['data'][0]['tokenList'];
        }
        return null;
    }
    /**
     * 获取代币价格
     * @param string $chainid 链ID
     * @param string $address 合约地址，多个用逗号分隔，最多100个
     * @return array|null
     */
    public static function getTokenPrice($chainid = '', $address = '')
    {
        $url = 'https://www.oklink.com/api/v5/explorer/tokenprice/price-multi';
        $url .= '?chainId=' . $chainid;
        $url .= '&tokenContractAddress='. $address;
        $result = self::curlGet($url);
        if ($result && $result['code'] == '0') {
            return $result['data'];
        }
        return null;
    }
    /**
     * 获取历史交易价格（按分钟）
     * @param string $chainid 链ID
     * @param string $address 合约地址，空为主币
     * @param string $period 筛选时间粒度，1m、5m、30m、1h、1D
     * @param string $after 请求此时间戳之前（更旧的数据）
     * @param string $before 请求此时间戳之后（更新的数据）
     * @return array|null
     */
    public static function getHistoryPrice($chainid = '', $address = '', $period = '1m', $after = '', $before = '')
    {
        $url = 'https://www.oklink.com/api/v5/explorer/tokenprice/historical';
        $url .= '?chainId=' . $chainid;
        $url .= '&tokenContractAddress='. $address;
        $url .= '&period=' . $period;
        if ($after) {
            $url .= '&after=' . $after;
        }
        if ($before) {
            $url .= '&before=' . $before;
        }
        $result = self::curlGet($url);
        if ($result && $result['code'] == '0') {
            return $result['data'];
        }
        return null;
    }
    /**
     * 获取市场价格
     * @param string $chainid 链ID
     * @param string $address 合约地址，空为主币
     * @return array|null
     */
    public static function getMarketData($chainid = '', $address = '')
    {
        $url = 'https://www.oklink.com/api/v5/explorer/tokenprice/market-data';
        $url .= '?chainId=' . $chainid;
        $url .= '&tokenContractAddress='. $address;
        $result = self::curlGet($url);
        if ($result && $result['code'] == '0') {
            return $result['data'][0] ?? [];
        }
        return null;
    }
    /**
     * 获取公链详情
     * @param string $chain 链ID
     * @return array|null
     */
    public static function getChainInfo($chain = '')
    {
        $url = 'https://www.oklink.com/api/v5/explorer/blockchain/info';
        $url .= '?chainShortName=' . $chain;
        $result = self::curlGet($url);
        if ($result && $result['code'] == '0') {
            return $result['data'][0] ?? [];
        }
        return null;
    }
    /**
     * Get访问
     * @param string $url
     * @return bool|array
     */
    public static function curlGet($url = '')
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        $headers = [];
        $headers[] = 'Ok-Access-Key: ' . (new self)->config['key'];
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $result = curl_exec($ch);
        if (curl_errno($ch)) {
            Log::error('OKLink:' . curl_error($ch));
            return false;
        }
        curl_close($ch);
        return json_decode($result, true);
    }
}
