<?php
/**
 * 角色模型
 */
namespace app\admin\model;

use app\common\model\AdminRoleModel as CommonAdminRoleModel;

class AdminRoleModel extends CommonAdminRoleModel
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
        $field = 'id, name, description';
        $sort = 'id_desc';
        return self::list($rows, $page, $data, $sort, $field, [], 0);
    }
    /**
     * 获取编辑用详情
     * @param int $id ID
     * @return array
     */
    public static function getInfo($id = 0)
    {
        $field = 'id, name, description, access_ids';
        $info = self::detail($id, $field, [], '', 0);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
    /**
     * 获取所有角色
     * @param
     * @return array
     */
    public static function getAll()
    {
        $field = 'id, name';
        return self::list(0, 0, '', '', $field, [], 0);
    }
}
