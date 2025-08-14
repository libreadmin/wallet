<?php
/**
 * 邀请人员模型
 */
namespace app\web\model;

use app\common\model\InviteUserModel as CommonInviteUserModel;

class InviteUserModel extends CommonInviteUserModel
{
    /**
     * 保存邀请人
     * @param int $user_id 用户ID
     * @param int $inviter_user_id 邀请人用户ID
     * @param string $meta_info 手机meta
     * @return \app\common\model\BaseModel
     */
    public static function saveInviter($user_id = 0, $inviter_user_id = 0, $meta_info = '')
    {
        return self::add([
            'user_id' => $user_id,
            'inviter_user_id' => $inviter_user_id,
            'meta_info' => $meta_info,
            'ip' => request()->ip()
        ]);
    }
    /**
     * 获取邀请人数
     * @param int $inviter_user_id 邀请人用户ID
     * @param string $date 日期
     * @return int
     */
    public static function getInviteNum($inviter_user_id = 0, $date = '')
    {
        if ($date) {
            $start_time = strtotime($date);
            $end_time = $start_time + 3600 * 24 -1;
            return self::num(['inviter_user_id' => $inviter_user_id, 'create_time_start' => $start_time, 'create_time_end' => $end_time]);
        }
        return self::num(['inviter_user_id' => $inviter_user_id]);
    }
}
