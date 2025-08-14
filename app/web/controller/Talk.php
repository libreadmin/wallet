<?php
/**
 * 即时通讯
 */
namespace app\web\controller;

use app\web\model\SettingModel;
use app\web\model\TalkModel;
use app\web\model\UserModel;

class Talk extends BaseController
{
    /**
     * 获取列表
     * @param
     * @return \think\response\Json
     */
    public function list()
    {
        $talk_list = TalkModel::getAll($this->request->user['id']);
        return $this->json(200, 'Success', [
            'talk' => $talk_list
        ]);
    }
    /**
     * 获取详情
     * @param int $user_id 用户ID
     * @return \think\response\Json
     */
    public function getTalk($user_id = '')
    {
        if (empty($user_id) && $user_id != '0') {
            return $this->json(400, '参数错误');
        }
        $talk_info = TalkModel::getDetailByUser($this->request->user['id'], $user_id);
        $user_info = UserModel::getBase($user_id);
        if (!$user_info) {
            $base_setting_info = SettingModel::getItem('base');
        }
        return $this->json(200, 'Success', [
            'user' => [
                'id' => $user_info['id'] ?? 0,
                'avatar' => $user_info['avatar'] ?? ($base_setting_info['logo'] ?? ''),
                'nickname' => $user_info['nickname'] ?? ($base_setting_info['name'] ?? ''),
            ],
            'sender' => [
                'id' => $this->request->user['id'],
                'avatar' => $this->request->user['avatar'],
                'nickname' => $this->request->user['nickname']
            ],
            'talk' => $talk_info
        ]);
    }
    /**
     * 提交
     * @param string $content 内容
     * @param int $user_id 对方用户ID
     * @return \think\response\Json
     */
    public function saveMessage($content = '', $user_id = 0)
    {
        $content = rtrim($content);
        if (empty($content)) {
            return $this->json(400, 'Parameter error');
        }
        if (TalkModel::saveMessage($this->request->user['id'], $user_id, $content)) {
            return $this->json(200, 'Success');
        } else {
            return $this->json(400, 'Fail');
        }
    }
}
