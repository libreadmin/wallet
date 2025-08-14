<?php
/**
 * 任务
 */
namespace app\web\controller;

use app\web\model\InviteTaskModel;
use app\web\model\InviteBonusModel;
use app\web\model\InviteBuffModel;
use app\web\model\InviteUserModel;
use app\web\model\UserModel;

class Task extends BaseController
{
    /**
     * 获取任务列表
     * @param
     * @return \think\response\Json
     */
    public function getAll()
    {
        $buff_num = InviteBuffModel::getBuffTotal($this->request->user['id']);
        $all_invite_num = InviteUserModel::getInviteNum($this->request->user['id']);
        $today_invite_num = InviteUserModel::getInviteNum($this->request->user['id'], date('Y-m-d'));
        $task_list = InviteTaskModel::getAll();
        foreach ($task_list as &$task_info) {
            if ($task_info['type'] == '1') {
                $task_info['invite_num'] = $today_invite_num;
            } else {
                $task_info['invite_num'] = $all_invite_num;
            }
        }
        if ($task_list) {
            return $this->json(200, 'Success', [
                'task' => $task_list,
                'invite_num' => $all_invite_num,
                'buff' => $buff_num
            ]);
        } else {
            return $this->json(400, 'Fail');
        }
    }
}
