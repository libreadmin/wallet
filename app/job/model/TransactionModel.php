<?php
/**
 * 交易模型
 */
namespace app\job\model;

use app\common\model\TransactionModel as CommonTransactionModel;

class TransactionModel extends CommonTransactionModel
{
    /**
     * 通过起始ID，按链ID、地址分组查询代币
     * @param int $start_id 起始ID
     * @return array
     */
    public static function getAddressGroupListFromId($start_id = 0)
    {
        $list = self::where('id', '>', $start_id)
            ->where('address', '<>', '')
            ->field('max(id) as id, chainid, address')
            ->group('chainid, address')
            ->select();
        return $list->toArray();
    }
}
