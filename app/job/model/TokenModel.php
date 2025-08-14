<?php
/**
 * 代币
 */
namespace app\job\model;

use app\common\model\TokenModel as CommonTokenModel;

class TokenModel extends CommonTokenModel
{
    /**
     * 通过链ID和地址查询数据是否存在
     * @param string $chainid 链ID
     * @param string $address 地址
     * @return bool
     */
    public static function checkByChainidAndAddress($chainid = '', $address = '')
    {
        return self::isExist(['chainid' => $chainid, 'address' => $address]);
    }
    /**
     * 保存
     * @param string $chainid 链ID
     * @param string $address 合约地址
     * @param string $name 名称
     * @param string $symbol 符号
     * @param string $decimals 精度
     * @return \app\common\model\BaseModel
     */
    public static function addSave($chainid = '', $address = '', $name = '', $symbol = '', $decimals = '')
    {
        $data = compact('chainid', 'address', 'name', 'symbol', 'decimals');
        return self::add($data);
    }
}
