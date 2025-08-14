<?php
/**
 * 代币模型
 */
namespace app\admin\model;

use app\common\model\CoinModel as CommonCoinModel;
use app\admin\model\TokenModel;

class CoinModel extends CommonCoinModel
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
        $field = 'id, chainid, address, name, symbol, decimals, image, is_show, sort';
        $sort = 'sort_asc,id_desc';
        $list = self::list($rows, $page, $data, $sort, $field);
        $chainid_item = $list->column('chainid');
        $chain_list = ChainModel::getNameListByChainid($chainid_item);
        $chain_item = array_column($chain_list, 'name', 'chainid');
        $list->each(function($item) use($chain_item) {
            $item['chain_name'] = $chain_item[$item['chainid']] ?? '';
            return $item;
        });
        return $list->toArray();
    }
    /**
     * 获取编辑用详情
     * @param int $id 代币ID
     * @return array
     */
    public static function getInfo($id = 0)
    {
        $field = 'id, chainid, address, name, symbol, decimals, image, is_top, is_show, sort';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
    /**
     * 通过链ID删除代币
     * @param string $chainid 链ID
     * @return CoinModel
     */
    public static function delByChainid($chainid = '')
    {
        return self::where('chainid', $chainid)->update([
            'delete_time' => time()
        ]);
    }
    /**
     * 创建
     * @param array $data 数据
     * @return bool
     */
    public static function submitAdd($data = [])
    {
        self::startTrans();
        try {
            parent::add($data);
            TokenModel::saveData($data['chainid'], $data['address'], $data['name'], $data['symbol'], $data['decimals'], $data['image']);
            self::commit();
            return true;
        } catch (\Exception $e) {
            self::rollback();
            return false;
        }
    }
    /**
     * 编辑
     * @param array $data 数据
     * @return bool
     */
    public static function submitEdit($data = [])
    {
        self::startTrans();
        try {
            parent::edit($data);
            TokenModel::saveData($data['chainid'], $data['address'], $data['name'], $data['symbol'], $data['decimals'], $data['image']);
            self::commit();
            return true;
        } catch (\Exception $e) {
            self::rollback();
            return false;
        }
    }
}
