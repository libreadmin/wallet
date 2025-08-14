<?php
/**
 * 交易模型
 */
namespace app\common\model;

class TransactionModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'transaction';
    /**
     * 获取data
     * @param array $data 数据
     * @return array
     */
    protected static function setSave($data = [])
    {
        $save_data = [
            'chainid' => $data['chainid'] ?? '',
            'rpc_url' => $data['rpc_url'] ?? '',
            'address' => $data['address'] ?? '',
            'type' => $data['type'] ?? 0,
            'status' => $data['status'] ?? '',
            'hash' => $data['hash'] ?? '',
            'block_hash' => $data['block_hash'] ?? '',
            'block_number' => $data['block_number'] ?? '',
            'transaction_index' => $data['transaction_index'] ?? '',
            'log_index' => $data['log_index'] ?? '',
            'from' => $data['from'] ?? '',
            'to' => $data['to'] ?? '',
            'value' => $data['value'] ?? '',
            'gas' => $data['gas'] ?? '',
            'gas_price' => $data['gas_price'] ?? '',
            'nonce' => $data['nonce'] ?? '',
            'timestamp' => $data['timestamp'] ?? '',
            'transaction_json' => $data['transaction_json'] ?? '',
            'receipt_json' => $data['receipt_json'] ?? ''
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
            $where[] = ['address', '=', $data['address']];
        }
        if (!empty($data['type'])) {
            $where[] = ['type', '=', $data['type']];
        }
        if (!empty($data['hash'])) {
            $where[] = ['hash', '=', $data['hash']];
        }
        if (!empty($data['log_index'])) {
            $where[] = ['log_index', '=', $data['log_index']];
        }
        if (!empty($data['from'])) {
            $where[] = ['from', '=', $data['from']];
        }
        if (!empty($data['to'])) {
            $where[] = ['to', '=', $data['to']];
        }
        if (!empty($data['account'])) {
            $where[] = ['from|to', '=', $data['account']];
        }
        if (!empty($data['status'])) {
            $where[] = ['status', '=', $data['status']];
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
