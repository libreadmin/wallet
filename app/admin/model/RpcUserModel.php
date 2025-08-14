<?php
/**
 * RPC地址用户自定义模型
 */
namespace app\admin\model;

use app\common\model\RpcUserModel as CommonRpcUserModel;
use app\admin\model\ChainUserModel;

class RpcUserModel extends CommonRpcUserModel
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
        $field = 'id, chainid, rpc_url, name, block_height';
        $sort = 'id_desc';
        $list = self::list($rows, $page, $data, $sort, $field);
        $chainid_item = $list->column('chainid');
        $chain_list = ChainUserModel::getNameListByChainid($chainid_item);
        $chain_item = array_column($chain_list, 'name', 'chainid');
        $list->each(function($item) use($chain_item) {
            $item['chain_name'] = $chain_item[$item['chainid']] ?? '';
            return $item;
        });
        return $list->toArray();
    }
    /**
     * 获取编辑用详情
     * @param int $id RPC地址ID
     * @return array
     */
    public static function getInfo($id = 0)
    {
        $field = 'id, chainid, rpc_url, name, is_default';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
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
            if ($data['is_default']) {
                self::cancelByChainid($data['chainid']);
            }
            $info = parent::add($data);
            if ($data['is_default']) {
                ChainUserModel::updateRpc($data['chainid'], $info['id'], $data['rpc_url']);
            }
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
     * @param int $is_default 是否默认，0否，1是
     * @return bool
     */
    public static function submitEdit($data = [], $is_default = 0)
    {
        self::startTrans();
        try {
            if ($data['is_default']) {
                self::cancelByChainid($data['chainid']);
            }
            if ($data['is_default'] || $is_default) {
                ChainUserModel::updateRpc($data['chainid'], $data['id'], $data['rpc_url']);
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
     * 根据链ID取消默认
     * @param string $chainid 链ID
     * @return RpcUserModel
     */
    public static function cancelByChainid($chainid = '')
    {
        return self::where('chainid', $chainid)->update([
            'is_default' => 0
        ]);
    }
    /**
     * 通过链ID删除RPC地址
     * @param string $chainid 链ID
     * @return RpcUserModel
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
     * @param string $rpc_url RPC地址
     * @param string $name 名称
     * @param int $is_default 是否默认，0否，1是
     * @return \app\common\model\BaseModel
     */
    public static function saveData($chainid = '', $rpc_url = '', $name = '', $is_default = '')
    {
        $data = compact('chainid', 'rpc_url', 'name', 'is_default');
        $rpc_info = self::detail(['rpc_url' => $rpc_url, 'chainid' => $chainid], 'id');
        if ($rpc_info) {
            $data['id'] = $rpc_info['id'];
            return self::edit($data);
        } else {
            return self::add($data);
        }
    }
}
