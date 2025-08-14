<?php
/**
 * 链模型
 */
namespace app\admin\model;

use app\common\model\ChainModel as CommonChainModel;
use app\admin\model\RpcModel;
use app\admin\model\CoinModel;

class ChainModel extends CommonChainModel
{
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
     * 通过链ID获取名称列表
     * @param array $chainid 链ID
     * @return array
     */
    public static function getNameListByChainid($chainid = [])
    {
        $list = self::list(0, 0, ['chainid' => $chainid], 'sort_asc,id_desc', 'chainid, name');
        return $list->toArray();
    }
    /**
     * 通过链ID获取RPC地址
     * @param string $chainid 链ID
     * @return string
     */
    public static function getRpcUrlByChainid($chainid = [])
    {
        $info = self::detail(['chainid' => $chainid], 'chainid, rpc_url');
        return $info['rpc_url'] ?? '';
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
     * 获取列表
     * @param int $page 页码
     * @param array $data 数据
     * @return array
     */
    public static function getList($page = 1, $data = [])
    {
        $rows = 10;
        $field = 'id, rpc_url, chainid, name, full_name, symbol, decimals, image, is_main, sort';
        $sort = 'sort_asc,id_desc';
        $list = self::list($rows, $page, $data, $sort, $field);
        return $list->toArray();
    }
    /**
     * 获取编辑用详情
     * @param int $id 链ID
     * @return array
     */
    public static function getInfo($id = 0)
    {
        $field = 'id, rpc_id, rpc_url, chainid, image, name, full_name, token_image, token_name, symbol, decimals, total_supply, transaction_explorer_url, explorer_url_address, explorer_url_block, explorer_url_tx, explorer_api, is_main, sort';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
            if ($info['rpc_id']) {
                $rpc_info = RpcModel::getInfo($info['rpc_id']);
            }
            $info['rpc_name'] = $rpc_info['name'] ?? '';
            unset($info['rpc_id']);
        }
        return $info;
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
            if (!empty($data['rpc_url'])) {
                $rpc_data = [
                    'chainid' => $data['chainid'],
                    'rpc_url' => $data['rpc_url'],
                    'name' => $data['rpc_name'],
                    'is_default' => 1,
                    'sort' => '0'
                ];
                $rpc_info = RpcModel::add($rpc_data);
                RpcUserModel::saveData($data['chainid'], $data['rpc_url'], $data['rpc_name'], 1);
            }
            $data['rpc_id'] = $rpc_info['id'] ?? 0;
            parent::add($data);
            $rpc_user_info = RpcUserModel::detail(['rpc_url' => $data['rpc_url']], 'id');
            $data['rpc_id'] = $rpc_user_info['id'] ?? 0;
            ChainUserModel::saveData($data['chainid'], $data);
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
            $rpc_user_info = RpcUserModel::detail(['rpc_url' => $data['rpc_url']], 'id');
            $data['rpc_id'] = $rpc_user_info['id'] ?? 0;
            ChainUserModel::saveData($data['chainid'], $data);
            self::commit();
            return true;
        } catch (\Exception $e) {
            self::rollback();
            return false;
        }
    }
    /**
     * 编辑RPC地址
     * @param int $chainid 链ID
     * @param int $rpc_id RPC地址ID
     * @param string $rpc_url RPC地址
     * @return ChainModel
     */
    public static function updateRpc($chainid = 0, $rpc_id = 0, $rpc_url = '')
    {
        return self::where('chainid', $chainid)->update([
            'rpc_id' => $rpc_id,
            'rpc_url' => $rpc_url
        ]);
    }
    /**
     * 删除
     * @param int $id 链ID
     * @return bool
     */
    public static function submitDel($id = '')
    {
        self::startTrans();
        try {
            $chain_info = self::detail($id, 'chainid');
            if ($chain_info) {
                RpcModel::delByChainid($chain_info['chainid']);
                CoinModel::delByChainid($chain_info['chainid']);
                self::del($id);
            }
            self::commit();
            return true;
        } catch (\Exception $e) {
            self::rollback();
            return false;
        }
    }
}
