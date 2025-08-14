<?php
/**
 * 用户模型
 */
namespace app\admin\model;

use app\common\model\UserModel as CommonUserModel;

class UserModel extends CommonUserModel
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
        $field = 'id, account, nickname, avatar, invitation_code, point, create_time';
        $sort = 'sort_asc,id_desc';
        $list = self::list($rows, $page, $data, $sort, $field);
        return $list->toArray();
    }
    /**
     * 获取编辑用详情
     * @param int $id 用户ID
     * @return array
     */
    public static function getInfo($id = 0)
    {
        $field = 'id, nickname, avatar';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }

}
