<?php
/**
 * 邀请用户
 */
namespace app\admin\controller;

use app\admin\model\InviteUserModel;
use app\admin\model\UserModel;

class InviteUser extends BaseController
{
    /**
     * 列表
     * @param int $page 页码
     * @param string $account 钱包地址
     * @param string $inviter_account 邀请人钱包地址
     * @return \think\response\Json
     */
    public function list($page = 1, $account = '', $inviter_account = '')
    {
        $post_data = $this->request->post();
        if ($account) {
            $user_info = UserModel::detail(['account' => $account], 'id');
            $post_data['user_id'] = $user_info ? $user_info['id'] : '9999999999';
            unset($post_data['account']);
        }
        if ($inviter_account) {
            $inviter_info = UserModel::detail(['account' => $inviter_account], 'id');
            $post_data['inviter_user_id'] = $inviter_info ? $inviter_info['id'] : '9999999999';
            unset($post_data['inviter_account']);
        }
        $user_list = InviteUserModel::getList($page, $post_data);
        return $this->json(200, 'Success', $user_list);
    }
    /**
     * 获取详情
     * @param int $id 邀请记录ID
     * @return \think\response\Json
     */
    public function info($id = 0)
    {
        $user_info = InviteUserModel::getInfo($id);
        return $this->json(200, 'Success', $user_info);
    }
}
