<?php
/**
 * 用户
 */
namespace app\web\controller;

use app\web\model\InviteTaskModel;
use app\web\model\InviteBuffModel;
use app\web\model\InviteBonusModel;
use app\web\model\InviteUserModel;
use app\web\model\UserModel;
use app\web\model\AccountModel;
use app\web\model\VersionModel;
use app\common\service\JwtService;
use app\common\service\ImService;
use think\facade\Cache;

class User extends BaseController
{
    /**
     * 无用户创建账号
     * @param string $account 钱包地址
     * @param string $pwd 密码
     * @return \think\response\Json
     */
    public function saveAccount($account = '', $pwd = '')
    {
        $account = trim($account);
        $pwd = trim($pwd);
        if (empty($account) || empty($pwd)) {
            return $this->json(400, 'Parameter error');
        }
        $user_info = AccountModel::saveAccountWithNoUser($account, $pwd);
        if ($user_info) {
            $token = JwtService::makeToken(['user_id' => $user_info['user_id']]);
            // $im_user_info = ImService::bindUser($user_info['account'], $user_info['nickname'], $user_info['avatar']);
            return $this->json(200, 'Success', [
                'token' => $token,
                'user_id' => $user_info['user_id'],
                'account' => $user_info['account'],
                'avatar' => $user_info['avatar'],
                'nickname' => $user_info['nickname'],
                // 'im_data' => $im_user_info
            ]);
        } else {
            return $this->json(400, 'Fail');
        }
    }
    /**
     * 密码登录
     * @param string $user_id 用户ID
     * @param string $pwd 密码
     * @return \think\response\Json
     */
    public function login($user_id = '', $pwd = '')
    {
        $user_id = trim($user_id);
        $pwd = trim($pwd);
        if (empty($user_id) || empty($pwd)) {
            return $this->json(400, 'Parameter error');
        }
        $user_info = UserModel::detail($user_id, 'id, account, pwd, avatar, nickname');
        if ($user_info) {
            if (UserModel::verifyPwd($pwd, $user_info['pwd'])) {
                $token = JwtService::makeToken(['user_id' => $user_info['id']]);
                $im_user_info = ImService::bindUser($user_info['account'], $user_info['nickname']);
                return $this->json(200, 'Success', [
                    'token' => $token,
                    'user_id' => $user_info['id'],
                    'account' => $user_info['account'],
                    'avatar' => $user_info['avatar'],
                    'nickname' => $user_info['nickname'],
                    'im_data' => $im_user_info
                ]);
            }
        }
        return $this->json(400, 'No Data');
    }
    /**
     * 退出
     * @param
     * @return \think\response\Json
     */
    public function logout()
    {
        $token = $this->request->header('authorization');
        if ($token) {
            Cache::set('out_token:' . md5($token), '1', 3600 * 24 * 365 * 10);
            $info = JwtService::checkToken($token);
            $account = UserModel::getAccount($info['user_id']);
            if ($account) {
                ImService::unbindUser($account);
            }
        }
        return $this->json(200, 'Success');
    }
    /**
     * 获取用户基本信息
     * @param
     * @return \think\response\Json
     */
    public function getUserInfo()
    {
        $version_info = VersionModel::getVersion('1', 'cn');
        return $this->json(200, 'Success', [
            'user_id' => $this->request->user['id'],
            'account' => $this->request->user['account'],
            'avatar' => $this->request->user['avatar'],
            'nickname' => $this->request->user['nickname'],
            'invitation_code' => $this->request->user['invitation_code'],
//            'invitation_url' => env('APP.HOST') . '/h5/?code=' . $this->request->user['invitation_code'],
            'invitation_url' => $version_info['url'] ?? '',
            'is_bind_inviter' => $this->request->user['inviter_user_id'] ? 1 : 0,
            'point' => $this->request->user['point']
        ]);
    }
    /**
     * 绑定邀请人
     * @param string $invitation_code 邀请码
     * @return \think\response\Json
     */
    public function bindInviter($invitation_code = '')
    {
        $invitation_code = trim($invitation_code);
        if (empty($invitation_code)) {
            return $this->json(400, 'Parameter error');
        }
        if ($this->request->user['inviter_user_id']) {
            return $this->json(400, 'The inviter already exists');
        }
        $inviter_id = UserModel::getIdByInvitationCode($invitation_code);
        if (!$inviter_id) {
            return $this->json(400, 'Invitation code is wrong');
        }
        if ($inviter_id == $this->request->user['id']) {
            return $this->json(400, 'Cannot invite myself');
        }
        if (UserModel::bindInviter($this->request->user['id'], $inviter_id)) {
            $point = 0;
            $every_task_list = InviteTaskModel::getListByType('1');
            foreach ($every_task_list as $every_task_info) {
                $buff_info = InviteBuffModel::createBuff($this->request->user['id'], $every_task_info['id']);
                $bonus_info = InviteBonusModel::saveBonus($this->request->user['id'], $buff_info['id']);
                $point += $bonus_info['amount'];
            }
            $day_task_list = InviteTaskModel::getListByType('2');
            if ($day_task_list) {
                $today_invite_num = InviteUserModel::getInviteNum($inviter_id, date('Y-m-d'));
                foreach ($day_task_list as $day_task_info) {
                    if ($today_invite_num > $day_task_info['num']) {
                        $buff_info_get = InviteBuffModel::getByUserAndTask($this->request->user['id'], $day_task_info['id'], date('Y-m-d'));
                        if (!$buff_info_get) {
                            $buff_info = InviteBuffModel::createBuff($this->request->user['id'], $day_task_info['id']);
                            $bonus_info = InviteBonusModel::saveBonus($this->request->user['id'], $buff_info['id']);
                            $point += $bonus_info['amount'];
                        }
                    }
                }
            }
            $all_task_list = InviteTaskModel::getListByType('3');
            if ($all_task_list) {
                $all_invite_num = InviteUserModel::getInviteNum($inviter_id);
                foreach ($all_task_list as $all_task_info) {
                    if ($all_invite_num > $all_task_info['num']) {
                        $buff_info_get = InviteBuffModel::getByUserAndTask($this->request->user['id'], $all_task_info['id']);
                        if (!$buff_info_get) {
                            $buff_info = InviteBuffModel::createBuff($this->request->user['id'], $all_task_info['id']);
                            $bonus_info = InviteBonusModel::saveBonus($this->request->user['id'], $buff_info['id']);
                            $point += $bonus_info['amount'];
                        }
                    }
                }
            }
            UserModel::updatePoint($this->request->user['id'], 1, $point);
            return $this->json(200, 'Success');
        } else {
            return $this->json(400, 'Fail');
        }
    }
    /**
     * 获取邀请列表
     * @param
     * @return \think\response\Json
     */
    public function invitationList()
    {
        $user_list = UserModel::getInvitationList($this->request->user['id']);
        return $this->json(200, 'Success', [
            'invitation' => $user_list
        ]);
    }
    /**
     * 改昵称
     * @param string $nickname 钱包地址
     * @return \think\response\Json
     */
    public function changeNickname($nickname = '')
    {
        $nickname = trim($nickname);
        if (empty($nickname)) {
            return $this->json(400, 'Parameter error');
        }
        if (UserModel::updateNickname($this->request->user['id'], $nickname)) {
            ImService::syncUser($this->request->user['account'], [
                'nickname' => $nickname
            ]);
            return $this->json(200, 'Success', [
                'nickname' => $nickname
            ]);
        } else {
            return $this->json(400, 'Fail');
        }
    }
    /**
     * 改头像
     * @param string $avatar 头像
     * @return \think\response\Json
     */
    public function changeAvatar($avatar = '')
    {
        $avatar = trim($avatar);
        if (empty($avatar)) {
            return $this->json(400, 'Parameter error');
        }
        if (UserModel::updateAvatar($this->request->user['id'], $avatar)) {
            ImService::syncUser($this->request->user['account'], [
                'avatar' => $avatar
            ]);
            return $this->json(200, 'Success', [
                'avatar' => $avatar
            ]);
        } else {
            return $this->json(400, 'Fail');
        }
    }
    /**
     * 获取奖励
     * @param
     * @return \think\response\Json
     */
    public function bonus()
    {
        $buff_num = InviteBuffModel::getBuffTotal($this->request->user['id']);
        return $this->json(200, 'Success', [
            'point' => formatAmount($this->request->user['point']),
            'buff' => $buff_num,
            'time' => '24:00:00'
        ]);
    }
    /**
     * 获取奖励列表
     * @param int $type 类型，1收入，2支出
     * @return \think\response\Json
     */
    public function bonusList($type = 0)
    {
        $point_list = InviteBonusModel::getListByUser($this->request->user['id'], $type);
        return $this->json(200, 'Success', [
            'point' => $point_list
        ]);
    }
}
