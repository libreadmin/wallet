<?php
/**
 * SWAP合约模型
 */
namespace app\admin\model;

use app\common\model\SwapContractModel as CommonSwapContractModel;

class SwapContractModel extends CommonSwapContractModel
{
    /**
     * 获取Factory合约
     * @param int $swap_id SWAP ID
     * @param string $chainid 链ID
     * @return string
     */
    public static function getFactory($swap_id = 0, $chainid = '')
    {
        $info = self::detail(['swap_id' => $swap_id, 'chainid' => $chainid], 'factory_address');
        return $info ? $info['factory_address'] : '';
    }
}
