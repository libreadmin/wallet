<?php
/**
 * 邀请奖励模型
 */
namespace app\web\model;

use app\common\model\InviteBuffModel as CommonInviteBuffModel;
use app\web\model\InviteTaskModel;

class InviteBuffModel extends CommonInviteBuffModel
{
    /**
     * 获取总加成
     * @param int $user_id 用户ID
     * @return float
     */
    public static function getBuffTotal($user_id = 0)
    {
        $now = time();
        return self::total('bonus', ['user_id' => $user_id, 'status' => '0', 'expire_time_end' => $now]);
    }

    /**
     * 通过用户和任务获取详情
     * @param int $user_id 用户ID
     * @param int $task_id 任务ID
     * @param string $date 日期
     * @return \app\common\model\BaseModel|array|mixed|\think\Model|null
     */
    public static function getByUserAndTask($user_id = 0, $task_id = 0, $date = '')
    {
        $data = [
            'user_id' => $user_id,
            'task_id' => $task_id,
            'expire_time_end' => time()
        ];
        if ($date) {
            $data['create_time_start'] = strtotime($date);
            $data['create_time_end'] = $data['create_time_start'] + 3600 * 24 -1;
        }
        return self::detail($data, 'id, user_id, task_id');
    }
    /**
     * 获取详情
     * @param int $id 任务ID
     * @return array
     */
    public static function getDetail($id = 0)
    {
        $info = self::detail($id, 'task_id, num, bonus, amount, expire_time, create_time');
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
    /**
     * 创建加成
     * @param int $user_id 用户ID
     * @param int $task_id 任务ID
     * @return \app\common\model\BaseModel|false
     */
    public static function createBuff($user_id = 0, $task_id = 0)
    {
        $task_info = InviteTaskModel::getDetail($task_id);
        if (!$task_info) {
            return false;
        }
        $status = 0;
        if ($task_info['type'] == '1' || $task_info['type'] == '2') {
            $status = '1';
        }
        return self::add([
            'user_id' => $user_id,
            'task_id' => $task_id,
            'num' => $task_info['num'],
            'bonus' => $task_info['bonus'],
            'amount' => $task_info['num'] * $task_info['bonus'] / 100 * 48,
            'expire_time' => strtotime(date('Y-m-d')) + 3600 * 24 * $task_info['duration'],
            'status' => $status
        ]);
    }
}
