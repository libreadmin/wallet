<?php
/**
 * 链模型
 */
namespace app\common\model;

class ChainModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'chain';
    /**
     * 自动更新
     * @var string
     */
    protected $updateTime = 'update_time';
    /**
     * 获取data
     * @param array $data 数据
     * @return array
     */
    protected static function setSave($data = [])
    {
        $save_data = [
            'rpc_id' => $data['rpc_id'] ?? '0',
            'rpc_url' => $data['rpc_url'] ?? '',
            'chainid' => $data['chainid'] ?? '',
            'image' => $data['image'] ?? '',
            'name' => $data['name'] ?? '',
            'full_name' => $data['full_name'] ?? '',
            'token_image' => $data['token_image'] ?? '',
            'token_name' => $data['token_name'] ?? '',
            'symbol' => $data['symbol'] ?? '',
            'decimals' => $data['decimals'] ?? '',
            'total_supply' => $data['total_supply'] ?? '',
            'transaction_explorer_url' => $data['transaction_explorer_url'] ?? '',
            'explorer_url_address' => $data['explorer_url_address'] ?? '',
            'explorer_url_block' => $data['explorer_url_block'] ?? '',
            'explorer_url_tx' => $data['explorer_url_tx'] ?? '',
            'explorer_api' => $data['explorer_api'] ?? '',
            'is_main' => $data['is_main'] ?? '0',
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
        if (!empty($data['rpc_id'])) {
            $where[] = ['rpc_id', '=', $data['rpc_id']];
        }
        if (!empty($data['rpc_url'])) {
            $where[] = ['rpc_url', '=', $data['rpc_url']];
        }
        if (!empty($data['chainid'])) {
            if (is_array($data['chainid'])) {
                $where[] = ['chainid', 'IN', $data['chainid']];
            } else {
                $where[] = ['chainid', '=', $data['chainid']];
            }
        }
        if (!empty($data['is_main']) || (isset($data['is_main']) && $data['is_main'] == '0')) {
            $where[] = ['is_main', '=', $data['is_main']];
        }
        if (!empty($data['update_time_min'])) {
            $where[] = ['update_time', '>=', $data['update_time_min']];
        }
        if (!empty($data['keywords'])) {
            $where[] = ['name|symbol|rpc_url', '=', $data['keywords']];
        }
        if (!empty($data['id_not'])) {
            $where[] = ['id', '<>', $data['id_not']];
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
