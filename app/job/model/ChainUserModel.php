<?php
/**
 * 自定义链模型
 */
namespace app\job\model;

use app\common\model\ChainUserModel as CommonChainUserModel;

class ChainUserModel extends CommonChainUserModel
{
    /**
     * 根据链ID获取列表
     * @param array $chainid 链ID
     * @return array
     */
    public static function getAllByChainid($chainid = 0)
    {
        $chain_list = self::list(0, 0, ['chainid' => $chainid], 'id_asc', 'chainid, rpc_url');
        return $chain_list->toArray();
    }
}
