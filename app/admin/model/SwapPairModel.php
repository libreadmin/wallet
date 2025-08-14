<?php
/**
 * SWAP兑换Pair合约模型
 */
namespace app\admin\model;

use app\common\model\SwapPairModel as CommonSwapPairModel;

class SwapPairModel extends CommonSwapPairModel
{
    /**
     * 获取列表
     * @param int $page 页码
     * @param array $data 数据
     * @return array
     */
    public static function getList($page = 1, $data = [])
    {
        $rows = 10;
        $field = 'id, swap_id, address, chainid, token0, token0_symbol, token1, token1_symbol, sort';
        $sort = 'id_desc';
        $with = ['swap' => function($query) {
            $query->field('id, name');
        }];
        $list = self::list($rows, $page, $data, $sort, $field, $with);
        foreach ($list as &$info) {
            $info['swap_name'] = $info['swap'] ? $info['swap']['name'] : '';
            unset($info['swap_id']);
            unset($info['swap']);
        }
        return $list->toArray();
    }
    /**
     * 获取编辑用详情
     * @param int $id 帮助ID
     * @return array
     */
    public static function getInfo($id = 0)
    {
        $field = 'id, swap_id, address, chainid, token0, token0_symbol, token1, token1_symbol, sort';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
}
