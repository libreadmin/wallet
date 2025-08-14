<?php
/**
 * DAPP浏览器链模型
 */
namespace app\web\model;

use app\common\model\DappChainModel as CommonDappChainModel;

class DappChainModel extends CommonDappChainModel
{
    /**
     * 获取全部
     * @param array $data 数据
     * @return array
     */
    public static function getAll($data = [])
    {
        $field = 'chainid, name, image_color, image_grey';
        $sort = 'sort_asc,id_desc';
        $list = self::list(0, 0, $data, $sort, $field);
        return $list->toArray();
    }
}
