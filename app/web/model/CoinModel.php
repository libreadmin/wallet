<?php
/**
 * 代币模型
 */
namespace app\web\model;

use app\common\model\CoinModel as CommonCoinModel;

class CoinModel extends CommonCoinModel
{
    /**
     * 获取热门代币地址
     * @param string $chainid 链ID
     * @param string $keywords 关键词
     * @return array
     */
    public static function getTopByChainid($chainid = '', $keywords = '')
    {
        if ($keywords) {
            if (preg_match('/^0x[a-fA-F0-9]{40}$/', $keywords) >= 1) {
                $coin_list = self::list(0, 0, ['chainid' => $chainid, 'address' => $keywords], 'sort_asc,id_desc', 'chainid, address, name, symbol, image, decimals, is_top');
            } else {
                $coin_list = self::list(0, 0, ['chainid' => $chainid, 'keywords' => $keywords], 'sort_asc,id_desc', 'chainid, address, name, symbol, image, decimals, is_top');
            }
        } else {
            $coin_list = self::list(0, 0, ['chainid' => $chainid, 'is_top' => 1], 'sort_asc,id_desc', 'chainid, address, name, symbol, image, decimals, is_top');
        }
        return $coin_list->toArray();
    }
    /**
     * 获取直接在链下显示的代币地址
     * @param string $chainid 链ID
     * @return array
     */
    public static function getShowByChainid($chainid = '')
    {
        if ($chainid) {
            $coin_list = self::list(0, 0, ['chainid' => $chainid, 'is_show' => 1], 'sort_asc,id_desc', 'chainid, address, name, symbol, image, decimals');
        } else {
            $coin_list = self::list(0, 0, ['is_show' => 1], 'sort_asc,id_desc', 'chainid, address, name, symbol, image, decimals');
        }
        return $coin_list->toArray();
    }
    /**
     * 通过代币地址查记录
     * @param string $address 代币地址
     * @return array
     */
    public static function getByAddress($address = '')
    {
        $coin_info = self::detail(['address' => $address], 'chainid, address, name, symbol, image, decimals, is_top');
        if ($coin_info) {
            return $coin_info->toArray();
        }
        return [];
    }
    /**
     * 通过代币地址获取列表
     * @param string $chainid 链ID
     * @param string $address 代币地址
     * @return array
     */
    public static function getListByChainidAndAddress($chainid = '', $address = '')
    {
        $coin_list = self::list(0, 0, ['chainid' => $chainid, 'address' => $address], 'sort asc,id desc', 'address, name, symbol, image, decimals');
        return $coin_list->toArray();
    }
}
