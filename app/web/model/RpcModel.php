<?php
/**
 * RPC地址模型
 */
namespace app\web\model;

use app\common\model\RpcModel as CommonRpcModel;

class RpcModel extends CommonRpcModel
{
    /**
     * 获取链的RPC地址
     * @param string $chainid 链ID
     * @return array
     */
    public static function getAllByChainid($chainid = '')
    {
        $rpc_list = self::list(0, 0, ['chainid' => $chainid], 'id_asc', 'rpc_url, name, block_height');
        return $rpc_list->toArray();
    }
    /**
     * 通过RPC地址ID获取RPC地址
     * @param int $id RPC地址ID
     * @return string
     */
    public static function getUrlById($id = 0)
    {
        $rpc_info = self::detail($id, 'rpc_url');
        return $rpc_info ? $rpc_info['rpc_url'] : '';
    }
}
