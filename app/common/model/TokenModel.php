<?php
/**
 * 代币模型
 */
namespace app\common\model;

class TokenModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'token';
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
            'introduction' => $data['introduction'] ?? ''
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
        if (!empty($data['keywords'])) {
            $where[] = ['name|symbol|address', '=', $data['keywords']];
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
