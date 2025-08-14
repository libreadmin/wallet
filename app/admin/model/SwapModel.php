<?php
/**
 * SWAP模型
 */
namespace app\admin\model;

use app\common\model\SwapModel as CommonSwapModel;

class SwapModel extends CommonSwapModel
{
    /**
     * 获取筛选项
     * @param
     * @return array
     */
    public static function getOption()
    {
        $list = self::list(0, 0, [], 'id_desc', 'id, name');
        return $list->toArray();
    }
    /**
     * 获取列表
     * @param int $page 页码
     * @param array $data 数据
     * @return array
     */
    public static function getList($page = 1, $data = [])
    {
        $rows = 10;
        $field = 'id, name, website, introduction';
        $sort = 'id_desc';
        $list = self::list($rows, $page, $data, $sort, $field);
        return $list->toArray();
    }
    /**
     * 获取编辑用详情
     * @param int $id SWAP ID
     * @return array
     */
    public static function getInfo($id = 0)
    {
        $field = 'id, name, website, introduction';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
    /**
     * 获取详情
     * @param int $id SWAP ID
     * @return array
     */
    public static function getDetail($id = 0)
    {
        $field = 'id, name, website, introduction, create_time';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
}
