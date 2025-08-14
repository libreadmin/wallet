<?php
/**
 * 流动性模型
 */
namespace app\common\model;

class LiquidityModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'liquidity';
    /**
     * 获取data
     * @param array $data 数据
     * @return array
     */
    protected static function setSave($data = [])
    {
        $save_data = [
            'chainid' => $data['chainid'] ?? '',
            'status' => $data['status'] ?? '',
            'hash' => $data['hash'] ?? '',
            'log_index' => $data['log_index'] ?? '',
            'account' => $data['account'] ?? '',
            'address' => $data['address'] ?? '',
            'timestamp' => $data['timestamp'] ?? '',
            'sender' => $data['sender'] ?? '',
            'to' => $data['to'] ?? '',
            'token0' => $data['token0'] ?? '',
            'token1' => $data['token1'] ?? '',
            'amount0' => $data['amount0'] ?? '',
            'amount1' => $data['amount1'] ?? '',
            'type' => $data['type'] ?? 0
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
        if (!empty($data['account'])) {
            $where[] = ['account', '=', $data['account']];
        }
        if (!empty($data['address'])) {
            $where[] = ['address', '=', $data['address']];
        }
        if (!empty($data['hash'])) {
            $where[] = ['hash', '=', $data['hash']];
        }
        if (!empty($data['log_index'])) {
            $where[] = ['log_index', '=', $data['log_index']];
        }
        if (!empty($data['sender'])) {
            $where[] = ['sender', '=', $data['sender']];
        }
        if (!empty($data['to'])) {
            $where[] = ['to', '=', $data['to']];
        }
        if (!empty($data['status'])) {
            $where[] = ['status', '=', $data['status']];
        }
        if (!empty($data['type'])) {
            $where[] = ['type', '=', $data['type']];
        }
        if (!empty($data['timestamp_start'])) {
            $where[] = ['timestamp', '>=', $data['timestamp_start']];
        }
        if (!empty($data['timestamp_end'])) {
            $where[] = ['timestamp', '<=', $data['timestamp_end']];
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
                    case 'timestamp_desc':
                        $order['timestamp'] = 'desc';
                        break;
                    case 'timestamp_asc':
                        $order['timestamp'] = 'asc';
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
