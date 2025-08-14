<?php
/**
 * DAPP浏览器链模型
 */
namespace app\admin\model;

use app\common\model\DappChainModel as CommonDappChainModel;

class DappChainModel extends CommonDappChainModel
{
    /**
     * 获取全部
     * @param array $data 数据
     * @return array
     */
    public static function getAll($data = [])
    {
        $field = 'id, chainid, name, image_color, image_grey, sort';
        $sort = 'sort_asc,id_desc';
        $list = self::list(0, 0, $data, $sort, $field);
        return $list->toArray();
    }
    /**
     * 获取编辑用详情
     * @param int $id DAPP浏览器类型ID
     * @return array
     */
    public static function getInfo($id = 0)
    {
        $field = 'id, chainid, name, image_color, image_grey, sort';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
    /**
     * 根据链ID获取名称
     * @param string $chainid 链ID
     * @return string
     */
    public static function getNameByChainid($chainid = 0)
    {
        $info = self::detail(['chainid' => $chainid], 'id, name');
        return $info['name'] ?? '';
    }
    /**
     * 根据ID获取名称
     * @param int $id DAPP浏览器链ID
     * @return string
     */
    public static function getNameById($id = 0)
    {
        $info = self::detail($id, 'id, name');
        return $info['name'] ?? '';
    }
    /**
     * 获取筛选项
     * @param
     * @return array
     */
    public static function getOption()
    {
        $list = self::list(0, 0, [], 'sort_asc,id_desc', 'chainid, name');
        return $list->toArray();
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
            $dapp_chain_info = self::detail($data['id'], 'chainid');
            if ($dapp_chain_info && $dapp_chain_info['chainid'] != $data['chainid']) {
                $dapp_list = DappModel::getChainidAll($dapp_chain_info['chainid']);
                foreach ($dapp_list as $dapp_info) {
                    $chainid_item = [];
                    foreach ($dapp_info['chainid'] as $chainid) {
                        if ($chainid == $dapp_chain_info['chainid']) {
                            $chainid_item[] = $data['chainid'];
                        } else {
                            $chainid_item[] = $chainid;
                        }
                    }
                    DappModel::updateChainid($dapp_info['id'], $chainid_item);
                }
            }
            parent::edit($data);
            self::commit();
            return true;
        } catch (\Exception $e) {
            self::rollback();
            return false;
        }
    }
    /**
     * 删除
     * @param int $id DAPP浏览器链ID
     * @return bool
     */
    public static function submitDel($id = 0)
    {
        self::startTrans();
        try {
            $dapp_chain_info = self::detail($id, 'chainid');
            $dapp_list = DappModel::getChainidAll($dapp_chain_info['chainid']);
            foreach ($dapp_list as $dapp_info) {
                $chainid_item = [];
                foreach ($dapp_info['chainid'] as $chainid) {
                    if ($chainid != $dapp_chain_info['chainid']) {
                        $chainid_item[] = $chainid;
                    }
                }
                DappModel::updateChainid($dapp_info['id'], $chainid_item);
            }
            parent::del($id);
            self::commit();
            return true;
        } catch (\Exception $e) {
            self::rollback();
            return false;
        }
    }
}
