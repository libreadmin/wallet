<?php
/**
 * DAPP浏览器类型模型
 */
namespace app\web\model;

use app\common\model\DappTypeModel as CommonDappTypeModel;

class DappTypeModel extends CommonDappTypeModel
{
    /**
     * 获取推荐
     * @param
     * @return array
     */
    public static function getRecommend()
    {
        $field = 'id, name';
        $sort = 'sort_asc,id_desc';
        $list = self::list(0, 0, ['is_recommend' => 1], $sort, $field);
        return $list->toArray();
    }
    /**
     * 获取全部
     * @param array $data 数据
     * @return array
     */
    public static function getAll($data = [])
    {
        $field = 'id, name';
        $sort = 'sort_asc,id_desc';
        $list = self::list(0, 0, $data, $sort, $field);
        return $list->toArray();
    }
}
