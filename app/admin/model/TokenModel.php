<?php
/**
 * 币模型
 */
namespace app\admin\model;

use app\common\model\TokenModel as CommonTokenModel;

class TokenModel extends CommonTokenModel
{
    /**
     * 获取列表
     * @param int $page 页码
     * @param array $data 数据
     * @return array
     */
    public static function getList($page = 1, $data = [])
    {
        $rows = 10;
        $field = 'id, chainid, address, name, symbol, decimals, image';
        $sort = 'id_desc';
        $list = self::list($rows, $page, $data, $sort, $field);
        return $list->toArray();
    }
    /**
     * 获取编辑用详情
     * @param int $id 代币ID
     * @return array
     */
    public static function getInfo($id = 0)
    {
        $field = 'id, chainid, address, name, symbol, decimals, image, introduction';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
    /**
     * 通过链ID删除代币
     * @param string $chainid 链ID
     * @return TokenModel
     */
    public static function delByChainid($chainid = '')
    {
        return self::where('chainid', $chainid)->update([
            'delete_time' => time()
        ]);
    }
    /**
     * 保存
     * @param string $chainid 链ID
     * @param string $address 合约地址
     * @param string $name 名称
     * @param string $symbol 符号
     * @param string $decimals 精度
     * @param string $image 图片
     * @return \app\common\model\BaseModel
     */
    public static function saveData($chainid = '', $address = '', $name = '', $symbol = '', $decimals = '', $image = '')
    {
        $data = compact('chainid', 'address', 'name', 'symbol', 'decimals', 'image');
        $token_info = self::detail(['address' => $address, 'chainid' => $chainid], 'id');
        if ($token_info) {
            $data['id'] = $token_info['id'];
            return self::edit($data);
        } else {
            return self::add($data);
        }
    }
}
