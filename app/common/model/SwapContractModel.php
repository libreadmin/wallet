<?php
/**
 * SWAP合约模型
 */
namespace app\common\model;

class SwapContractModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'swap_contract';
    /**
     * 获取data
     * @param array $data 数据
     * @return array
     */
    protected static function setSave($data = [])
    {
        $save_data = [
            'chainid' => $data['chainid'] ?? '',
            'swap_name' => $data['swap_name'] ?? '',
            'router_address' => $data['router_address'] ?? '',
            'factory_address' => $data['factory_address'] ?? '',
            'weth' => $data['weth'] ?? ''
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
        if (!empty($data['router_address'])) {
            $where[] = ['router_address', '=', $data['router_address']];
        }
        if (!empty($data['factory_address'])) {
            $where[] = ['factory_address', '=', $data['factory_address']];
        }
        if (!empty($data['weth'])) {
            $where[] = ['weth', '=', $data['weth']];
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
