<?php
/**
 * 兑换模型
 */
namespace app\web\model;

use app\common\model\ExchangeModel as CommonExchangeModel;

class ExchangeModel extends CommonExchangeModel
{
    /**
     * 获取兑换记录
     * @param string $page 页码
     * @param string $account 账户钱包地址
     * @param string $chainid 链ID
     * @param string $address pair地址
     * @param int $type 类型，0全部，1买入，2卖出
     * @return array
     */
    public static function getListByAccount($page = 1, $account = '', $chainid = '', $address = '', $type = 0)
    {
        $data = [];
        if (!empty($account)) {
            $data['account'] = $account;
        }
        if (!empty($chainid)) {
            $data['chainid'] = $chainid;
        }
        if (!empty($address)) {
            $data['address'] = $address;
        }
        if (!empty($type)) {
            $data['type'] = $type;
        }
        $exchange_list = self::list(20, $page, $data, 'timestamp_desc', 'chainid, token0, token1, amount0_in, amount1_in, amount0_out, amount1_out, account, timestamp, type, price');
        return $exchange_list->toArray();
    }
}
