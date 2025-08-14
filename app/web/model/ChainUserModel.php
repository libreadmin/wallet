<?php
/**
 * 自定义链模型
 */
namespace app\web\model;

use app\common\model\ChainUserModel as CommonChainUserModel;

class ChainUserModel extends CommonChainUserModel
{
    /**
     * 获取全部链
     * @param string|int $is_main 是否主网，0否，1是，空全部
     * @return array
     */
    public static function getAll($is_main = '')
    {
        $chain_list = self::list(0, 0, ['is_main' => $is_main], 'id_asc', 'chainid, rpc_url, name, full_name, token_image, token_name, symbol, image, transaction_explorer_url, explorer_url_address, explorer_url_block, explorer_url_tx, explorer_api, is_main');
        return $chain_list->toArray();
    }
    /**
     * 根据链ID获取列表
     * @param array $chainid 链ID
     * @return array
     */
    public static function getListByChainid($chainid = 0)
    {
        $chain_list = self::list(0, 0, ['chainid' => $chainid], 'id_asc', 'chainid, rpc_url, name, full_name, token_image, token_name, symbol, image, transaction_explorer_url, explorer_url_address, explorer_url_block, explorer_url_tx, explorer_api, is_main');
        return $chain_list->toArray();
    }
    /**
     * 根据链ID获取详情
     * @param array $chainid 链ID
     * @return array
     */
    public static function getByChainid($chainid = 0)
    {
        $info = self::detail(['chainid' => $chainid], 'chainid, short_name, rpc_url, name, full_name, token_image, token_name, symbol, decimals, total_supply, image, transaction_explorer_url, explorer_url_address, explorer_url_block, explorer_url_tx, explorer_api, is_main, introduction');
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
    /**
     * 根据链ID获取名称
     * @param array $chainid 链ID
     * @return string
     */
    public static function getNameByChainid($chainid = 0)
    {
        $info = self::detail(['chainid' => $chainid], 'name');
        return $info ? $info['name'] : '';
    }
    /**
     * 根据链ID获取短名称
     * @param array $chainid 链ID
     * @return string
     */
    public static function getShortNameByChainid($chainid = 0)
    {
        $info = self::detail(['chainid' => $chainid], 'short_name');
        return $info ? $info['short_name'] : '';
    }
    /**
     * 根据链ID获取RPC地址
     * @param array $chainid 链ID
     * @return string
     */
    public static function getRpcUrlByChainid($chainid = 0)
    {
        $info = self::detail(['chainid' => $chainid], 'rpc_url');
        return $info ? $info['rpc_url'] : '';
    }
}
