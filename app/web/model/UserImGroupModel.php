<?php
/**
 * 用户IM建群权限模型
 */
namespace app\web\model;

use app\common\model\UserImGroupModel as CommonUserImGroupModel;

class UserImGroupModel extends CommonUserImGroupModel
{
    /**
     * 报错建群支付成功后的建群权限
     * @param string $account 钱包地址
     * @param string $money 金额
     * @param string $level 节点数据库ID
     * @return \app\common\model\BaseModel
     */
    public static function paySuccess($account = '', $money = '', $level = '')
    {
        $data = [
            'account' => $account,
            'is_pay' => 1,
            'money' => $money,
            'level' => $level
        ];
        return self::add($data);
    }
    /**
     * 建群级别
     * @param string $account 钱包地址
     * @return array
     */
    public static function getLevel($account = '')
    {
        $group_list = self::list(0, 0, ['account' => $account], 'id_asc', 'level')->toArray();
        $group_level = array_column($group_list, 'level');
        return $group_level ? array_unique($group_level) : [];
    }
}
