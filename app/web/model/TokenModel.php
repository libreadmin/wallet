<?php
/**
 * 代币模型
 */
namespace app\web\model;

use app\common\model\TokenModel as CommonTokenModel;

class TokenModel extends CommonTokenModel
{
    /**
     * 通过代币地址查记录
     * @param string $address 代币地址
     * @return array
     */
    public static function getListByAddress($address = '')
    {
        $token_list = self::list(0, 0, ['address' => $address], '', 'chainid, address, name, symbol, image, decimals');
        return $token_list->toArray();
    }
    /**
     * 通过链ID和代币地址查记录
     * @param string $chainid 链ID
     * @param string $address 代币地址
     * @return array
     */
    public static function getByAddress($chainid = '', $address = '')
    {
        $token_info = self::detail(['chainid' => $chainid, 'address' => $address], 'chainid, address, name, symbol, image, decimals, introduction');
        if ($token_info) {
            return $token_info->toArray();
        }
        return $token_info;
    }
    /**
     * 通过代币地址获取列表
     * @param string $chainid 链ID
     * @param string $address 代币地址
     * @return array
     */
    public static function getListByChainidAndAddress($chainid = '', $address = '')
    {
        $coin_list = self::list(0, 0, ['chainid' => $chainid, 'address' => $address], 'id_desc', 'address, name, symbol, image, decimals');
        return $coin_list->toArray();
    }
    /**
     * 通过链ID和代币地址获取精度
     * @param string $chainid 链ID
     * @param string $address 代币地址
     * @return string
     */
    public static function getDecimalsByAddress($chainid = '', $address = '')
    {
        $token_info = self::detail(['chainid' => $chainid, 'address' => $address], 'decimals');
        return $token_info ? $token_info['decimals'] : '';
    }
    /**
     * 保存
     * @param array $data 数据
     * @return \app\common\model\BaseModel
     */
    public static function saveData($data = [])
    {
        $token_info = self::detail(['chainid' => $data['chainid'], 'address' => $data['address']], 'id');
        if ($token_info) {
            $data['id'] = $token_info['id'];
            return self::edit($data);
        } else {
            if (isset($data['id'])) {
                unset($data['id']);
            }
            return self::add($data);
        }
    }
}
