<?php
/**
 * RPC地址模型
 */
namespace app\common\model;

class RpcModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'rpc';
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
            'is_default' => $data['is_default'] ?? '0',
            'sort' => $data['sort'] ?? '0'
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
                    case 'sort_desc':
                        $order['sort'] = 'desc';
                        break;
                    case 'sort_asc':
                        $order['sort'] = 'asc';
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
