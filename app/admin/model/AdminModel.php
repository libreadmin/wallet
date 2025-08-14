<?php
/**
 * 管理员模型
 */
namespace app\admin\model;

use app\common\model\AdminModel as CommonAdminModel;

class AdminModel extends CommonAdminModel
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
        $field = 'id, status, role_id, username, name, is_super, create_time';
        $sort = 'id_desc';
        $with = ['role' => function($query) {
            $query->field('id, name');
        }];
        return parent::list($rows, $page, $data, $sort, $field, $with);
    }
    /**
     * 获取编辑用详情
     * @param int $id ID
     * @return array
     */
    public static function getInfo($id = 0)
    {
        $field = 'id, role_id, username, name';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
    /**
     * 状态
     * @param int $id 管理员ID
     * @param int $status 状态，0未开启，1已开启
     * @return AdminModel
     */
    public static function status($id = 0, $status = 0)
    {
        return self::where('id', $id)->update(['status' => $status]);
    }
    /**
     * 修改密码
     * @param int $id 管理员ID
     * @param string $pwd 密码
     * @return AdminModel
     */
    public static function updatePaswowrd($id = 0, $pwd = '')
    {
        return self::where('id', $id)->update(['password' => $pwd]);
    }
    /**
     * 通过用户名获取信息
     * @param string $username 用户名
     * @return array
     */
    public static function getByUsername($username = '')
    {
        return self::detail(['username' => $username]);
    }
    /**
     * 验证用户名是否重复
     * @param string $username 用户名
     * @param string $id 管理员ID，如果存在值，则不判断自己
     * @return bool
     */
    public static function checkUsernameExist($username, $id = '')
    {
        $where = [
            ['username', '=', $username]
        ];
        if (!empty($id)) {
            $where[] = ['id', '<>', $id];
        }
        return !!static::where($where)->value('id');
    }
    /**
     * 加密密码
     * @param string $pwd 密码
     * @return string
     */
    public static function makePwd($pwd = '')
    {
        $pwd = md5($pwd).'makeAdminPassword';
        return md5($pwd);
    }
}
