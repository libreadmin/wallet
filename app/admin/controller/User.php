<?php
/**
 * 用户
 */
namespace app\admin\controller;

use app\admin\model\UserModel;
use app\admin\model\TalkModel;

class User extends BaseController
{
    /**
     * 列表
     * @param int $page 页码
     * @param string $invitation_code 邀请码
     * @param string $nickname 昵称
     * @return \think\response\Json
     */
    public function list($page = 1, $invitation_code = '', $nickname = '')
    {
        $post_data = $this->request->post();
        $user_list = UserModel::getList($page, $post_data);
        return $this->json(200, 'Success', $user_list);
    }
    /**
     * 获取详情
     * @param int $id 帮助ID
     * @return \think\response\Json
     */
    public function info($id = 0)
    {
        $user_info = UserModel::getInfo($id);
        return $this->json(200, 'Success', $user_info);
    }
    /**
     * 编辑
     * @param int $id 用户ID
     * @param string $nickname 昵称
     * @param string $avatar 头像
     * @return \think\response\Json
     */
    public function edit($id = 0, $nickname = '', $avatar = '')
    {
        $validate = $this->validate($this->request->post(), 'UserValidate.edit');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $user_info = UserModel::detail($id, 'id');
        if (empty($user_info)) {
            return $this->json(400, '未查到数据');
        }
        $post_data = $this->request->post();
        if (UserModel::edit($post_data)) {
            return $this->json(200, '编辑成功');
        } else {
            return $this->json(400, '未编辑');
        }
    }
    /**
     * 聊天列表
     * @param int $user_id 用户ID
     * @return \think\response\Json
     */
    public function talk_list($user_id = '')
    {
        $user_info = UserModel::detail($user_id, 'nickname');
        if (!$user_info) {
            return $this->json(200, '未查到该用户');
        }
        $talk_list = TalkModel::getAllByUser($user_id);
        foreach ($talk_list as &$talk_info) {
            if ($talk_info['user_id'] == $user_id) {
                $talk_info['nickname'] = '你说';
            } else {
                $talk_info['nickname'] = $user_info['nickname'];
            }
        }
        return $this->json(200, 'Success', $talk_list);
    }
    /**
     * 聊天回复
     * @param int $user_id 用户ID
     * @param string $content 内容
     * @return \think\response\Json
     */
    public function talk_answer($user_id = 0, $content = '')
    {
        $validate = $this->validate($this->request->post(), 'UserValidate.talk_answer');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $user_info = UserModel::detail($user_id, 'id');
        if (empty($user_info)) {
            return $this->json(400, '未查到数据');
        }
        if (TalkModel::answer($user_id, $content)) {
            return $this->json(200, '回复成功');
        } else {
            return $this->json(400, '回复失败');
        }
    }
}
