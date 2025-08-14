<?php
/**
 * 用户模型
 */
namespace app\web\model;

use app\common\model\UserModel as CommonUserModel;
use app\web\model\AccountModel;
use app\web\model\SettingModel;

class UserModel extends CommonUserModel
{
    /**
     * 获取默认昵称
     * @param
     * @return string
     */
    public static function setDefaultNickname()
    {
        return 'U' . makeRandCode('ABCDEFGHJKLMNPQRSTUVWXYabcdefghjklmnpqrstuvwxy');
    }
    /**
     * 获取默认头像
     * @param
     * @return string
     */
    public static function setDefaultAvatar()
    {
        $project_setting_info = SettingModel::getItem('project');
        return $project_setting_info ? $project_setting_info['user_default_avatar'] : '';
    }
    /**
     * 创建数据
     * @param string $account 钱包地址
     * @param string $pwd 密码
     * @return \app\common\model\BaseModel
     */
    public static function createData($account = '', $pwd = '')
    {
        return UserModel::add([
            'nickname' => self::setDefaultNickname(),
            'avatar' => self::setDefaultAvatar(),
            'account' => $account,
            'pwd' => $pwd
        ]);
    }
    /**
     * 修改昵称
     * @param int $user_id 用户ID
     * @param string $nickname 昵称
     * @return \app\common\model\BaseModel
     */
    public static function updateNickname($user_id = 0, $nickname = '')
    {
        return UserModel::where('id', $user_id)->update(['nickname' => $nickname]);
    }
    /**
     * 修改头像
     * @param int $user_id 用户ID
     * @param string $avatar 头像
     * @return \app\common\model\BaseModel
     */
    public static function updateAvatar($user_id = 0, $avatar = '')
    {
        return UserModel::where('id', $user_id)->update(['avatar' => $avatar]);
    }
    /**
     * 增减积分
     * @param int $user_id 用户ID
     * @param int $type 类型，1新增，2减少
     * @param float $points 积分
     * @return \app\common\model\BaseModel|false
     */
    public static function updatePoint($user_id = 0, $type = 0, $points = 0)
    {
        if ($type == '1') {
            return UserModel::where('id', $user_id)->inc('point', $points)->update();
        } elseif ($type == '2') {
            return UserModel::where('id', $user_id)->dec('point', $points)->update();
        }
        return false;
    }
    /**
     * 绑定邀请人
     * @param int $user_id 用户ID
     * @param int $inviter_user_id 邀请人用户ID
     * @param string $meta_info 手机meta
     * @return bool
     */
    public static function bindInviter($user_id = 0, $inviter_user_id = 0, $meta_info = '')
    {
        self::startTrans();
        try {
            self::where('id', $user_id)->update(['inviter_user_id' => $inviter_user_id]);
            InviteUserModel::saveInviter($user_id, $inviter_user_id, $meta_info);
            self::commit();
            return true;
        } catch (\Exception $e) {
            self::rollback();
            return false;
        }
    }
    /**
     * 获取邀请记录
     * @param int $user_id 用户ID
     * @return array
     */
    public static function getInvitationList($user_id = 0)
    {
        $user_list = self::list(0, 0, ['inviter_user_id' => $user_id], 'id_asc', 'account, avatar, nickname');
        return $user_list->toArray();
    }
    /**
     * 获取邀请人数
     * @param int $user_id 用户ID
     * @return int
     */
    public static function getInviteNum($user_id = 0)
    {
        return self::num(['inviter_user_id' => $user_id]);
    }
    /**
     * 根据用户ID获取是否存在
     * @param int $id 用户ID
     * @return bool
     */
    public static function checkId($id = '')
    {
        return !!self::detail(['id' => $id], 'id');
    }
    /**
     * 根据钱包地址获取用户ID
     * @param string $account 钱包地址
     * @return int
     */
    public static function getIdByAccount($account = '')
    {
        $user_info = self::detail(['account' => $account], 'id');
        return $user_info ? $user_info['id'] : 0;
    }
    /**
     * 根据邀请码获取用户ID
     * @param string $invitation_code 邀请码
     * @return int
     */
    public static function getIdByInvitationCode($invitation_code = '')
    {
        $user_info = self::detail(['invitation_code' => $invitation_code], 'id');
        return $user_info ? $user_info['id'] : 0;
    }
    /**
     * 获取基本信息
     * @param int $user_id 用户ID
     * @return array|null
     */
    public static function getBase($user_id = '')
    {
        $user_info = self::detail($user_id, 'id, nickname, avatar');
        if ($user_info) {
            $user_info = $user_info->toArray();
        }
        return $user_info;
    }
    /**
     * 获取账号
     * @param int $user_id 用户ID
     * @return string
     */
    public static function getAccount($user_id = '')
    {
        $user_info = self::detail($user_id, 'id, account');
        return $user_info ? $user_info['account'] : '';
    }
    /**
     * 获取全部用户钱包
     * @param string $account 钱包地址
     * @return array
     */
    public static function getUserAllAccount($account = '')
    {
        $user_info = self::detail(['account' => $account], 'id');
        if ($user_info) {
            return AccountModel::getByUserId($user_info['id']);
        }
        return [];
    }
}
