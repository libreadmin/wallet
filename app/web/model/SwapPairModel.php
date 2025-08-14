<?php
/**
 * SWAP交易对模型
 */
namespace app\web\model;

use app\common\model\SwapPairModel as CommonSwapPairModel;

class SwapPairModel extends CommonSwapPairModel
{
    /**
     * 获取全部PARI
     * @param
     * @return array
     */
    public static function getAll()
    {
        $list = self::list(0, 0, [], 'sort_asc,id_asc', 'swap_id, address, chainid, token0, token0_symbol, token0_decimals, token1, token1_symbol, token1_decimals, type');
        return $list->toArray();
    }
    /**
     * 获取详情
     * @param int $id ID
     * @return array
     */
    public static function getDetail($id = 0)
    {
        $field = 'id, swap_id, address, chainid, token0, token0_symbol, token0_decimals, token1, token1_symbol, token1_decimals, type';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
}
