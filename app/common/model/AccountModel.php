<?php
/**
 * 账号模型
 */
namespace app\common\model;

class AccountModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'account';
    /**
     * 设置钱包地址
     * @param string $value 值
     * @return string
     */
    public function setAccountAttr($value)
    {
        return strtolower($value);
    }
    /**
     * 获取data
     * @param array $data 数据
     * @return array
     */
    protected static function setSave($data = [])
    {
        $save_data = [
            'account' => $data['account'] ?? ''
        ];
        if (empty($data['id'])) {
            $save_data['user_id'] = $data['user_id'] ?? '0';
        } else {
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
        if (!empty($data['user_id'])) {
            $where[] = ['user_id', '=', $data['user_id']];
        }
        if (!empty($data['account'])) {
            $where[] = ['account', '=', $data['account']];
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
