<?php
/**
 * 账户模型
 */
namespace app\web\model;

use app\common\model\AccountModel as CommonAccountModel;
use app\web\model\UserModel;
use app\web\model\TalkModel;

class AccountModel extends CommonAccountModel
{
    /**
     * 无用户创建钱包
     * @param string $account 钱包地址
     * @param string $pwd 密码
     * @return bool|array
     */
    public static function saveAccountWithNoUser($account = '', $pwd = '')
    {
        self::startTrans();
        try {
            $user_id = UserModel::getIdByAccount($account);
            if ($user_id) {
                $user_info = UserModel::getBase($user_id);
            } else {
                $user_info = UserModel::createData($account, $pwd);
                $user_id = $user_info['id'];
                TalkModel::sendSystemDefaultMessage($user_id);
            }
            $account_info = self::where(['user_id' => $user_id, 'account' => $account])->field('id')->find();
            if (!$account_info) {
                self::saveAccount($user_id, $account);
            }
            self::commit();
            return [
                'account' => $account,
                'user_id' => $user_id,
                'nickname' => $user_info['nickname'] ?? '',
                'avatar' => $user_info['avatar'] ?? '',
            ];
        } catch (\Exception $e) {
            self::rollback();
            return false;
        }
    }
    /**
     * 保存账号
     * @param int $user_id 用户ID
     * @param string $account 钱包地址
     * @return \app\common\model\BaseModel
     */
    public static function saveAccount($user_id = '', $account = '')
    {
        return self::add([
            'account' => $account,
            'user_id' => $user_id
        ]);
    }
    /**
     * 根据钱包地址获取详情
     * @param string $account 钱包地址
     * @return array
     */
    public static function getByAccount($account = '')
    {
        $account_info = self::detail(['account' => $account], 'id, user_id, account');
        if ($account_info) {
            return $account_info->toArray();
        }
        return [];
    }
    /**
     * 根据用户ID获取全部钱包地址
     * @param string $user_id 用户ID
     * @return array
     */
    public static function getByUserId($user_id = '')
    {
        $account_list = self::list(0, 0, ['user_id' => $user_id], 'account');
        return $account_list->column('account');
    }
    /**
     * 修改名称
     * @param int $user_id 用户ID
     * @param string $account 钱包地址
     * @param string $name 名称
     * @return AccountModel
     */
    public static function updateName($user_id = 0, $account = '', $name = '')
    {
        return AccountModel::where('account', $account)->where('user_id', $user_id)->update(['name' => $name]);
    }
}
