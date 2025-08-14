<?php
/**
 * 邀请奖励模型
 */
namespace app\web\model;

use app\common\model\InviteBonusModel as CommonInviteBonusModel;

class InviteBonusModel extends CommonInviteBonusModel
{
    /**
     * 获取全部
     * @param int $use_id 用户ID
     * @param int $type 类型，1收入，2支出
     * @return array
     */
    public static function getListByUser($use_id = 0, $type = 0)
    {
        $field = 'type, amount, create_time';
        $sort = 'id_desc';
        $data = [
            'user_id' => $use_id,
            'type' => $type
        ];
        $list = self::list(0, 0, $data, $sort, $field)->each(function($item) {
            $item['title'] = '邀请用户加成收入';
            return $item;
        });
        return $list->toArray();
    }
    /**
     * 创建加成
     * @param int $user_id 用户ID
     * @param int $buff_id 加成ID
     * @return \app\common\model\BaseModel
     */
    public static function saveBonus($user_id = 0, $buff_id = 0)
    {
        $buff_info = InviteBuffModel::getDetail($buff_id);
        return self::add([
            'type' => 1,
            'user_id' => $user_id,
            'buff_id' => $buff_id,
            'task_id' => $buff_info['task_id'],
            'amount' => $buff_info['amount']
        ]);
    }
    /**
     * 获取人数总和
     * @param int $user_id 用户ID
     * @param int $task_id 任务ID
     * @return int
     */
    public static function getInviteSum($user_id = 0, $task_id = 0)
    {
        return self::total('num', ['user_id' => $user_id, 'task_id' => $task_id]);
    }
}
