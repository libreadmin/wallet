<?php
/**
 * RPC地址用户自定义模型
 */
namespace app\common\model;

class RpcUserModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'rpc_user';
    /**
     * 获取data
     * @param array $data 数据
     * @return array
     */
    protected static function setSave($data = [])
    {
        $save_data = [
            'chainid' => $data['chainid'] ?? '0',
            'rpc_url' => $data['rpc_url'] ?? '',
            'name' => $data['name'] ?? '',
            'is_default' => $data['is_default'] ?? '0'
        ];
        if (!empty($data['id'])) {
            $save_data['id'] = $data['id'];
        }
        return $save_data;
    }
    /**
     * 获取where
     * @param array $data 数据
     * @return array
     */
    protected static function setWhere($data = [])
    {
        $where = [];
        if (!empty($data['id'])) {
            $where[] = ['id', '=', $data['id']];
        }
        if (!empty($data['rpc_url'])) {
            $where[] = ['rpc_url', '=', $data['rpc_url']];
        }
        if (!empty($data['chainid'])) {
            $where[] = ['chainid', '=', $data['chainid']];
        }
        if (!empty($data['keywords'])) {
            $where[] = ['name|rpc_url', '=', $data['keywords']];
        }
        if (!empty($data['is_default']) || (isset($data['is_default']) && $data['is_default'] == '0')) {
            $where[] = ['is_default', '=', $data['is_default']];
        }
        return $where;
    }
    /**
     * 获取order
     * @param string $sort 排序条件
     * @return array
     */
    protected static function setOrder($sort = '')
    {
        $sort = explode(',', $sort);
        $order = [];
        if (!empty($sort) && is_array($sort)) {
            foreach ($sort as $value) {
                switch ($value) {
                    case 'id_desc':
                        $order['id'] = 'desc';
                        break;
                    case 'id_asc':
                        $order['id'] = 'asc';
                        break;
                }
            }
        }
        if (empty($order)) {
            $order['id'] = 'desc';
        }
        return $order;
    }
}
