<?php
/**
 * 流动性模型
 */
namespace app\web\model;

use app\common\model\LiquidityModel as CommonLiquidityModel;

class LiquidityModel extends CommonLiquidityModel
{
    /**
     * 获取兑换记录
     * @param string $page 页码
     * @param string $chainid 链ID
     * @param string $address pair地址
     * @param int $type 类型，0全部，1添加，2移除
     * @return array
     */
    public static function getListByAccount($page = 1, $chainid = '', $address = '', $type = 0)
    {
        $data = [];
        if (!empty($chainid)) {
            $data['chainid'] = $chainid;
        }
        if (!empty($address)) {
            $data['address'] = $address;
        }
        if (!empty($type)) {
            $data['type'] = $type;
        }
        $list = self::list(50, $page, $data, 'timestamp_desc', 'chainid, token0, token1, amount0, amount1, account, timestamp, type');
        return $list->toArray();
    }
}
