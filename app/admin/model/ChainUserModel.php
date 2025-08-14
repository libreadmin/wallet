<?php
/**
 * 链用户自定义模型
 */
namespace app\admin\model;

use app\common\model\ChainUserModel as CommonChainUserModel;
use app\admin\model\RpcUserModel;
use app\admin\model\TokenModel;

class ChainUserModel extends CommonChainUserModel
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
        $list = self::list(0, 0, ['chainid' => $chainid], 'id_desc', 'chainid, name');
        return $list->toArray();
    }
    /**
     * 通过链ID获取RPC地址
     * @param string $chainid 链ID
     * @return string
     */
    public static function getRpcUrlByChainid($chainid = '')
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
        $list = self::list(0, 0, [], 'id_desc', 'chainid, name');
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
        $field = 'id, rpc_url, chainid, name, full_name, symbol, decimals, image, is_main';
        $sort = 'id_desc';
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
        $field = 'id, rpc_id, rpc_url, chainid, name, full_name, token_image, token_name, symbol, decimals, total_supply, image, transaction_explorer_url, explorer_url_address, explorer_url_block, explorer_url_tx, explorer_api, is_main, introduction';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
            if ($info['rpc_id']) {
                $rpc_info = RpcUserModel::getInfo($info['rpc_id']);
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
                    'is_default' => 1
                ];
                $rpc_info = RpcUserModel::add($rpc_data);
            }
            $data['rpc_id'] = $rpc_info['id'] ?? 0;
            parent::add($data);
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
     * @return ChainUserModel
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
                RpcUserModel::delByChainid($chain_info['chainid']);
                TokenModel::delByChainid($chain_info['chainid']);
                self::del($id);
            }
            self::commit();
            return true;
        } catch (\Exception $e) {
            self::rollback();
            return false;
        }
    }
    /**
     * 保存
     * @param string $chainid 链ID
     * @param array $data 数据
     * @return \app\common\model\BaseModel
     */
    public static function saveData($chainid = '', $data = [])
    {
        $chain_info = self::detail(['chainid' => $chainid], 'id');
        if ($chain_info) {
            $data['id'] = $chain_info['id'];
            return self::edit($data);
        } else {
            if (isset($data['id'])) {
                unset($data['id']);
            }
            return self::add($data);
        }
    }
}
