<?php
/**
 * DAPP浏览器类型模型
 */
namespace app\admin\model;

use app\common\model\DappTypeModel as CommonDappTypeModel;

class DappTypeModel extends CommonDappTypeModel
{
    /**
     * 获取全部
     * @param array $data 数据
     * @return array
     */
    public static function getAll($data = [])
    {
        $field = 'id, name, is_recommend, sort';
        $sort = 'sort_asc,id_desc';
        $list = self::list(0, 0, $data, $sort, $field);
        return $list->toArray();
    }
    /**
     * 获取编辑用详情
     * @param int $id DAPP浏览器类型ID
     * @return array
     */
    public static function getInfo($id = 0)
    {
        $field = 'id, name, is_recommend, sort';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
    /**
     * 根据ID获取名称
     * @param int $id DAPP浏览器类型ID
     * @return string
     */
    public static function getNameById($id = 0)
    {
        $info = self::detail($id, 'id, name');
        return $info['name'] ?? '';
    }
    /**
     * 获取筛选项
     * @param
     * @return array
     */
    public static function getOption()
    {
        $list = self::list(0, 0, [], 'sort_asc,id_desc', 'id, name');
        return $list->toArray();
    }
    /**
     * 删除
     * @param int $id DAPP浏览器类型ID
     * @return bool
     */
    public static function submitDel($id = 0)
    {
        self::startTrans();
        try {
            $dapp_list = DappModel::getTypeAll($id);
            foreach ($dapp_list as $dapp_info) {
                $type_item = [];
                foreach ($dapp_info['type'] as $type_id) {
                    if ($type_id != $id) {
                        $type_item[] = $type_id;
                    }
                }
                DappModel::updateType($dapp_info['id'], $type_item);
            }
            parent::del($id);
            self::commit();
            return true;
        } catch (\Exception $e) {
            self::rollback();
            return false;
        }
    }
}
