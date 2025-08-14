<?php
/**
 * 代币申请模型
 */
namespace app\common\model;

class TokenApplyModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'token_apply';
    /**
     * 获取状态
     * @param string $value 值
     * @return array
     */
    public function getStatusAttr($value)
    {
        $row = ['0' => '待审核', '1' => '已通过', '2' => '被驳回'];
        return [
            'name' => $row[$value],
            'value' => $value
        ];
    }
    /**
     * 获取审核时间
     * @param string $value 值
     * @return string
     */
    public function getVerifyTimeAttr($value)
    {
        return empty($value) ? '' : date('Y-m-d H:i:s', $value);
    }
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
            'introduction' => $data['introduction'] ?? '',
            'account' => $data['account'] ?? ''
        ];
        if (!empty($data['id'])) {
            $save_data['id'] = $data['id'];
            $save_data['status'] = 1;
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
        if (!empty($data['status']) || (isset($data['status']) && $data['status'] == '0')) {
            switch ($data['status']) {
                case 'all':
                    break;
                case 'pending':
                    $where[] = ['status', '=', 0];
                    break;
                case 'success':
                    $where[] = ['status', '=', 1];
                    break;
                case 'fail':
                    $where[] = ['status', '=', 2];
                    break;
                default:
                    $where[] = ['status', '=', $data['status']];
            }
        }
        if (!empty($data['keywords'])) {
            $where[] = ['name|symbol|address', '=', $data['keywords']];
        }
        if (!empty($data['id_not'])) {
            $where[] = ['id', '<>', $data['id_not']];
        }
        if (!empty($data['verify_time_start'])) {
            $where[] = ['verify_time', '>=', $data['verify_time_start']];
        }
        if (!empty($data['verify_time_end'])) {
            $where[] = ['verify_time', '<=', $data['verify_time_end']];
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
