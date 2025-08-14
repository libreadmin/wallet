<?php
/**
 * 邀请人模型
 */
namespace app\admin\model;

use app\common\model\InviteUserModel as CommonInviteUserModel;

class InviteUserModel extends CommonInviteUserModel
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
        $field = 'id, user_id, inviter_user_id, meta_info, ip, create_time';
        $sort = 'id_desc';
        $with = ['user' => function($query) {
            $query->field('account');
        }, 'inviter_user' => function($query) {
            $query->field('account');
        }];
        $list = self::list($rows, $page, $data, $sort, $field, $with)->each(function($item) {
            $item['user_account'] = $item['user'] ? $item['user']['account'] : '';
            $item['inviter_account'] = $item['inviter_user'] ? $item['inviter_user']['account'] : '';
            return $item;
        });
        return $list->toArray();
    }
    /**
     * 获取编辑用详情
     * @param int $id RPC地址ID
     * @return array
     */
    public static function getInfo($id = 0)
    {
        $field = 'id, user_id, inviter_user_id, meta_info, ip, create_time';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
}
