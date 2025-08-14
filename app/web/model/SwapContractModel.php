<?php
/**
 * SWAP合约模型
 */
namespace app\web\model;

use app\common\model\SwapContractModel as CommonSwapContractModel;

class SwapContractModel extends CommonSwapContractModel
{
    /**
     * 获取公链在指定swap中对应的合约
     * @param string $chainid 链ID
     * @param int $swap_id SWAP ID
     * @return array|null
     */
    public static function getContractByChainid($chainid = '', $swap_id = 0)
    {
        $info = self::detail(['chainid' => $chainid, 'swap_id' => $swap_id], 'chainid, router_address, factory_address, weth');
        if ($info) {
            return $info->toArray();
        }
        return $info;
    }
}
