<?php
/**
 * SWAP兑换Pair合约模型
 */
namespace app\common\model;

class SwapPairModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'swap_pair';
    /**
     * 关联SWAP表
     * @param
     * @return \think\model\relation\belongsTo
     */
    public function swap()
    {
        return $this->belongsTo('SwapModel', 'swap_id', 'id');
    }
    /**
     * 获取data
     * @param array $data 数据
     * @return array
     */
    protected static function setSave($data = [])
    {
        $save_data = [
            'swap_id' => $data['swap_id'] ?? 0,
            'address' => $data['address'] ?? '',
            'chainid' => $data['chainid'] ?? '',
            'token0' => $data['token0'] ?? '',
            'token0_symbol' => $data['token0_symbol'] ?? '',
            'token0_decimals' => $data['token0_decimals'] ?? '',
            'token1' => $data['token1'] ?? '',
            'token1_symbol' => $data['token1_symbol'] ?? '',
            'token1_decimals' => $data['token1_decimals'] ?? '',
            'type' => $data['type'] ?? 0,
            'sort' => $data['sort'] ?? 0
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
        if (!empty($data['swap_id'])) {
            $where[] = ['swap_id', '=', $data['swap_id']];
        }
        if (!empty($data['address'])) {
            $where[] = ['address', '=', $data['address']];
        }
        if (!empty($data['chainid'])) {
            $where[] = ['chainid', '=', $data['chainid']];
        }
        if (!empty($data['token0'])) {
            $where[] = ['token0', '=', $data['token0']];
        }
        if (!empty($data['token1'])) {
            $where[] = ['token1', '=', $data['token1']];
        }
        if (!empty($data['token'])) {
            $where[] = ['token0|token1', '=', $data['token']];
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
                }
            }
        }
        if (empty($order)) {
            $order['id'] = 'desc';
        }
        return $order;
    }
}
