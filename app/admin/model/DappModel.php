<?php
/**
 * DAPP浏览器模型
 */
namespace app\admin\model;

use app\common\model\DappModel as CommonDappModel;
use app\admin\model\DappTypeModel;
use app\admin\model\ChainModel;

class DappModel extends CommonDappModel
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
        $field = 'id, image, name_cn, type, chainid, url, is_recommend, sort';
        $sort = 'sort_asc,id_desc';
        $list = self::list($rows, $page, $data, $sort, $field)->each(function($item) {
            $type = [];
            foreach ($item['type'] as $type_value) {
                $type[] = DappTypeModel::getNameById($type_value);
            }
            $item['type_text'] = implode('、', $type);
            $chain_name = [];
            foreach ($item['chainid'] as $chainid_value) {
                $chain_name[] = DappChainModel::getNameByChainid($chainid_value);
            }
            $item['chain_text'] = implode('、', $chain_name);
            unset($item['type']);
            unset($item['chainid']);
            return $item;
        });
        return $list->toArray();
    }
    /**
     * 获取编辑用详情
     * @param int $id DAPP浏览器ID
     * @return array
     */
    public static function getInfo($id = 0)
    {
        $field = 'id, type, chainid, image, name_cn, name_en, name_kor, name_jp, name_cht, description_cn, description_en, description_kor, description_jp, description_cht, url, twitter, telegram, discord, is_recommend, sort';
        $dapp_info = self::detail($id, $field);
        if ($dapp_info) {
            $dapp_info = $dapp_info->toArray();
        }
        return $dapp_info;
    }
    /**
     * 获取链ID列表
     * @param int $chainid 链ID
     * @return array
     */
    public static function getChainidAll($chainid = 0)
    {
        $field = 'id, chainid';
        $sort = 'sort_asc,id_desc';
        $list = self::list(0, 0, ['chainid' => $chainid], $sort, $field);
        return $list->toArray();
    }
    /**
     * 获取类型列表
     * @param int $type 类型
     * @return array
     */
    public static function getTypeAll($type = 0)
    {
        $field = 'id, type';
        $sort = 'sort_asc,id_desc';
        $list = self::list(0, 0, ['type' => $type], $sort, $field);
        return $list->toArray();
    }
    /**
     * 更改链ID
     * @param int $id DAPP地址ID
     * @param array $chainid 链ID
     * @return DappModel
     */
    public static function updateChainid($id = 0, $chainid = [])
    {
        return self::update([
            'id' => $id,
            'chainid' => $chainid
        ]);
    }
    /**
     * 更改链ID
     * @param int $id DAPP地址ID
     * @param array $type 类型
     * @return DappModel
     */
    public static function updateType($id = 0, $type = [])
    {
        return self::update([
            'id' => $id,
            'type' => $type
        ]);
    }
}
