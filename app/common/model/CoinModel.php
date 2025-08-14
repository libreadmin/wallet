<?php
/**
 * 代币模型
 */
namespace app\common\model;

class CoinModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'coin';
    /**
     * 获取data
     * @param array $data 数据
     * @return array
     */
    protected static function setSave($data = [])
    {
        $save_data = [
            'chainid' => $data['chainid'] ?? '',
            'address' => $data['address'] ?? '',
            'name' => $data['name'] ?? '',
            'symbol' => $data['symbol'] ?? '',
            'image' => $data['image'] ?? '',
            'decimals' => $data['decimals'] ?? '',
            'is_top' => $data['is_top'] ?? '0',
            'is_show' => $data['is_show'] ?? '0',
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
        if (!empty($data['address'])) {
            if (is_array($data['address'])) {
                $where[] = ['address', 'IN', $data['address']];
            } else {
                $where[] = ['address', '=', $data['address']];
            }
        }
        if (!empty($data['is_top']) || (isset($data['is_top']) && $data['is_top'] == '0')) {
            $where[] = ['is_top', '=', $data['is_top']];
        }
        if (!empty($data['is_show']) || (isset($data['is_show']) && $data['is_show'] == '0')) {
            $where[] = ['is_show', '=', $data['is_show']];
        }
        if (!empty($data['keywords'])) {
            $where[] = ['name|symbol', 'LIKE', '%' . $data['keywords'] . '%'];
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
