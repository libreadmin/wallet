<?php
/**
 * 代币申请模型
 */
namespace app\web\model;

use app\common\model\TokenApplyModel as CommonTokenApplyModel;

class TokenApplyModel extends CommonTokenApplyModel
{
    /**
     * 获取申请状态
     * @param string $chainid 链ID
     * @param string $address 合约地址
     * @return int
     */
    public static function getApplyStatus($chainid = '', $address = '')
    {
        $info = self::detail(['chainid' => $chainid, 'address' => $address], 'status', '', 'id_desc');
        if ($info) {
            return (int)$info['status'];
        }
        return -1;
    }

}
